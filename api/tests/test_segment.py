"""Unit test untuk endpoint saran pemetaan segmen ke produk AI (SG-05)."""

from fastapi.testclient import TestClient
from app.main import app

client = TestClient(app)
AUTH_HEADER = {"Authorization": "Bearer razen_ai_secret_random_token_98374827364"}


def test_suggest_segments_for_product():
    payload = {
        "product_name": "Paket Umroh Eksklusif 12 Hari",
        "product_category": "Umroh & Haji",
        "target_market": "Masyarakat Muslim menengah ke atas, profesional, dan pengusaha",
        "price_range": "Rp 35.000.000 - Rp 45.000.000",
        "available_cities": ["Surabaya", "Jakarta", "Bandung"],
        "available_industries": ["Kesehatan & Klinik", "Kontraktor & Konstruksi"],
        "brand_id": 1,
    }

    response = client.post("/api/v1/ai/segment/suggest", json=payload, headers=AUTH_HEADER)

    assert response.status_code == 200
    data = response.json()
    assert "analysis_summary" in data
    assert "suggestions" in data
    assert len(data["suggestions"]) > 0

    first = data["suggestions"][0]
    assert "segment_name" in first
    assert "match_score" in first
    assert "match_reason" in first
    assert "filter_criteria" in first

