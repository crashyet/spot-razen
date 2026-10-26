"""
Razen AI Intelligence Service Entrypoint
Usage:
  python main.py
Or:
  uvicorn app.main:app --host 0.0.0.0 --port 8000 --reload
"""
import uvicorn
from app.core.config import settings
from app.main import app

if __name__ == "__main__":
    uvicorn.run(
        "app.main:app",
        host=settings.HOST,
        port=settings.PORT,
        reload=settings.DEBUG
    )
