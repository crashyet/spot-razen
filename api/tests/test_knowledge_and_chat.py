from fastapi.testclient import TestClient
from app.main import app
from app.core.config import settings

client = TestClient(app)
AUTH_HEADERS = {"Authorization": f"Bearer {settings.AI_SERVICE_SECRET_KEY}"}

def test_knowledge_embed_and_chat_pipeline():
    # 1. Embed document
    embed_payload = {
        "brand_id": "brand_razen_travel",
        "product_id": "prod_umroh_vip",
        "doc_id": "doc_brosur_umroh_2026",
        "doc_title": "Brosur Umroh VIP 2026.pdf",
        "doc_type": "BROCHURE",
        "content_text": "Paket Umroh VIP Akhir Tahun 2026 dengan Hotel Pullman Zamzam Bintang 5 Makkah. Biaya mulai Rp 39.500.000 per orang untuk paket Double.",
        "valid_until": "2026-12-31"
    }
    embed_res = client.post("/api/v1/ai/knowledge/embed", json=embed_payload, headers=AUTH_HEADERS)
    assert embed_res.status_code == 200
    assert embed_res.json()["chunks_indexed"] >= 1

    # 2. Query chat with RAG
    chat_payload = {
        "session_id": "wa_session_test_001",
        "product_id": "prod_umroh_vip",
        "brand_id": "brand_razen_travel",
        "lead_profile": {
            "name": "Bpk. Hendra",
            "city": "Surabaya",
            "known_slots": {}
        },
        "conversation_history": [],
        "latest_user_message": "Berapa biaya umroh untuk 2 orang?"
    }
    chat_res = client.post("/api/v1/ai/chat/query", json=chat_payload, headers=AUTH_HEADERS)
    assert chat_res.status_code == 200
    chat_data = chat_res.json()
    assert "reply_text" in chat_data
    assert chat_data["detected_intent"] == "INQUIRY_PRICE"
    assert chat_data["extracted_slots"].get("pax_count") == 2

    # 3. Test Human Handover trigger
    handover_payload = {
        "session_id": "wa_session_test_001",
        "product_id": "prod_umroh_vip",
        "brand_id": "brand_razen_travel",
        "lead_profile": {"name": "Bpk. Hendra"},
        "conversation_history": [],
        "latest_user_message": "Tolong sambungkan saya dengan CS manusia langsung sekarang!"
    }
    handover_res = client.post("/api/v1/ai/chat/query", json=handover_payload, headers=AUTH_HEADERS)
    assert handover_res.status_code == 200
    handover_data = handover_res.json()
    assert handover_data["trigger_handover"] is True
    assert handover_data["detected_intent"] == "ASK_HUMAN"

    # 4. Delete document
    del_payload = {
        "brand_id": "brand_razen_travel",
        "product_id": "prod_umroh_vip",
        "doc_id": "doc_brosur_umroh_2026"
    }
    del_res = client.post("/api/v1/ai/knowledge/delete", json=del_payload, headers=AUTH_HEADERS)
    assert del_res.status_code == 200
    assert del_res.json()["status"] == "SUCCESS"
