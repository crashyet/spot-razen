from fastapi.testclient import TestClient
from app.main import app
from app.core.config import settings

client = TestClient(app)
AUTH_HEADERS = {"Authorization": f"Bearer {settings.AI_SERVICE_SECRET_KEY}"}

def test_research_analyze_endpoint():
    payload = {
        "lead_name": "PT. Megah Konstruksi Abadi",
        "website_url": "https://megahkonstruksi.co.id",
        "industry_category": "KONSTRUKSI_ALAT_BERAT",
        "scraped_text": "PT Megah Konstruksi Abadi adalah kontraktor sipil di Surabaya. Sedang mengerjakan proyek jalan tol sepanjang 14 km di ruas Gresik-Lamongan.",
        "target_product": {
            "product_name": "Sewa Excavator & Crane Berat",
            "icp_criteria": "Perusahaan kontraktor jalan atau gedung dengan proyek aktif wilayah Jawa Timur"
        }
    }

    response = client.post("/api/v1/ai/research/analyze", json=payload, headers=AUTH_HEADERS)
    assert response.status_code == 200
    data = response.json()
    assert data["status"] == "SUCCESS"
    assert "business_summary" in data
    assert "icp_score" in data
    assert 0 <= data["icp_score"] <= 100
    assert "verified_facts" in data
    assert "assumptions" in data
    assert "icp_factors" in data
