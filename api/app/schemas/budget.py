from pydantic import BaseModel, Field
from typing import Optional, Dict, Any

class BudgetStatusResponse(BaseModel):
    date: str
    daily_budget_usd: float
    total_spent_usd: float
    total_spent_idr: float
    remaining_budget_usd: float
    percentage_used: float
    is_budget_exceeded: bool
    fallback_active: bool
    total_requests: int
    total_tokens: int
    by_service: Dict[str, Any] = Field(default_factory=dict)
    by_brand: Dict[str, Any] = Field(default_factory=dict)

class SetBudgetRequest(BaseModel):
    daily_budget_usd: float = Field(..., gt=0, description="New daily LLM budget limit in USD")

class SetBudgetResponse(BaseModel):
    status: str = Field(default="SUCCESS")
    message: str
    new_daily_budget_usd: float

