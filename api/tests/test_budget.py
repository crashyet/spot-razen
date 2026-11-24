import pytest
from fastapi.testclient import TestClient
from app.main import app
from app.services.budget_service import budget_service
from app.services.llm_service import llm_service
from app.schemas.common import TokenUsage

client = TestClient(app)
AUTH_HEADERS = {"Authorization": "Bearer razen_ai_secret_random_token_98374827364"}

def test_budget_status_endpoint():
    res = client.get("/api/v1/ai/budget/status", headers=AUTH_HEADERS)
    assert res.status_code == 200
    data = res.json()
    assert "daily_budget_usd" in data
    assert "total_spent_usd" in data
    assert "remaining_budget_usd" in data
    assert "percentage_used" in data
    assert "is_budget_exceeded" in data
    assert "by_service" in data
    assert "by_brand" in data

def test_set_daily_budget():
    payload = {"daily_budget_usd": 15.5}
    res = client.post("/api/v1/ai/budget/set", json=payload, headers=AUTH_HEADERS)
    assert res.status_code == 200
    data = res.json()
    assert data["status"] == "SUCCESS"
    assert data["new_daily_budget_usd"] == 15.5
    assert budget_service.get_daily_budget_usd() == 15.5

@pytest.mark.asyncio
async def test_budget_exceeded_raises_error():
    # Set a tiny budget to trigger limit
    budget_service.set_daily_budget_usd(0.0001)

    # Record some usage that exceeds 0.0001
    usage = TokenUsage(prompt_tokens=1000, completion_tokens=500, total_tokens=1500, estimated_cost_idr=25.0)
    budget_service.record_usage(service_name="research", token_usage=usage, brand_id="brand_123")

    assert budget_service.is_budget_exceeded() is True

    # When generate_completion is called, it should raise HTTPException 429 (no simulated fallback)
    from fastapi import HTTPException
    with pytest.raises(HTTPException) as excinfo:
        await llm_service.generate_completion(
            messages=[{"role": "user", "content": "Riset prospek"}],
            service_name="research"
        )
    assert excinfo.value.status_code == 429
    assert "Kuota anggaran harian" in excinfo.value.detail

    # Restore reasonable budget
    budget_service.set_daily_budget_usd(10.0)

