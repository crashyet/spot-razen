"""Endpoint API OCR Ekstraksi Kartu Nama (LD-02)."""

from fastapi import APIRouter, Depends
from app.core.security import verify_bearer_token
from app.schemas.ocr import BusinessCardOCRRequest, BusinessCardOCRResponse
from app.services.ocr_service import ocr_service

router = APIRouter()


@router.post(
    "/ocr-card",
    response_model=BusinessCardOCRResponse,
    dependencies=[Depends(verify_bearer_token)],
    summary="Ekstraksi Data Kartu Nama AI (LD-02)",
)
async def extract_business_card(
    request: BusinessCardOCRRequest,
) -> BusinessCardOCRResponse:
    """Mengekstrak nama, jabatan, perusahaan, nomor telepon, email dari gambar kartu nama."""
    return await ocr_service.extract_business_card(
        image_base64=request.image_base64,
        mime_type=request.mime_type,
        brand_id=request.brand_id,
    )
