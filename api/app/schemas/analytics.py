from pydantic import BaseModel, Field
from typing import List, Optional
from app.schemas.chat import MessageItem
from app.schemas.common import TokenUsage

class DimensionScore(BaseModel):
    name: str
    score: int = Field(..., ge=0, le=100)
    feedback: str

class ScoreChatRequest(BaseModel):
    cs_agent_name: Optional[str] = Field(default="CS Staff", description="CS Agent name")
    customer_name: Optional[str] = Field(default="Customer", description="Lead name")
    chat_transcript: List[MessageItem] = Field(..., description="Transcript of the chat messages")

class ScoreChatResponse(BaseModel):
    status: str = Field(default="SUCCESS")
    overall_score: int = Field(..., ge=0, le=100)
    dimensions: List[DimensionScore] = Field(default_factory=list)
    strengths: List[str] = Field(default_factory=list)
    areas_for_improvement: List[str] = Field(default_factory=list)
    coaching_summary: str
    token_usage: Optional[TokenUsage] = None
