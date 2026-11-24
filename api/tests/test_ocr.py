"""Unit test untuk endpoint OCR Kartu Nama AI (LD-02)."""

import pytest
from fastapi.testclient import TestClient
from app.main import app

client = TestClient(app)
AUTH_HEADER = {"Authorization": "Bearer razen_ai_secret_random_token_98374827364"}


def test_ocr_card_empty_image_returns_error():
    payload = {
        "image_base64": "iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=",
        "mime_type": "image/png",
        "brand_id": 1,
    }

    response = client.post("/api/v1/ai/lead/ocr-card", json=payload, headers=AUTH_HEADER)

    assert response.status_code == 400
    data = response.json()
    assert "detail" in data or "message" in data


def test_ocr_card_requires_auth():
    payload = {
        "image_base64": "dummy",
        "mime_type": "image/jpeg",
    }

    response = client.post("/api/v1/ai/lead/ocr-card", json=payload)
    assert response.status_code == 401

