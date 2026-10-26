import logging
from fastapi import FastAPI, HTTPException
from fastapi.exceptions import RequestValidationError
from fastapi.middleware.cors import CORSMiddleware
from contextlib import asynccontextmanager
import uvicorn

from app.core.config import settings
from app.core.exceptions import (
    custom_http_exception_handler,
    validation_exception_handler,
    global_exception_handler
)
from app.api.v1.api_router import api_router

# Configure logging
logging.basicConfig(
    level=logging.INFO if settings.DEBUG else logging.WARNING,
    format="%(asctime)s [%(levelname)s] %(name)s: %(message)s"
)
logger = logging.getLogger("razen.ai")

@asynccontextmanager
async def lifespan(app: FastAPI):
    logger.info(f"=== Starting {settings.APP_NAME} ({settings.APP_ENV}) ===")
    logger.info(f"Fast Model: {settings.DEFAULT_FAST_MODEL}")
    logger.info(f"Reasoning Model: {settings.DEFAULT_REASONING_MODEL}")
    yield
    logger.info("=== Shutting down Razen AI Service ===")

app = FastAPI(
    title=settings.APP_NAME,
    description="Python AI Intelligence Microservice untuk Riset Prospek, Hybrid RAG, Chatbot CS, Proposal & Audit Kepatuhan.",
    version="1.0.0",
    docs_url="/docs",
    redoc_url="/redoc",
    lifespan=lifespan
)

# CORS Middleware
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# Exception Handlers
app.add_exception_handler(HTTPException, custom_http_exception_handler)
app.add_exception_handler(RequestValidationError, validation_exception_handler)
app.add_exception_handler(Exception, global_exception_handler)

# Include v1 Router
app.include_router(api_router)

if __name__ == "__main__":
    uvicorn.run(
        "app.main:app",
        host=settings.HOST,
        port=settings.PORT,
        reload=settings.DEBUG
    )
