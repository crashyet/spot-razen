from fastapi.testclient import TestClient
from app.main import app
from app.core.config import settings

client = TestClient(app)
AUTH_HEADERS = {"Authorization": f"Bearer {settings.AI_SERVICE_SECRET_KEY}"}

def test_proposal_synthesize_endpoint():
    payload = {
        "lead_name": "PT. Megah Konstruksi Abadi",
        "brand_name": "Razen Heavy Equipment",
        "product_name": "Sewa Excavator 20 Ton",
        "business_summary": "Kontraktor jalan tol di Jawa Timur.",
        "pain_points": ["Kekurangan armada alat berat 20T", "Deadline proyek ketat"],
        "selected_variant_name": "Paket Sewa Bulanan All-in",
        "price_offered": "Rp 45.000.000 / bulan",
        "custom_terms": "Termasuk operator dan maintenance."
    }
    response = client.post("/api/v1/ai/proposal/synthesize", json=payload, headers=AUTH_HEADERS)
    assert response.status_code == 200
    data = response.json()
    assert data["status"] == "SUCCESS"
    assert "proposal_title" in data
    assert "executive_summary" in data
    assert len(data["deliverables"]) >= 1

def test_analytics_score_chat_endpoint():
    payload = {
        "cs_agent_name": "Sarah",
        "customer_name": "Bpk. Budi",
        "chat_transcript": [
            {"role": "user", "content": "Halo, saya mau tanya paket sewa crane."},
            {"role": "assistant", "content": "Halo Bpk. Budi, salam hangat! Kami siap membantu kebutuhan sewa crane untuk proyek Anda. Untuk kapasitas berapa ton yang dibutuhkan?"},
            {"role": "user", "content": "Kapasitas 50 ton untuk bulan depan."},
            {"role": "assistant", "content": "Baik Bpk. Budi, unit 50 ton kami tersedia. Segera kami siapkan penawaran resminya ya, terima kasih!"}
        ]
    }
    response = client.post("/api/v1/ai/analytics/score-chat", json=payload, headers=AUTH_HEADERS)
    assert response.status_code == 200
    data = response.json()
    assert data["status"] == "SUCCESS"
    assert 0 <= data["overall_score"] <= 100
    assert len(data["dimensions"]) >= 1
