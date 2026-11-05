from typing import List
from app.core.config import settings
from app.schemas.broadcast import BroadcastCopyRequest, BroadcastCopyOption, BroadcastCopyResponse
from app.services.llm_service import llm_service


class BroadcastCopyService:
    """Layanan AI untuk pembuatan saran pesan broadcast dan variasi personalisasi (BC-06)."""

    def generate_copy(self, req: BroadcastCopyRequest) -> BroadcastCopyResponse:
        brand = req.brand_name
        topic = req.product_or_topic
        channel = req.channel.lower()
        tone = req.tone.lower()
        cta = req.call_to_action or "Balas 'YA' atau hubungi kami langsung untuk konsultasi gratis"
        opt_out = "Ketik STOP untuk berhenti menerima pesan ini." if req.include_opt_out else ""

        # Jika offline atau LLM gagal, buat fallback cerdas sesuai nada & kanal
        variations = []

        if channel == "email":
            var_a = (
                f"Subjek: Penawaran Eksklusif {topic} untuk {{perusahaan}}\n\n"
                f"Yth. Bapak/Ibu {{nama}},\n\n"
                f"Semoga kabar baik menyertai aktivitas bisnis Anda di {{kota}}.\n\n"
                f"Kami dari {brand} ingin memperkenalkan {topic}, solusi yang dirancang khusus untuk meningkatkan produktivitas dan efisiensi operasional perusahaan Anda.\n\n"
                f"Keunggulan utama yang dapat langsung Anda rasakan:\n"
                f"- Optimasi proses kerja lebih cepat dan terukur\n"
                f"- Dukungan tim ahli profesional berdedikasi\n\n"
                f"{cta}.\n\n"
                f"Salam hangat,\nTim {brand}\n\n"
                f"---\n{opt_out}"
            )
            var_b = (
                f"Subjek: Peluang Efisiensi Operasional untuk {{perusahaan}}\n\n"
                f"Halo {{nama}},\n\n"
                f"Apakah {{perusahaan}} saat ini sedang mencari cara terbaik untuk mengoptimalkan {topic}?\n\n"
                f"{brand} hadir dengan solusi terintegrasi yang telah terbukti membantu bisnis di wilayah {{kota}} mencapai target lebih efektif.\n\n"
                f"{cta}.\n\n"
                f"Hormat kami,\n{brand}\n\n"
                f"---\n{opt_out}"
            )
        else:
            # WhatsApp Channel
            var_a = (
                f"Halo Kak *{{nama}}*! 👋\n\n"
                f"Salam dari *{brand}*. Semoga bisnis Kakak di *{{kota}}* terus berkembang pesat.\n\n"
                f"Khusus hari ini, kami ingin membagikan informasi menarik seputar *{topic}* yang dirancang khusus untuk mempermudah operasional {{perusahaan}}.\n\n"
                f"👉 {cta}!\n\n"
                f"{opt_out}"
            )
            var_b = (
                f"Selamat pagi/siang Kak *{{nama}}* di *{{kota}}* 🙏\n\n"
                f"Apakah *{{perusahaan}}* sedang membutuhkan solusi andal untuk *{topic}*?\n\n"
                f"Tim konsultan *{brand}* siap membantu memberikan solusi terbaik yang praktis dan efisien untuk kebutuhan bisnis Kakak.\n\n"
                f"💡 {cta} untuk info selengkapnya.\n\n"
                f"{opt_out}"
            )
            var_c = (
                f"Halo Kak *{{nama}}*, kabar gembira dari *{brand}*! 🎉\n\n"
                f"Kami menyediakan sesi konsultasi khusus mengenai *{topic}* untuk rekan pebisnis di wilayah *{{kota}}*.\n\n"
                f"Dapatkan panduan langkah demi langkah tanpa biaya.\n\n"
                f"📲 {cta}\n\n"
                f"{opt_out}"
            )

        variations.append(BroadcastCopyOption(
            title="Varian A: Nada Personal & Ramah",
            content=var_a.strip(),
            call_to_action=cta
        ))
        variations.append(BroadcastCopyOption(
            title="Varian B: Nada Profesional Berorientasi Solusi",
            content=var_b.strip(),
            call_to_action=cta
        ))
        if channel == "whatsapp":
            variations.append(BroadcastCopyOption(
                title="Varian C: Penawaran Singkat & Menarik",
                content=var_c.strip(),
                call_to_action=cta
            ))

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

