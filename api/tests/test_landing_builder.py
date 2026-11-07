import pytest
from httpx import AsyncClient, ASGITransport
from app.main import app
from app.core.config import settings


@pytest.mark.asyncio
async def test_generate_landing_draft_unauthorized():
    transport = ASGITransport(app=app)
    async with AsyncClient(transport=transport, base_url="http://test") as client:
        resp = await client.post("/api/v1/ai/landing/generate-draft", json={"brand_name": "Razen", "product_name": "Produk"})
        assert resp.status_code == 401


@pytest.mark.asyncio
async def test_generate_landing_draft_success_grounded():
    headers = {"Authorization": f"Bearer {settings.AI_SERVICE_SECRET_KEY}"}
    payload = {
        "brand_name": "PT Razen Smart Service",
        "brand_id": 1,
        "product_name": "Layanan Umroh Reguler",
        "product_category": "Perjalanan & Ibadah",
        "description": "Paket perjalanan umroh 9 hari dengan akomodasi hotel bintang 4 di Madinah dan Makkah.",
        "target_market": "Keluarga muslim Indonesia",
        "service_area": "Nasional",
        "terms_conditions": "Wajib paspor berlaku minimal 7 bulan dan suntik meningitis.",
        "official_variants": [
            {
                "name": "Paket Quad 9 Hari",
                "price": 28500000,
                "formatted_price": "Rp 28.500.000",
                "terms": "Kamar sekamar berempat, makan 3x sehari"
            }
        ],
        "existing_faqs": [
            {"pertanyaan": "Apakah sudah termasuk visa?", "jawaban": "Ya, visa umroh sudah termasuk dalam paket."}
        ]
    }

    transport = ASGITransport(app=app)
    async with AsyncClient(transport=transport, base_url="http://test") as client:
        resp = await client.post("/api/v1/ai/landing/generate-draft", json=payload, headers=headers)
        assert resp.status_code == 200
        data = resp.json()
        assert data["success"] is True
        assert "judul" in data
        assert "tajuk_utama" in data
        assert len(data["manfaat"]) >= 2
        assert len(data["susunan_blok"]) == 8
        # Ensure mode_harga is otomatis in Harga block (Anti-halusinasi)
        harga_block = next((b for b in data["susunan_blok"] if b["tipe"] == "harga"), None)
        assert harga_block is not None
        assert harga_block["konfigurasi"]["mode_harga"] == "otomatis"

