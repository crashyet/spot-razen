from pydantic_settings import BaseSettings, SettingsConfigDict
from pydantic import Field
from typing import Optional
from pathlib import Path

# Base directory for api
BASE_DIR = Path(__file__).resolve().parent.parent.parent

class Settings(BaseSettings):
    APP_NAME: str = "Razen AI Intelligence Service"
    APP_ENV: str = "development"
    HOST: str = "0.0.0.0"
    PORT: int = 8001
    DEBUG: bool = True

    # Security
    AI_SERVICE_SECRET_KEY: str = Field(default="razen_ai_secret_random_token_98374827364", description="Bearer token secret")

    # LLM Settings
    DEFAULT_FAST_MODEL: str = "gemini/gemini-flash-lite-latest"
    DEFAULT_REASONING_MODEL: str = "gemini/gemini-flash-lite-latest"
    FALLBACK_MODEL: str = "gemini/gemini-3.1-flash-lite,gemini/gemini-flash-latest"
    DAILY_LLM_BUDGET_USD: float = Field(default=10.0, description="Daily limit in USD for all LLM calls (RS-07, DB-06)")
    USD_TO_IDR_RATE: float = Field(default=16000.0, description="Conversion rate USD to IDR")

    # API Keys
    OPENAI_API_KEY: Optional[str] = None
    GEMINI_API_KEY: Optional[str] = None
    ANTHROPIC_API_KEY: Optional[str] = None
    DEEPSEEK_API_KEY: Optional[str] = None

    # Vector DB
    QDRANT_URL: Optional[str] = None
    QDRANT_API_KEY: Optional[str] = None
    QDRANT_LOCAL_PATH: str = str(BASE_DIR / "data" / "qdrant_storage")
    QDRANT_COLLECTION: str = "razen_staging_knowledge_hash128"

    # Embeddings
    EMBEDDING_MODEL: str = "text-embedding-3-small"

    model_config = SettingsConfigDict(
        env_file=str(BASE_DIR / ".env"),
        env_file_encoding="utf-8",
        extra="ignore"
    )

settings = Settings()
