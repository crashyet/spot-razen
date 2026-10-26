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
"""

class ChatAgent:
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
        # Inquiry price
        if any(w in low for w in ["harga", "biaya", "berapa", "tarif", "diskon", "promo", "paket", "ongkos", "bayar", "pricelist", "price"]):
            return "INQUIRY_PRICE"
        # Greeting
        if any(w in low for w in ["halo", "assalamu", "pagi", "siang", "sore", "malam", "hai", "tes", "ping"]) and len(low.split()) <= 4:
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
        intent = self.classify_intent(req.latest_user_message)
        extracted_slots = self.extract_slots(req.latest_user_message)
        should_handover, handover_reason = self.check_handover(intent, req.latest_user_message)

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
        lead_name = req.lead_profile.name if req.lead_profile and req.lead_profile.name else "Bapak/Ibu"
        system_content = BASE_SYSTEM_PROMPT.format(
            brand_id=req.brand_id,
            product_id=req.product_id
        )
        system_content += f"\n\nCONTEXT DOKUMEN RESMI:\n{context_text}"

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
                reply_text = f"Baik {lead_name}, pesan Anda kami teruskan segera ke staf konsultan kami agar dapat dibantu secara langsung. Mohon tunggu sebentar ya."
            elif intent == "GENERAL_GREETING":
                reply_text = f"Halo {lead_name}, salam hangat dari tim kami! Ada yang bisa kami bantu terkait informasi produk dan penawaran hari ini?"
            elif intent == "INQUIRY_PRICE":
                if retrieved_chunks:
                    snippet = retrieved_chunks[0].text[:200]
                    reply_text = f"Terima kasih {lead_name}. Berdasarkan katalog resmi kami:\n{snippet}\n\nApakah berkenan jika kami kirimkan rincian brosur lengkapnya?"
                else:
                    reply_text = f"Terima kasih atas pertanyaannya {lead_name}. Untuk rincian paket dan biaya resmi, apakah ada preferensi spesifik (jadwal atau tipe paket) yang Anda butuhkan?"
            else:
                reply_text = f"Terima kasih informasinya {lead_name}. Data preferensi Anda telah kami catat. Ada detail lain yang ingin Anda ketahui?"

        return ChatQueryResponse(
            reply_text=reply_text,
            detected_intent=intent,
            trigger_handover=should_handover,
            handover_reason=handover_reason,
            extracted_slots=extracted_slots,
            sources_cited=sources_cited,
            token_usage=token_usage
        )

chat_agent = ChatAgent()
