"""Endpoint API Saran Pemetaan Segmen Produk ke Basis Lead (SG-05)."""

from fastapi import APIRouter, Depends
from app.core.security import verify_bearer_token
from app.schemas.segment_suggestion import (
    ProductMarketFitRequest,
    ProductMarketFitResponse,
)
from app.services.segment_suggester import segment_suggester

router = APIRouter()


@router.post(
    "/suggest",
    response_model=ProductMarketFitResponse,
    dependencies=[Depends(verify_bearer_token)],
    summary="Saran Pemetaan Segmen untuk Produk (SG-05)",
)
async def suggest_segments_for_product(
    request: ProductMarketFitRequest,
) -> ProductMarketFitResponse:
    """Mencocokkan kriteria target pasar produk dengan data lead dan memberikan rekomendasi segmen beserta alasannya."""
    return await segment_suggester.suggest_segments(request)

