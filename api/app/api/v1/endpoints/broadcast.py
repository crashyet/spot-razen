from fastapi import APIRouter, Depends, status
from app.core.security import verify_bearer_token
from app.schemas.broadcast import BroadcastCopyRequest, BroadcastCopyResponse
from app.services.broadcast_copyman import broadcast_copy_service

router = APIRouter()


@router.post(
    "/generate-copy",
    response_model=BroadcastCopyResponse,
    status_code=status.HTTP_200_OK,
    summary="Menghasilkan saran variasi copy broadcast AI (BC-06)",
    description="Menghasilkan variasi pesan siaran persuasif yang sudah dipersonalisasi dengan tag dan klausul kepatuhan anti-spam."
)
async def generate_broadcast_copy(
    request: BroadcastCopyRequest,
    token: str = Depends(verify_bearer_token)
):
    return await broadcast_copy_service.generate_copy(request)

