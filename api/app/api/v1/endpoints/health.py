from fastapi import APIRouter
from app.core.config import settings
from datetime import datetime

router = APIRouter()

@router.get("/health", tags=["Health"])
async def health_check():
    return {
        "status": "HEALTHY",
        "service": settings.APP_NAME,
        "environment": settings.APP_ENV,
        "timestamp": datetime.now().isoformat(),
        "models": {
            "fast_model": settings.DEFAULT_FAST_MODEL,
            "reasoning_model": settings.DEFAULT_REASONING_MODEL,
            "fallback_model": settings.FALLBACK_MODEL
        }
    }
