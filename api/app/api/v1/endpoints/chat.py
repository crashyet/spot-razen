from fastapi import APIRouter, Depends
from app.core.security import verify_bearer_token
from app.schemas.chat import ChatQueryRequest, ChatQueryResponse
from app.services.chat_agent import chat_agent

router = APIRouter()

@router.post(
    "/query",
    response_model=ChatQueryResponse,
    summary="Menghasilkan balasan percakapan (RAG + kualifikasi lead + cek handover)",
    dependencies=[Depends(verify_bearer_token)]
)
async def chat_query(request: ChatQueryRequest):
    return await chat_agent.handle_chat(request)
