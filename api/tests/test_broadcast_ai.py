"""Unit test untuk endpoint saran copy broadcast AI (BC-06)."""

from fastapi.testclient import TestClient
from app.main import app

client = TestClient(app)
AUTH_HEADER = {"Authorization": "Bearer razen_ai_secret_random_token_98374827364"}


def test_generate_broadcast_copy_whatsapp():
    payload = {
        "brand_name": "Razen Smart Service",
        "product_or_topic": "ERP Cloud Terintegrasi",
        "channel": "whatsapp",
        "tone": "persuasif",
        "target_audience": "Pemilik usaha retail dan logistik",
        "call_to_action": "Balas chat ini untuk konsultasi gratis",
        "include_opt_out": True
    }
    response = client.post("/api/v1/ai/broadcast/generate-copy", json=payload, headers=AUTH_HEADER)
    assert response.status_code == 200
    data = response.json()
    assert data["success"] is True
    assert len(data["variations"]) >= 2
    first_variant = data["variations"][0]["content"]
    assert "{nama}" in first_variant
    assert "Razen Smart Service" in first_variant
    assert "STOP" in first_variant
