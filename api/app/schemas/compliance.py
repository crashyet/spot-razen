from pydantic import BaseModel, Field
from typing import List, Optional
from app.schemas.common import TokenUsage

class ComplianceIssue(BaseModel):
    rule_category: str = Field(..., description="META_ADS_POLICY | UU_PDP | PERIZINAN_USAHA | KLAIM_BERLEBIHAN")
    severity: str = Field(..., description="HIGH | MEDIUM | LOW")
    violating_phrase: str = Field(..., description="Detected problematic phrase")
    reason: str = Field(..., description="Why this violates compliance or policy")
    suggested_fix: str = Field(..., description="Recommended modification")

class ComplianceAuditRequest(BaseModel):
    channel: str = Field(default="WHATSAPP_BROADCAST", description="WHATSAPP_BROADCAST | LANDING_PAGE | META_ADS | PROPOSAL")
    content_text: str = Field(..., description="Copywriting or promotional text to audit")
    product_category: Optional[str] = Field(default=None, description="Category of product (e.g. UMROH, KEUANGAN, KESEHATAN)")

class ComplianceAuditResponse(BaseModel):
    status: str = Field(default="PASSED", description="PASSED | FLAGGED")
    is_safe_to_publish: bool
    risk_score: int = Field(..., ge=0, le=100, description="Risk score 0 (Safest) to 100 (High Risk)")
    issues_found: List[ComplianceIssue] = Field(default_factory=list)
    suggested_revised_text: Optional[str] = None
    token_usage: Optional[TokenUsage] = None
