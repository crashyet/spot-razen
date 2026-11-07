from typing import List, Dict, Any, Optional
from pydantic import BaseModel, Field


class OfficialVariantInfo(BaseModel):
    name: str
    price: float
    formatted_price: Optional[str] = None
    terms: Optional[str] = None


class LandingDraftRequest(BaseModel):
    brand_name: str
    brand_id: Optional[int] = None
    product_name: str
    product_category: Optional[str] = None
    product_type_slug: Optional[str] = None
    preset_id: Optional[str] = "standar"
    description: Optional[str] = None
    target_market: Optional[str] = None
    service_area: Optional[str] = None
    terms_conditions: Optional[str] = None
    existing_faqs: Optional[List[Dict[str, str]]] = Field(default_factory=list)
    official_variants: Optional[List[Dict[str, Any]]] = Field(default_factory=list)
    knowledge_snippets: Optional[List[str]] = Field(default_factory=list)
    media_urls: Optional[List[str]] = Field(default_factory=list)


class LandingDraftBlock(BaseModel):
    tipe: str
    judul: str
    konten: Optional[str] = ""
    konfigurasi: Optional[Dict[str, Any]] = Field(default_factory=dict)
    gaya: Optional[Dict[str, Any]] = Field(default_factory=dict)


class LandingDraftResponse(BaseModel):
    success: bool
    source: str = "ai"  # "ai" or "fallback"
    judul: str
    tajuk_utama: str
    manfaat: List[str] = Field(default_factory=list)
    item_faq: List[Dict[str, str]] = Field(default_factory=list)
    ajakan_bertindak: str
    susunan_blok: List[Dict[str, Any]] = Field(default_factory=list)
    compliance_notes: Optional[List[str]] = Field(default_factory=list)

