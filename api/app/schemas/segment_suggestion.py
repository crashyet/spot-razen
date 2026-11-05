"""Schema data transfer untuk saran pemetaan segmen ke produk (SG-05)."""

from typing import Any, Dict, List, Optional
from pydantic import BaseModel, Field


class ProductMarketFitRequest(BaseModel):
    product_name: str = Field(..., description="Nama produk penawaran")
    product_category: Optional[str] = Field(default=None, description="Kategori produk")
    target_market: Optional[str] = Field(default=None, description="Deskripsi target pasar dari data produk")
    price_range: Optional[str] = Field(default=None, description="Rentang harga atau paket produk")
    available_cities: List[str] = Field(default_factory=list, description="Daftar sebaran kota prospek di basis data")
    available_industries: List[str] = Field(default_factory=list, description="Daftar sebaran kategori industri di basis data")
    brand_id: Optional[int] = Field(default=None, description="ID Brand pemilik produk")


class SegmentSuggestionItem(BaseModel):
    segment_name: str = Field(..., description="Nama usulan segmen yang cocok")
    match_score: int = Field(..., ge=0, le=100, description="Skor kecocokan target pasar (0-100)")
    match_reason: str = Field(..., description="Penjelasan rasional alasan kecocokan produk terhadap segmen ini")
    filter_criteria: Dict[str, Any] = Field(default_factory=dict, description="Kriteria filter dinamis untuk segmen")
    recommended_angle: str = Field(..., description="Sudut pendekatan pesan penawaran / komunikasi")


class ProductMarketFitResponse(BaseModel):
    suggestions: List[SegmentSuggestionItem] = Field(default_factory=list)
    analysis_summary: str = Field(..., description="Ringkasan analisis AI mengenai kesesuaian pasar")

