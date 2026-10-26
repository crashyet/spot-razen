from fastapi.testclient import TestClient
from app.main import app
from app.core.config import settings

client = TestClient(app)
AUTH_HEADERS = {"Authorization": f"Bearer {settings.AI_SERVICE_SECRET_KEY}"}

def test_compliance_audit_flags_violation():
    payload = {
        "channel": "META_ADS",
        "content_text": "Dijamin 100% untung pasti kaya tanpa risiko total!",
        "product_category": "INVESTASI"
    }
    response = client.post("/api/v1/ai/compliance/audit", json=payload, headers=AUTH_HEADERS)
    assert response.status_code == 200
    data = response.json()
    assert data["status"] == "FLAGGED"
    assert data["is_safe_to_publish"] is False
    assert len(data["issues_found"]) >= 1

def test_compliance_audit_passes_clean_text():
    payload = {
        "channel": "WHATSAPP_BROADCAST",
        "content_text": "Selamat pagi, Razen Travel menyediakan informasi paket umroh akhir tahun berizin resmi Kemenag RI No. 123/2024. Syarat & ketentuan berlaku.",
        "product_category": "UMROH"
    }
    response = client.post("/api/v1/ai/compliance/audit", json=payload, headers=AUTH_HEADERS)
    assert response.status_code == 200
    data = response.json()
    assert data["status"] == "PASSED"
    assert data["is_safe_to_publish"] is True
