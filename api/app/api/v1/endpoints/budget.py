from fastapi import APIRouter, Depends
from app.core.security import verify_bearer_token
from app.schemas.budget import BudgetStatusResponse, SetBudgetRequest, SetBudgetResponse
from app.services.budget_service import budget_service

router = APIRouter()

@router.get(
    "/status",
    response_model=BudgetStatusResponse,
    summary="Mendapatkan status dan pemakaian anggaran LLM harian (RS-07, DB-06)",
    dependencies=[Depends(verify_bearer_token)]
)
async def get_budget_status():
    return budget_service.get_budget_status()

@router.post(
    "/set",
    response_model=SetBudgetResponse,
    summary="Memperbarui batas anggaran LLM harian (USD)",
    dependencies=[Depends(verify_bearer_token)]
)
async def set_daily_budget(request: SetBudgetRequest):
    budget_service.set_daily_budget_usd(request.daily_budget_usd)
    return SetBudgetResponse(
        status="SUCCESS",
        message=f"Batas anggaran LLM harian berhasil diubah menjadi ${request.daily_budget_usd:.2f} USD.",
        new_daily_budget_usd=request.daily_budget_usd
    )

