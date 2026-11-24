import pytest
from fastapi.testclient import TestClient
from app.main import app
from app.core.config import settings
from app.services.vector_service import vector_service

client = TestClient(app)
AUTH_HEADERS = {"Authorization": f"Bearer {settings.AI_SERVICE_SECRET_KEY}"}


def test_qdrant_connectivity_and_health():
    """Memverifikasi endpoint /health menyertakan informasi status Vector DB Qdrant."""
    res = client.get("/health")
    assert res.status_code == 200
    data = res.json()
    assert "vector_db" in data
    assert data["vector_db"]["type"] == "qdrant"
    assert data["vector_db"]["collection"] == vector_service.collection_name
    assert "connected" in data["vector_db"]


@pytest.mark.asyncio
async def test_qdrant_upsert_search_and_delete_flow():
    """Menguji siklus hidup lengkap indexing, pencarian vektor dense, dan delete di Qdrant."""
    brand_id = "brand_qdrant_verify"
    product_id = "prod_qdrant_verify"
    doc_id = "doc_qdrant_spec_01"

    # 1. Embed document via API
    payload = {
        "brand_id": brand_id,
        "product_id": product_id,
        "doc_id": doc_id,
        "doc_title": "Spesifikasi Layanan Cloud.pdf",
        "doc_type": "MANUAL",
        "content_text": "Layanan Cloud ERP Razen mendukung integrasi Qdrant Vector DB untuk semantic search berkecepatan tinggi dengan isolasi multi-tenant.",
        "valid_until": "2027-12-31"
    }
    embed_res = client.post("/api/v1/ai/knowledge/embed", json=payload, headers=AUTH_HEADERS)
    assert embed_res.status_code == 200
    embed_data = embed_res.json()
    assert embed_data["status"] == "SUCCESS"
    assert embed_data["chunks_indexed"] >= 1

    # 2. Search dense directly via vector_service
    results = await vector_service.search_dense(
        query="integrasi semantic search Qdrant",
        brand_id=brand_id,
        product_id=product_id,
        limit=3
    )
    assert len(results) >= 1
    assert any("Qdrant" in r.text for r in results)
    assert results[0].metadata["brand_id"] == brand_id

    # 3. Candidate records for BM25
    candidates = vector_service.get_candidate_records(brand_id=brand_id, product_id=product_id)
    assert len(candidates) >= 1
    assert candidates[0]["brand_id"] == brand_id

    # 4. Delete document
    del_res = client.post(
        "/api/v1/ai/knowledge/delete",
        json={"brand_id": brand_id, "product_id": product_id, "doc_id": doc_id},
        headers=AUTH_HEADERS
    )
    assert del_res.status_code == 200
    assert del_res.json()["status"] == "SUCCESS"
    assert del_res.json()["deleted_count"] >= 1

    # 5. Verify search returns empty after deletion
    post_del_results = await vector_service.search_dense(
        query="integrasi semantic search Qdrant",
        brand_id=brand_id,
        product_id=product_id,
        limit=3
    )
    assert len(post_del_results) == 0
