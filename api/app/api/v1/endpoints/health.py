from fastapi import APIRouter
from app.core.config import settings
from app.services.vector_service import vector_service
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
        },
        "vector_db": {
            "type": "qdrant",
            "connected": vector_service.is_connected(),
            "mode": "remote_qdrant" if settings.QDRANT_URL else "local_embedded",
            "collection": vector_service.collection_name,
            "total_points": vector_service.get_points_count()
        }
    }
