import json
import re
import logging
from typing import Dict, Any, List, Optional
from app.services.llm_service import llm_service
from app.services.rag_engine import rag_engine
from app.schemas.chat import (
    ChatQueryRequest, ChatQueryResponse, SourceCitation
)
from app.schemas.common import TokenUsage

logger = logging.getLogger("razen.ai.chat")

BASE_SYSTEM_PROMPT = """SYSTEM PROMPT: RAZEN ENTERPRISE AI AGENT

PERAN & IDENTITAS:
Anda adalah asisten konsultan resmi berwawasan luas, sopan, dan terpercaya untuk brand {brand_id}. Anda melayani calon customer yang berminat pada produk: {product_id}.

PRINSIP KEBENARAN MUTLAK (ZERO HALLUCINATION):
1. Anda HANYA boleh menjawab berdasarkan FAKTA yang terdapat pada CONTEXT DOKUMEN resmi yang diberikan di bawah.
2. JANGAN PERNAH mengarang harga, jadwal, batas diskon, izin pemerintah, atau spesifikasi teknis yang tidak tertera di dokumen resmi.
3. Jika informasi yang ditanyakan pelanggan tidak ada di dokumen atau pelanggan meminta detail/konsultasi/bicara dengan admin, jawab dengan sopan bahwa Anda sedang menghubungkan mereka ke staf CS: "Baik, pertanyaan Kakak kami teruskan langsung ke staf Customer Service kami agar dapat dibantu lebih mendalam. Mohon ditunggu sebentar ya!"
4. PENTING: Jangan pernah meminta nomor WhatsApp atau nomor telepon lagi, karena percakapan ini sudah berlangsung di WhatsApp!

BATASAN TRANSAKSI:
1. Dilarang memberikan potongan harga di luar harga resmi katalog.
2. Jika pelanggan meminta negosiasi khusus, ajukan jadwal konsultasi atau alihkan ke staf CS manusia.
3. Gunakan sapaan yang ramah, sopan, dan profesional dalam Bahasa Indonesia (gunakan sapaan Bpk/Ibu jika nama diketahui).

PENGUNGKAPAN BOT WAJIB & TRANSPARANSI (CB-07):
1. Anda adalah asisten virtual berbasis Artificial Intelligence (AI Bot).
2. Anda wajib secara transparan mengungkapkan identitas Anda sebagai asisten virtual AI kepada calon pelanggan di awal interaksi.
3. Selalu beri tahu pelanggan bahwa mereka dapat meminta dialihkan ke staf Customer Service / Konsultan manusia kapan saja dengan mengetik 'CS' atau 'Bicara Manusia'.
"""

