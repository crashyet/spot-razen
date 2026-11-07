from fastapi import APIRouter
from app.api.v1.endpoints import (
    health,
    research,
    knowledge,
    chat,
    proposal,
    compliance,
    analytics,
    budget,
    ocr,
    segment,
    broadcast,
    landing
)

api_router = APIRouter()

# Healthcheck
api_router.include_router(health.router, tags=["Health"])

# Core AI Endpoints matching PRD 06
api_router.include_router(research.router, prefix="/api/v1/ai/research", tags=["AI Lead Research"])
api_router.include_router(knowledge.router, prefix="/api/v1/ai/knowledge", tags=["AI Knowledge Base"])
api_router.include_router(chat.router, prefix="/api/v1/ai/chat", tags=["AI Conversational Chatbot"])
api_router.include_router(proposal.router, prefix="/api/v1/ai/proposal", tags=["AI Proposal Synthesis"])
api_router.include_router(compliance.router, prefix="/api/v1/ai/compliance", tags=["AI Compliance Audit"])
api_router.include_router(analytics.router, prefix="/api/v1/ai/analytics", tags=["AI Quality Analytics"])
api_router.include_router(budget.router, prefix="/api/v1/ai/budget", tags=["AI Budget & Cost Control"])
api_router.include_router(ocr.router, prefix="/api/v1/ai/lead", tags=["AI Lead OCR"])
api_router.include_router(segment.router, prefix="/api/v1/ai/segment", tags=["AI Segment Suggestion"])
api_router.include_router(broadcast.router, prefix="/api/v1/ai/broadcast", tags=["AI Broadcast Copywriting"])
api_router.include_router(landing.router, prefix="/api/v1/ai/landing", tags=["AI Landing Page Builder"])
