from fastapi.testclient import TestClient
from app.main import app
from app.core.config import settings

client = TestClient(app)

def test_missing_auth_header():
    # Calling protected endpoint without token should return 401
    response = client.post("/api/v1/ai/research/analyze", json={})
    assert response.status_code == 401
    assert response.json()["status"] == "ERROR"

def test_invalid_bearer_token():
    # Calling protected endpoint with invalid token should return 403
    headers = {"Authorization": "Bearer wrong_token_123"}
    response = client.post("/api/v1/ai/research/analyze", json={}, headers=headers)
    assert response.status_code == 403
    assert response.json()["status"] == "ERROR"
