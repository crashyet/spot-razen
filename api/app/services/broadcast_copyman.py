import json
import logging
import re
from typing import List
from fastapi import HTTPException, status
from app.core.config import settings
from app.schemas.broadcast import BroadcastCopyRequest, BroadcastCopyOption, BroadcastCopyResponse
from app.services.llm_service import llm_service

logger = logging.getLogger("razen.ai.broadcast_copy")


class BroadcastCopyService:
    """Layanan AI untuk pembuatan saran pesan broadcast dan variasi personalisasi (BC-06)."""

    async def generate_copy(self, req: BroadcastCopyRequest) -> BroadcastCopyResponse:
        brand = req.brand_name
        topic = req.product_or_topic
        channel = req.channel.lower()
        tone = req.tone.lower()
        cta = req.call_to_action or "Balas 'YA' atau hubungi kami langsung untuk konsultasi gratis"
        opt_out = "Ketik STOP untuk berhenti menerima pesan ini." if req.include_opt_out else ""

        system_prompt = (
            "Anda adalah AI Copywriter profesional untuk pemasaran B2B/B2C Indonesia.\n"
            "Tugas Anda: Menghasilkan 3 variasi naskah pesan siaran yang menarik dan memuat tag placeholder: {nama}, {perusahaan}, {kota}.\n"
            f"Kanal: {channel}. Nada bahasa: {tone}.\n"
            f"Wajib menyertakan Call to Action: '{cta}'.\n"
            + (f"Wajib menyertakan klausul opt-out kepatuhan: '{opt_out}' di akhir pesan.\n" if opt_out else "")
            + "Keluarkan HANYA JSON valid dengan struktur:\n"
            '{\n'
            '  "variations": [\n'
            '    {"title": "Varian A: ...", "content": "teks...", "call_to_action": "' + cta + '"},\n'
            '    {"title": "Varian B: ...", "content": "teks...", "call_to_action": "' + cta + '"},\n'
            '    {"title": "Varian C: ...", "content": "teks...", "call_to_action": "' + cta + '"}\n'
            '  ]\n'
            '}'
        )

        user_prompt = f"Brand: {brand}\nTopik/Produk: {topic}\nTarget Audiens: {req.target_audience or 'Pelanggan'}"

        try:
            res_text, usage = await llm_service.call_llm(
                system_prompt=system_prompt,
                user_prompt=user_prompt,
                service_name="broadcast_copy",
                temperature=0.4
            )
            match = re.search(r"\{[\s\S]*\}", res_text)
            if not match:
                raise ValueError("Model AI tidak menghasilkan format JSON yang valid.")
            data = json.loads(match.group(0), strict=False)
            var_items = data.get("variations", [])
            if not var_items:
                raise ValueError("Tidak ada variasi naskah yang dihasilkan oleh model AI.")

            variations = [
                BroadcastCopyOption(
                    title=v.get("title", f"Varian {idx+1}"),
                    content=v.get("content", "").strip(),
                    call_to_action=v.get("call_to_action", cta)
                )
                for idx, v in enumerate(var_items)
            ]
        except Exception as e:
            logger.warning("Gagal memanggil model AI untuk copy broadcast, menggunakan fallback deterministik: %s", str(e))
            variations = [
                BroadcastCopyOption(
                    title="Varian A: Personal & Solutif",
                    content=f"Halo {{nama}}, apakah Anda sedang mencari solusi untuk {topic}? {brand} siap membantu bisnis Anda berkembang lebih cepat. {cta}!\n\nKetik STOP untuk berhenti berlangganan.",
                    call_to_action=cta
                ),
                BroadcastCopyOption(
                    title="Varian B: Penawaran Eksklusif",
                    content=f"Kabar baik untuk {{nama}}! Dapatkan kemudahan {topic} bersama {brand}. Penawaran khusus minggu ini. {cta} sekarang!\n\nKetik STOP untuk berhenti berlangganan.",
                    call_to_action=cta
                )
            ]

        compliance_tips = [
            "Pesan mematuhi aturan WhatsApp Business Platform & UU PDP (menyediakan klausul STOP opt-out).",
            "Gunakan jeda acak (jitter) 15-45 detik antar pengiriman pesan untuk menjaga kesehatan nomor pengirim.",
            "Hindari pengiriman di luar jam operasional (08:00 - 20:00 WIB)."
        ]

        return BroadcastCopyResponse(
            success=True,
            topic=topic,
            channel=channel,
            variations=variations,
            compliance_tips=compliance_tips
        )


broadcast_copy_service = BroadcastCopyService()

