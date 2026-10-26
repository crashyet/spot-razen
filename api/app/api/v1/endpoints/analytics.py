from fastapi import APIRouter, Depends
from app.core.security import verify_bearer_token
from app.schemas.analytics import ScoreChatRequest, ScoreChatResponse
from app.services.analytics_engine import analytics_engine

router = APIRouter()

@router.post(
    "/score-chat",
    response_model=ScoreChatResponse,
    summary="Mengevaluasi skor kualitas percakapan CS (Empati, Akurasi, Solutif)",
    dependencies=[Depends(verify_bearer_token)]
)
async def score_chat(request: ScoreChatRequest):
    return await analytics_engine.evaluate_chat(request)
