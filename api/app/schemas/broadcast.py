from typing import List, Optional
from pydantic import BaseModel, Field


class BroadcastCopyRequest(BaseModel):
    brand_name: str = Field(..., description="Nama brand/merek pengirim")
    product_or_topic: str = Field(..., description="Nama produk atau topik utama broadcast")
    channel: str = Field("whatsapp", description="Kanal pengiriman: whatsapp atau email")
    tone: str = Field("persuasif", description="Nada pesan: persuasif, promo_terbatas, profesional, santai")
    target_audience: Optional[str] = Field(None, description="Deskripsi singkat profil target audiens")
    key_benefits: Optional[List[str]] = Field(default_factory=list, description="Poin manfaat utama yang ingin disampaikan")
    call_to_action: Optional[str] = Field(None, description="Tindakan yang diinginkan (misal: Balas pesan ini, Kunjungi link)")
    include_opt_out: bool = Field(True, description="Apakah menyertakan instruksi opt-out STOP sesuai UU PDP & Meta")


class BroadcastCopyOption(BaseModel):
    title: str = Field(..., description="Judul variasi (misal: Varian A: Pendek & Langsung)")
    content: str = Field(..., description="Isi teks pesan broadcast lengkap dengan tag personalisasi")
    call_to_action: str = Field(..., description="Kalimat CTA")


class BroadcastCopyResponse(BaseModel):
    success: bool = True
    topic: str
    channel: str
    variations: List[BroadcastCopyOption]
    compliance_tips: List[str]

