from pydantic import BaseModel, Field
from typing import Optional, Any, Dict, List

class TokenUsage(BaseModel):
    prompt_tokens: int = Field(default=0, description="Tokens used in prompt")
    completion_tokens: int = Field(default=0, description="Tokens used in completion")
    total_tokens: int = Field(default=0, description="Total tokens consumed")
    estimated_cost_idr: float = Field(default=0.0, description="Estimated cost in Indonesian Rupiah")

class BaseApiResponse(BaseModel):
    status: str = Field(default="SUCCESS", description="SUCCESS | ERROR | WARNING")
    message: Optional[str] = Field(default=None, description="Optional informational message")
