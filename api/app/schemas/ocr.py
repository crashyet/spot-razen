"""Schema data transfer untuk ekstraksi OCR kartu nama (LD-02)."""

from typing import Optional
from pydantic import BaseModel, Field


class BusinessCardOCRRequest(BaseModel):
    image_base64: str = Field(..., description="String gambar kartu nama dalam encoding base64")
    mime_type: str = Field(default="image/jpeg", description="Tipe MIME gambar, cth: image/jpeg, image/png")
    brand_id: Optional[int] = Field(default=None, description="ID Brand pengunggah kartu nama")


class BusinessCardOCRResponse(BaseModel):
    name: Optional[str] = Field(default=None, description="Nama pemilik kartu nama")
    job_title: Optional[str] = Field(default=None, description="Jabatan atau profesi")
    company_name: Optional[str] = Field(default=None, description="Nama perusahaan atau entitas usaha")
    phone: Optional[str] = Field(default=None, description="Nomor telepon atau WhatsApp")
    email: Optional[str] = Field(default=None, description="Alamat email kontak")
    address: Optional[str] = Field(default=None, description="Alamat kantor atau lokasi")
    website: Optional[str] = Field(default=None, description="Situs web perusahaan")
    confidence_score: float = Field(default=0.9, ge=0.0, le=1.0, description="Tingkat keyakinan ekstraksi AI")
    raw_text: Optional[str] = Field(default=None, description="Teks mentah hasil pembacaan")

