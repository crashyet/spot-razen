import json
import re
import logging
from app.services.llm_service import llm_service
from app.schemas.proposal import (
    ProposalSynthesizeRequest, ProposalSynthesizeResponse
)

logger = logging.getLogger("razen.ai.proposal")

PROPOSAL_PROMPT = """Anda adalah Senior Enterprise Solution Architect untuk {brand_name}.
Tugas Anda adalah menyusun dokumen penawaran solusi (Proposal Bisnis) yang profesional, persuasif, dan sangat personal untuk calon klien {lead_name}.

DATA INPUT:
- Ringkasan Bisnis Prospek: {business_summary}
- Tantangan / Pain Points: {pain_points}
- Paket Solusi yang Ditawarkan: {selected_variant_name} ({product_name})
- Kisaran Biaya / Syarat: {price_offered}
- Catatan Tambahan: {custom_terms}

STRUKTUR OUTPUT (WAJIB JSON FORMAT):
{{
  "proposal_title": "...",
  "executive_summary": "...",
  "problem_statement": "...",
  "proposed_solution": "...",
  "deliverables": ["...", "..."],
  "implementation_steps": ["...", "..."],
  "call_to_action": "..."
}}
"""

class ProposalEngine:
    async def synthesize_proposal(self, req: ProposalSynthesizeRequest) -> ProposalSynthesizeResponse:
        prompt = PROPOSAL_PROMPT.format(
            brand_name=req.brand_name,
            lead_name=req.lead_name,
            business_summary=req.business_summary,
            pain_points=", ".join(req.pain_points) if req.pain_points else "Efisiensi operasional",
            selected_variant_name=req.selected_variant_name,
            product_name=req.product_name,
            price_offered=req.price_offered or "Sesuai kesepakatan spesifikasi",
            custom_terms=req.custom_terms or "-"
        )

        messages = [
            {"role": "system", "content": "Anda adalah konsultan proposal bisnis enterprise."},
            {"role": "user", "content": prompt}
        ]

        llm_res = await llm_service.generate_completion(messages=messages, temperature=0.3, max_tokens=2000)
        content = llm_res.get("content", "")
        token_usage = llm_res.get("token_usage")

        # Try parsing JSON
        try:
            match = re.search(r'\{.*\}', content, re.DOTALL)
            if match:
                data = json.loads(match.group(0), strict=False)
                return ProposalSynthesizeResponse(
                    status="SUCCESS",
                    proposal_title=data.get("proposal_title", f"Proposal Solusi {req.product_name} untuk {req.lead_name}"),
                    executive_summary=data.get("executive_summary", ""),
                    problem_statement=data.get("problem_statement", ""),
                    proposed_solution=data.get("proposed_solution", ""),
                    deliverables=data.get("deliverables", []),
                    implementation_steps=data.get("implementation_steps", []),
                    call_to_action=data.get("call_to_action", "Hubungi perwakilan konsultan kami untuk implementasi."),
                    token_usage=token_usage
                )
        except Exception:
            pass

        # Fallback structured proposal
        return ProposalSynthesizeResponse(
            status="SUCCESS",
            proposal_title=f"Proposal Penawaran Kerjasama {req.product_name} - {req.lead_name}",
            executive_summary=f"Dokumen ini merangkum rekomendasi solusi {req.product_name} dari {req.brand_name} yang disesuaikan untuk mendukung target operasional {req.lead_name}.",
            problem_statement=f"Berdasarkan analisis kebutuhan, {req.lead_name} menghadapi tantangan dalam: " + (", ".join(req.pain_points) if req.pain_points else "optimalisasi proses kerja."),
            proposed_solution=f"Kami mengusulkan implementasi paket '{req.selected_variant_name}' yang memberikan kepastian mutu, keandalan, dan efisiensi waktu.",
            deliverables=[
                f"Penyediaan unit/layanan paket {req.selected_variant_name}",
                "Dukungan teknis dan konsultasi berkala",
                "Laporan transparansi operasional"
            ],
            implementation_steps=[
                "1. Konfirmasi spesifikasi & penandatanganan kesepakatan",
                "2. Mobilisasi sumber daya dan onboarding",
                "3. Serah terima dan pemantauan performa"
            ],
            call_to_action="Silakan hubungi account manager kami untuk konfirmasi jadwal pelaksanaan.",
            token_usage=token_usage
        )

proposal_engine = ProposalEngine()
