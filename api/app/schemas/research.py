from pydantic import BaseModel, Field
from typing import List, Optional, Dict
from app.schemas.common import TokenUsage

class TargetProductInfo(BaseModel):
    product_name: str = Field(..., description="Target Razen product to sell")
    icp_criteria: str = Field(..., description="Ideal Customer Profile guidelines/criteria")

class LeadResearchRequest(BaseModel):
    lead_name: str = Field(..., description="Name of company or individual lead")
    website_url: Optional[str] = Field(default=None, description="Public website URL of lead")
    industry_category: str = Field(..., description="Industry category (e.g. KONSTRUKSI, TRAVEL, OTOMOTIF)")
    scraped_text: str = Field(..., description="Raw scraped snippets, Google Maps reviews, or about-us text")
    target_product: TargetProductInfo = Field(..., description="Product offered by Razen")

class VerifiedFact(BaseModel):
    statement: str = Field(..., description="Objective verified fact about the lead")
    source_url: Optional[str] = Field(default=None, description="Source URL or reference")
    evidence_quote: str = Field(..., description="Exact textual quote proving this fact")

class Assumption(BaseModel):
    statement: str = Field(..., description="Analytical inference or deduced need")
    confidence_level: str = Field(default="MEDIUM", description="HIGH | MEDIUM | LOW")

class ICPFactors(BaseModel):
    industry_fit: int = Field(default=0, ge=0, le=30, description="Max 30 points")
    financial_capacity: int = Field(default=0, ge=0, le=25, description="Max 25 points")
    geographic_match: int = Field(default=0, ge=0, le=20, description="Max 20 points")
    urgency_signal: int = Field(default=0, ge=0, le=25, description="Max 25 points")

class LeadResearchResponse(BaseModel):
    status: str = Field(default="SUCCESS")
    business_summary: str = Field(..., description="Concise summary of the lead's business & scale")
    visible_pain_points: List[str] = Field(default_factory=list, description="Identified operational challenges")
    verified_facts: List[VerifiedFact] = Field(default_factory=list, description="Strict factual evidence")
    assumptions: List[Assumption] = Field(default_factory=list, description="Logical assumptions")
    icp_score: int = Field(..., ge=0, le=100, description="Calculated ICP score from 0 to 100")
    icp_factors: ICPFactors = Field(..., description="Breakdown of the ICP factors")
    recommended_variant_sku: Optional[str] = Field(default=None, description="Recommended SKU based on needs")
    token_usage: Optional[TokenUsage] = None