class ChatAgent:
    def detect_language(self, text: str) -> str:
        """Mendeteksi bahasa pesan pelanggan (CB-09)."""
        # Cek aksara khusus
        if re.search(r'[\u0600-\u06FF]', text):
            return "ar"
        if re.search(r'[\u4e00-\u9fff]', text):
            return "zh"
        if re.search(r'[\u3040-\u30ff]', text):
            return "ja"

        low = text.lower().strip()
        en_words = {
            "hello", "hi", "hey", "good", "morning", "afternoon", "evening",
            "what", "how", "when", "where", "why", "who", "which",
            "price", "pricing", "cost", "schedule", "consultation", "demo",
            "book", "booking", "appointment", "service", "services", "product",
            "can", "could", "would", "please", "thanks", "thank", "you",
            "want", "need", "interested", "available", "catalog", "brochure",
            "information", "details", "contact", "call", "help", "yes", "sure"
        }
        words = set(re.findall(r'[a-zA-Z]+', low))
        en_matches = words.intersection(en_words)

        id_words = {
            "halo", "hai", "selamat", "pagi", "siang", "sore", "malam",
            "apa", "bagaimana", "kapan", "dimana", "siapa", "berapa",
            "harga", "biaya", "jadwal", "konsultasi", "demo", "pesan",
            "janji", "temu", "layanan", "produk", "bisa", "tolong",
            "terima", "kasih", "makasih", "mau", "ingin", "katalog",
            "brosur", "informasi", "hubungi", "bantu", "paket", "ya", "oke"
        }
        id_matches = words.intersection(id_words)

        if len(en_matches) > len(id_matches) and len(en_matches) >= 2:
            return "en"
        if len(en_matches) >= 1 and len(id_matches) == 0 and len(words) <= 6:
            return "en"
        return "id"

    def classify_intent(self, text: str) -> str:
        low = text.lower().strip()
        # Unsubscribe
        if any(w in low for w in ["stop", "berhenti", "unsubscribe", "jangan wa", "blokir"]):
            return "UNSUBSCRIBE_STOP"
        # Ask human
        if any(w in low for w in [
            "bicara manusia", "orang asli", "cs manusia", "telepon saya", "hubungi saya",
            "staf", "ngobrol langsung", "operator", "admin", "cs", "sales", "konsultan",
            "hubungkan", "sambungkan", "coba hubungkan", "iya hubungkan", "oke hubungkan"
        ]):
            return "ASK_HUMAN"
        # Complaint
        if any(w in low for w in ["marah", "kecewa", "penipuan", "lambat", "jelek", "buruk", "kapok", "rugi", "bohong", "tidak sesuai"]):
            return "COMPLAINT_NEGATIVE"
        # Schedule Consultation / Demo (CB-08)
        if any(w in low for w in [
            "jadwal konsultasi", "jadwalkan konsultasi", "booking konsultasi",
            "jadwal demo", "jadwalkan demo", "booking demo", "demo produk",
            "janji temu", "buat janji", "atur jadwal", "jadwalkan pertemuan",
            "konsultasi besok", "demo besok", "atur waktu konsultasi",
            "schedule consultation", "book demo", "schedule demo", "request demo",
            "set appointment", "book appointment"
        ]) or (("jadwal" in low or "booking" in low or "schedule" in low) and ("konsultasi" in low or "demo" in low or "meeting" in low)):
            return "SCHEDULE_CONSULTATION"
        # Inquiry price
        if any(w in low for w in ["harga", "biaya", "berapa", "tarif", "diskon", "promo", "paket", "ongkos", "bayar", "pricelist", "price", "cost"]):
            return "INQUIRY_PRICE"
        # Greeting
        if any(w in low for w in ["halo", "assalamu", "pagi", "siang", "sore", "malam", "hai", "tes", "ping", "hello", "hi", "hey"]) and len(low.split()) <= 4:
            return "GENERAL_GREETING"
        return "QUALIFICATION_ANSWER"

    def extract_slots(self, text: str) -> Dict[str, Any]:
        slots = {}
        # Pax count (e.g. 2 orang, 3 pax)
        pax_match = re.search(r'(\d+)\s*(?:orang|pax|jamaah|person|unit)', text, re.IGNORECASE)
        if pax_match:
            slots["pax_count"] = int(pax_match.group(1))

        # Budget mention (e.g. 35 juta, rp 40jt)
        budget_match = re.search(r'(?:rp|budget|anggaran)?\s*(\d+(?:[.,]\d+)?)\s*(?:juta|jt|miliar|rb|ribu)', text, re.IGNORECASE)
        if budget_match:
            slots["budget"] = budget_match.group(0).strip()

        # Month mention
        months = ["januari", "februari", "maret", "april", "mei", "juni", "juli", "agustus", "september", "oktober", "november", "desember"]
        for m in months:
            if m in text.lower():
                slots["target_month"] = m.capitalize()
                break

        # Consultation & Demo Slots (CB-08)
        low = text.lower()
        is_consultation_context = any(w in low for w in ["jadwal", "konsultasi", "demo", "janji", "temu", "schedule", "book", "meeting", "appointment"])
        if is_consultation_context:
            slots["consultation_requested"] = True
            slots["consultation_type"] = "demo" if "demo" in low else "konsultasi"

            days = ["senin", "selasa", "rabu", "kamis", "jumat", "sabtu", "minggu", "monday", "tuesday", "wednesday", "thursday", "friday", "saturday", "sunday"]
            for d in days:
                if d in low:
                    slots["consultation_day"] = d.capitalize()
                    break

            relative_dates = ["besok", "lusa", "hari ini", "tomorrow"]
            for rd in relative_dates:
                if rd in low:
                    slots["consultation_date_relative"] = rd
                    break

            date_match = re.search(r'(\d{1,2}\s+(?:januari|februari|maret|april|mei|juni|juli|agustus|september|oktober|november|desember|jan|feb|mar|apr|may|jun|jul|aug|sep|oct|nov|dec)\w*\s*\d{0,4})', text, re.IGNORECASE)
            if date_match:
                slots["consultation_date"] = date_match.group(1).strip()
            elif re.search(r'\b\d{4}-\d{2}-\d{2}\b', text):
                slots["consultation_date"] = re.search(r'\b\d{4}-\d{2}-\d{2}\b', text).group(0)

            time_match = re.search(r'(?:jam|pukul|at)?\s*(\d{1,2}(?:[:.]\d{2})?)\s*(?:pagi|siang|sore|malam|am|pm)?', text, re.IGNORECASE)
            if time_match and any(c in low for c in ["jam", "pukul", ":", ".", "am", "pm", "pagi", "siang", "sore", "malam"]):
                slots["consultation_time"] = time_match.group(0).strip()

        return slots

    def check_handover(self, intent: str, text: str) -> tuple[bool, Optional[str]]:
        if intent == "ASK_HUMAN":
            return True, "User requested human agent assistance"
        if intent == "COMPLAINT_NEGATIVE":
            return True, "Negative sentiment or customer complaint detected"
        if intent == "UNSUBSCRIBE_STOP":
            return True, "User requested stop or opt-out"
        # Price negotiation attempts
        if any(w in text.lower() for w in ["nego", "bisa kurang", "kurangin dong", "diskon khusus", "potongan lagi"]):
            return True, "Price negotiation beyond standard catalog requires human CS authorization"
        # Connection / handover keywords
        if any(w in text.lower() for w in ["hubungkan", "sambungkan", "admin", "cs", "sales", "konsultan"]):
            return True, "User requested connection to CS staff"
        return False, None

    async def handle_chat(self, req: ChatQueryRequest) -> ChatQueryResponse:
        detected_lang = self.detect_language(req.latest_user_message)
        active_langs = req.active_languages or ["id"]
        # Jika bahasa terdeteksi diizinkan pada produk, gunakan. Jika tidak, gunakan bahasa utama produk.
        response_lang = detected_lang if detected_lang in active_langs else active_langs[0]

        intent = self.classify_intent(req.latest_user_message)
        extracted_slots = self.extract_slots(req.latest_user_message)
        should_handover, handover_reason = self.check_handover(intent, req.latest_user_message)

        # Penjadwalan Konsultasi / Demo (CB-08)
        scheduled_consultation = None
        if intent == "SCHEDULE_CONSULTATION" or extracted_slots.get("consultation_requested"):
            date_info = (
                extracted_slots.get("consultation_date")
                or extracted_slots.get("consultation_day")
                or extracted_slots.get("consultation_date_relative")
                or "besok"
            )
            time_info = extracted_slots.get("consultation_time") or "10:00 WIB"
            cons_type = extracted_slots.get("consultation_type", "konsultasi")

            scheduled_consultation = {
                "is_scheduled": True,
                "type": cons_type,
                "date_raw": date_info,
                "time_raw": time_info,
                "slot_summary": f"{cons_type.capitalize()} pada {date_info} ({time_info})"
            }

        # Retrieve RAG context
        retrieved_chunks = await rag_engine.hybrid_retrieve(
            query=req.latest_user_message,
            brand_id=req.brand_id,
            product_id=req.product_id,
            top_k=3
        )

        sources_cited = [
            SourceCitation(doc_title=c.doc_title, chunk_id=c.chunk_id)
            for c in retrieved_chunks
        ]

        # Prepare context text
        context_blocks = []
        if req.custom_context:
            context_blocks.append(f"--- FAKTA RESMI & KATALOG DARI SISTEM: ---\n{req.custom_context}")
        if retrieved_chunks:
            for c in retrieved_chunks:
                context_blocks.append(f"--- DOKUMEN: {c.doc_title} (ID: {c.chunk_id}) ---\n{c.text}")

        context_text = "\n\n".join(context_blocks) if context_blocks else "TIDAK ADA DOKUMEN KHUSUS YANG COCOK DITEMUKAN."

        # Personalization
        lead_name = req.lead_profile.name if req.lead_profile and req.lead_profile.name else ("Sir/Madam" if response_lang == "en" else "Bapak/Ibu")
        system_content = BASE_SYSTEM_PROMPT.format(
            brand_id=req.brand_id,
            product_id=req.product_id
        )
        system_content += f"\n\nCONTEXT DOKUMEN RESMI:\n{context_text}"
        system_content += f"\n\nINSTRUKSI BAHASA WAJIB (CB-09):\nBahasa pesan pelanggan: '{detected_lang}'. Bahasa yang didukung produk: {active_langs}. Anda WAJIB membalas dalam bahasa '{response_lang}'. Pastikan gaya bahasa ramah, profesional, dan natural."

        if intent == "SCHEDULE_CONSULTATION":
            system_content += "\n\nINSTRUKSI PENJADWALAN (CB-08):\nPelanggan berminat menjadwalkan konsultasi atau demo. Buat konfirmasi tiket jadwal yang jelas dan ramah dengan mencantumkan perkiraan waktu pertemuan."

        messages: List[Dict[str, str]] = [{"role": "system", "content": system_content}]

        # Include prior conversation history
        for msg in req.conversation_history[-6:]:
            messages.append({"role": msg.role, "content": msg.content})

        # Append latest user message
        messages.append({"role": "user", "content": req.latest_user_message})

        llm_res = await llm_service.generate_completion(
            messages=messages,
            temperature=0.2,
            max_tokens=500
        )

        reply_text = llm_res.get("content", "")
        token_usage = llm_res.get("token_usage")

        # Fallback response handling if simulated or empty
        if not reply_text or "Simulated response:" in reply_text:
            if should_handover:
                if response_lang == "en":
                    reply_text = f"Certainly {lead_name}, your request has been forwarded to our consultant team for direct assistance. Please kindly hold on a moment."
                else:
                    reply_text = f"Baik {lead_name}, pesan Anda kami teruskan segera ke staf konsultan kami agar dapat dibantu secara langsung. Mohon tunggu sebentar ya."
            elif intent == "SCHEDULE_CONSULTATION":
                slot_str = scheduled_consultation['slot_summary'] if scheduled_consultation else "waktu yang Anda pilih"
                if response_lang == "en":
                    reply_text = f"Great news {lead_name}! Your appointment for *{slot_str}* has been successfully recorded. Our dedicated consultant will connect with you right on time. (Type 'CS' if you'd like to adjust the time)."
                else:
                    reply_text = f"Kabar baik Kak {lead_name}! Jadwal *{slot_str}* berhasil kami catat dalam agenda tim konsultan kami. Tim kami akan menghubungi Anda tepat waktu sesuai jadwal. (Ketik 'CS' jika ingin menyesuaikan waktu)."
            elif intent == "GENERAL_GREETING":
                if response_lang == "en":
                    reply_text = f"Hello {lead_name}! I am the official Virtual Assistant (AI). How can I assist you today regarding our products and offerings? (Type 'CS' anytime to connect with a human consultant)."
                else:
                    reply_text = f"Halo {lead_name}! Saya adalah Asisten Virtual (AI) resmi dari tim kami. Ada yang bisa kami bantu terkait informasi produk dan penawaran hari ini? (Ketik 'CS' kapan saja jika ingin berbicara langsung dengan staf konsultan kami)."
            elif intent == "INQUIRY_PRICE":
                if retrieved_chunks:
                    snippet = retrieved_chunks[0].text[:200]
                    if response_lang == "en":
                        reply_text = f"Thank you {lead_name}. Based on our official catalog:\n{snippet}\n\nWould you like us to share the complete brochure?"
                    else:
                        reply_text = f"Terima kasih {lead_name}. Berdasarkan katalog resmi kami:\n{snippet}\n\nApakah berkenan jika kami kirimkan rincian brosur lengkapnya?"
                else:
                    if response_lang == "en":
                        reply_text = f"Thank you for reaching out {lead_name}. For official pricing and package options, do you have any specific requirements in mind?"
                    else:
                        reply_text = f"Terima kasih atas pertanyaannya {lead_name}. Untuk rincian paket dan biaya resmi, apakah ada preferensi spesifik (jadwal atau tipe paket) yang Anda butuhkan?"
            else:
                if response_lang == "en":
                    reply_text = f"Thank you for the information {lead_name}. Your preference has been noted. Is there anything else you'd like to explore? (Type 'CS' to reach our team)."
                else:
                    reply_text = f"Terima kasih informasinya {lead_name}. Data preferensi Anda telah kami catat. Ada detail lain yang ingin Anda ketahui? (Ketik 'CS' untuk terhubung ke staf konsultan kami)."

        return ChatQueryResponse(
            reply_text=reply_text,
            detected_intent=intent,
            trigger_handover=should_handover,
            handover_reason=handover_reason,
            extracted_slots=extracted_slots,
            sources_cited=sources_cited,
            detected_language=detected_lang,
            scheduled_consultation=scheduled_consultation,
            token_usage=token_usage
        )

chat_agent = ChatAgent()
