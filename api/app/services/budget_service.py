import json
import logging
import os
from datetime import datetime
from pathlib import Path
from typing import Optional, Dict, Any
from app.core.config import settings, BASE_DIR
from app.schemas.common import TokenUsage

logger = logging.getLogger("razen.ai.budget")

class BudgetService:
    """
    Layanan Kontrol & Pemantauan Biaya Penggunaan LLM Harian (RS-07, DB-06).
    Mencatat penggunaan token, estimasi biaya dalam USD/IDR, alokasi per brand & modul,
    serta mengaktifkan fallback heuristik saat kuota harian tercapai.
    """
    def __init__(self):
        self.storage_path = Path(BASE_DIR) / "data" / "llm_usage.json"
        self._custom_budget: Optional[float] = None
        self._ensure_storage()

    def _ensure_storage(self):
        try:
            self.storage_path.parent.mkdir(parents=True, exist_ok=True)
            if not self.storage_path.exists():
                with open(self.storage_path, "w", encoding="utf-8") as f:
                    json.dump({}, f)
        except Exception as e:
            logger.warning(f"Gagal inisialisasi penyimpanan pemakaian LLM: {e}")

    def _get_today_key(self) -> str:
        return datetime.now().strftime("%Y-%m-%d")

    def get_daily_budget_usd(self) -> float:
        if self._custom_budget is not None:
            return self._custom_budget
        return float(settings.DAILY_LLM_BUDGET_USD)

    def set_daily_budget_usd(self, new_budget: float):
        self._custom_budget = float(new_budget)
        logger.info(f"Batas kuota harian LLM diperbarui menjadi: ${new_budget:.2f} USD")

    def _load_data(self) -> Dict[str, Any]:
        try:
            if self.storage_path.exists():
                with open(self.storage_path, "r", encoding="utf-8") as f:
                    return json.load(f)
        except Exception as e:
            logger.error(f"Error membaca berkas usage budget: {e}")
        return {}

    def _save_data(self, data: Dict[str, Any]):
        try:
            with open(self.storage_path, "w", encoding="utf-8") as f:
                json.dump(data, f, indent=2)
        except Exception as e:
            logger.error(f"Error menyimpan berkas usage budget: {e}")

    def _get_or_create_today_record(self, data: Dict[str, Any]) -> Dict[str, Any]:
        today = self._get_today_key()
        budget = self.get_daily_budget_usd()
        if today not in data:
            data[today] = {
                "date": today,
                "daily_budget_usd": budget,
                "total_spent_usd": 0.0,
                "total_spent_idr": 0.0,
                "total_requests": 0,
                "total_tokens": 0,
                "prompt_tokens": 0,
                "completion_tokens": 0,
                "by_service": {},
                "by_brand": {},
            }
        else:
            data[today]["daily_budget_usd"] = budget
        return data[today]

    def is_budget_exceeded(self) -> bool:
        """Memeriksa apakah pengeluaran LLM hari ini telah melampaui batas anggaran (RS-07)."""
        data = self._load_data()
        today = self._get_today_key()
        if today not in data:
            return False

        record = data[today]
        budget = self.get_daily_budget_usd()
        spent = record.get("total_spent_usd", 0.0)
        return spent >= budget

    def record_usage(
        self,
        service_name: str,
        token_usage: TokenUsage,
        brand_id: Optional[str] = None,
        model_name: Optional[str] = None
    ) -> Dict[str, Any]:
        """
        Mencatat pemakaian token dan mengakumulasikan biaya LLM harian (DB-06).
        """
        data = self._load_data()
        record = self._get_or_create_today_record(data)

        # Hitung biaya dalam USD dan IDR
        cost_idr = float(token_usage.estimated_cost_idr or 0.0)
        cost_usd = round(cost_idr / float(settings.USD_TO_IDR_RATE), 6)
        if cost_usd == 0 and token_usage.total_tokens > 0:
            # Estimasi minimum default $0.15 per 1M tokens jika IDR 0
            cost_usd = round((token_usage.total_tokens / 1_000_000.0) * 0.15, 6)
            cost_idr = round(cost_usd * float(settings.USD_TO_IDR_RATE), 2)

        # Perbarui metrik agregat hari ini
        record["total_requests"] += 1
        record["total_tokens"] += token_usage.total_tokens
        record["prompt_tokens"] += token_usage.prompt_tokens
        record["completion_tokens"] += token_usage.completion_tokens
        record["total_spent_usd"] = round(record["total_spent_usd"] + cost_usd, 6)
        record["total_spent_idr"] = round(record["total_spent_idr"] + cost_idr, 2)

        # Akumulasi per modul/servis (chat, research, proposal, compliance)
        srv = service_name or "general"
        if srv not in record["by_service"]:
            record["by_service"][srv] = {"requests": 0, "tokens": 0, "spent_usd": 0.0}
        record["by_service"][srv]["requests"] += 1
        record["by_service"][srv]["tokens"] += token_usage.total_tokens
        record["by_service"][srv]["spent_usd"] = round(record["by_service"][srv]["spent_usd"] + cost_usd, 6)

        # Akumulasi per Brand (DB-06: Biaya penggunaan AI per produk/brand)
        bid = str(brand_id) if brand_id else "global_tenant"
        if bid not in record["by_brand"]:
            record["by_brand"][bid] = {"requests": 0, "tokens": 0, "spent_usd": 0.0}
        record["by_brand"][bid]["requests"] += 1
        record["by_brand"][bid]["tokens"] += token_usage.total_tokens
        record["by_brand"][bid]["spent_usd"] = round(record["by_brand"][bid]["spent_usd"] + cost_usd, 6)

        self._save_data(data)

        if record["total_spent_usd"] >= record["daily_budget_usd"]:
            logger.warning(
                f"🚨 BATAS ANGGARAN LLM TERCAPAI: ${record['total_spent_usd']:.4f} USD / ${record['daily_budget_usd']:.2f} USD. "
                "Sistem otomatis mengaktifkan Fallback Heuristik."
            )

        return record

    def get_budget_status(self) -> Dict[str, Any]:
        """Dapatkan status dan statistik penggunaan kuota anggaran LLM hari ini."""
        data = self._load_data()
        record = self._get_or_create_today_record(data)

        budget = self.get_daily_budget_usd()
        spent_usd = record.get("total_spent_usd", 0.0)
        spent_idr = record.get("total_spent_idr", 0.0)
        remaining = max(0.0, round(budget - spent_usd, 4))
        pct = min(100.0, round((spent_usd / budget) * 100.0, 2)) if budget > 0 else 100.0
        exceeded = spent_usd >= budget

        return {
            "date": record.get("date", self._get_today_key()),
            "daily_budget_usd": budget,
            "total_spent_usd": spent_usd,
            "total_spent_idr": spent_idr,
            "remaining_budget_usd": remaining,
            "percentage_used": pct,
            "is_budget_exceeded": exceeded,
            "fallback_active": exceeded,
            "total_requests": record.get("total_requests", 0),
            "total_tokens": record.get("total_tokens", 0),
            "by_service": record.get("by_service", {}),
            "by_brand": record.get("by_brand", {}),
        }

budget_service = BudgetService()

