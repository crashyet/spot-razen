from fastapi import APIRouter, Depends
from app.core.security import verify_bearer_token
from app.schemas.proposal import ProposalSynthesizeRequest, ProposalSynthesizeResponse
from app.services.proposal_engine import proposal_engine

router = APIRouter()

@router.post(
    "/synthesize",
    response_model=ProposalSynthesizeResponse,
    summary="Menghasilkan draf narasi solusi kustom untuk proposal PDF",
    dependencies=[Depends(verify_bearer_token)]
)
async def synthesize_proposal(request: ProposalSynthesizeRequest):
    return await proposal_engine.synthesize_proposal(request)
