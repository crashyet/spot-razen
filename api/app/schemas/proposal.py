from pydantic import BaseModel, Field
from typing import List, Optional, Dict, Any
from app.schemas.common import TokenUsage

class ProposalSynthesizeRequest(BaseModel):
    lead_name: str = Field(..., description="Target prospective client name")
    brand_name: str = Field(..., description="Brand name creating the proposal")
    product_name: str = Field(..., description="Product or service name")
    business_summary: str = Field(..., description="Summary from lead research")
    pain_points: List[str] = Field(default_factory=list, description="Identified pain points")
    selected_variant_name: str = Field(..., description="Selected product variant or package")
    price_offered: Optional[str] = Field(default=None, description="Official price or quote range")
    custom_terms: Optional[str] = Field(default=None, description="Additional custom notes")

class ProposalSynthesizeResponse(BaseModel):
    status: str = Field(default="SUCCESS")
    proposal_title: str
    executive_summary: str
    problem_statement: str
    proposed_solution: str
    deliverables: List[str]
    implementation_steps: List[str]
    call_to_action: str
    token_usage: Optional[TokenUsage] = None
