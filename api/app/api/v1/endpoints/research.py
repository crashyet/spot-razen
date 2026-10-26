from fastapi import APIRouter, Depends
from app.core.security import verify_bearer_token
from app.schemas.research import LeadResearchRequest, LeadResearchResponse
from app.services.research_engine import research_engine

router = APIRouter()

@router.post(
    "/analyze",
    response_model=LeadResearchResponse,
    summary="Menganalisis data web lead, mengekstrak fakta vs asumsi, dan skor ICP",
    dependencies=[Depends(verify_bearer_token)]
)
async def analyze_lead(request: LeadResearchRequest):
    return await research_engine.analyze_lead(request)
