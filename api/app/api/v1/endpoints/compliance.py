from fastapi import APIRouter, Depends
from app.core.security import verify_bearer_token
from app.schemas.compliance import ComplianceAuditRequest, ComplianceAuditResponse
from app.services.compliance_engine import compliance_engine

router = APIRouter()

@router.post(
    "/audit",
    response_model=ComplianceAuditResponse,
    summary="Memeriksa teks materi promosi terhadap aturan iklan & regulasi",
    dependencies=[Depends(verify_bearer_token)]
)
async def audit_compliance(request: ComplianceAuditRequest):
    return await compliance_engine.audit_content(request)
