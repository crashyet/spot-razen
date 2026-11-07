from fastapi import APIRouter, Depends, status
from app.core.security import verify_bearer_token
from app.schemas.landing_draft import LandingDraftRequest, LandingDraftResponse
from app.services.landing_builder_service import landing_builder_service

router = APIRouter()


@router.post(
    "/generate-draft",
    response_model=LandingDraftResponse,
    status_code=status.HTTP_200_OK,
    summary="Menyusun draf landing page otomatis berbasis profil produk (LP-01)",
    description="Menghasilkan draf landing page dengan judul, tajuk utama, manfaat, FAQ, ajakan bertindak, dan susunan blok terikat katalog resmi."
)
async def generate_landing_draft(
    request: LandingDraftRequest,
    token: str = Depends(verify_bearer_token)
):
    return await landing_builder_service.generate_draft(request)

