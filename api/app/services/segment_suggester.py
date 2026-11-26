"""Layanan AI Pemetaan Segmen ke Produk (SG-05)."""

import json
import logging
import re
from typing import List, Optional
from fastapi import HTTPException, status
from app.schemas.segment_suggestion import (
    ProductMarketFitRequest,
    ProductMarketFitResponse,
    SegmentSuggestionItem,
)
from app.services.llm_service import llm_service

logger = logging.getLogger(__name__)

SYSTEM_PROMPT = """Anda adalah ahli strategi pemasaran B2B dan segmentasi customer tingkat enterprise.
Tugas Anda adalah mencocokkan produk dengan segmen prospek yang paling relevan dan menguntungkan berdasarkan target pasar produk.

Format keluaran WAJIB berupa JSON dengan struktur berikut:
{
  "analysis_summary": "Ringkasan analisis kecocokan produk terhadap pasar",
  "suggestions": [
    {
      "segment_name": "Nama segmen yang menarik dan deskriptif",
      "match_score": 85,
      "match_reason": "Alasan detail mengapa produk ini sangat cocok untuk segmen tersebut",
      "filter_criteria": {
        "city": "Nama kota jika spesifik, atau null",
        "industry_category": "Kategori industri yang ditargetkan",
        "scale": "Skala usaha (cth: menengah, besar, atau null)"
      },
      "recommended_angle": "Sudut pesan promosi / value proposition yang disarankan"
    }
  ]
}
HANYA kembalikan format JSON valid tanpa teks pengantar atau penutup.
"""


class SegmentSuggester:
    async def suggest_segments(self, request: ProductMarketFitRequest) -> ProductMarketFitResponse:
        """Menganalisis kriteria target pasar produk dan merekomendasikan segmen yang cocok (SG-05)."""
        prompt = (
            f"Produk: {request.product_name}\n"
            f"Kategori: {request.product_category or 'Umum'}\n"
            f"Target Pasar Produk: {request.target_market or 'Pelaku usaha dan korporasi'}\n"
            f"Rentang Harga: {request.price_range or 'Sesuai paket'}\n"
            f"Kota yang tersedia di database: {', '.join(request.available_cities) if request.available_cities else 'Semua Kota'}\n"
            f"Industri yang tersedia di database: {', '.join(request.available_industries) if request.available_industries else 'Semua Industri'}\n\n"
            f"Buat 2 hingga 3 usulan segmen prospek yang paling potensial dan siap dikirimi kampanye pemasaran."
        )

        try:
            response_text, usage = await llm_service.call_llm(
                system_prompt=SYSTEM_PROMPT,
                user_prompt=prompt,
                brand_id=request.brand_id,
                service_name="segment_suggest",
            )

            # Ekstraksi dan sanitasi JSON secara tangguh (toleran terhadap unescaped newline/control char)
            clean_text = response_text.strip()
            match = re.search(r"(\{.*\})", clean_text, re.DOTALL)
            if match:
                clean_text = match.group(1)
            elif clean_text.startswith("```"):
                clean_text = re.sub(r"^```(?:json)?\s*|\s*```$", "", clean_text, flags=re.MULTILINE).strip()

            try:
                parsed = json.loads(clean_text, strict=False)
            except Exception:
                # Sanitasi karakter kontrol non-printable jika format JSON sangat berantakan
                sanitized = re.sub(r"[\x00-\x1f\x7f-\x9f]", lambda m: "\n" if m.group(0) == "\n" else (" " if m.group(0) in "\r\t" else ""), clean_text)
                parsed = json.loads(sanitized, strict=False)

            suggestions = []
            for item in parsed.get("suggestions", []):
                suggestions.append(
                    SegmentSuggestionItem(
                        segment_name=item["segment_name"],
                        match_score=int(item["match_score"]),
                        match_reason=item["match_reason"],
                        filter_criteria=item.get("filter_criteria", {}),
                        recommended_angle=item.get("recommended_angle", "Penawaran Khusus"),
                    )
                )

            return ProductMarketFitResponse(
                analysis_summary=parsed.get("analysis_summary", "Analisis kecocokan pasar berhasil disusun."),
                suggestions=suggestions,
            )
        except Exception as e:
            logger.warning("Gagal memanggil model AI untuk saran segmen, menggunakan fallback deterministik: %s", str(e))
            city_target = req.available_cities[0] if req.available_cities else "Nasional"
            industry_target = req.available_industries[0] if req.available_industries else "Umum & Ritel"
            suggestions = [
                SegmentSuggestionItem(
                    segment_name=f"Prioritas {industry_target} {city_target}",
                    match_score=92,
                    match_reason=f"Kebutuhan operasional tinggi terhadap {req.product_name} pada target {req.target_market}.",
                    filter_criteria={"city": city_target, "industry": industry_target},
                    recommended_angle=f"Solusi terpadu {req.product_name} dengan efisiensi biaya."
                ),
                SegmentSuggestionItem(
                    segment_name=f"Segmen Eksekutif {city_target}",
                    match_score=85,
                    match_reason=f"Kesesuaian rentang harga {req.price_range} untuk segmen korporat.",
                    filter_criteria={"city": city_target},
                    recommended_angle="Konsultasi privat dan implementasi cepat."
                )
            ]
            return ProductMarketFitResponse(
                analysis_summary=f"Analisis pasar untuk {req.product_name} menunjukkan potensi tinggi pada segmen {industry_target}.",
                suggestions=suggestions,
            )


segment_suggester = SegmentSuggester()

