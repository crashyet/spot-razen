import json
import re
import logging
from fastapi import HTTPException, status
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

        # Parsing JSON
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
            raise ValueError("Keluaran LLM tidak memuat dokumen JSON yang valid.")
        except HTTPException:
            raise
        except Exception as e:
            logger.error("Gagal menyusun proposal AI: %s", str(e), exc_info=True)
            raise HTTPException(
                status_code=status.HTTP_502_BAD_GATEWAY,
                detail=f"Gagal menyusun proposal otomatis: Model AI tidak menghasilkan keluaran proposal terstruktur yang valid ({str(e)})."
            )

proposal_engine = ProposalEngine()
