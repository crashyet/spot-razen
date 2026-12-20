import re
import logging
from typing import List, Dict, Any
from app.services.llm_service import llm_service
from app.schemas.compliance import (
    ComplianceAuditRequest, ComplianceAuditResponse, ComplianceIssue
)

logger = logging.getLogger("razen.ai.compliance")

PROHIBITED_RULES = [
    {
        "pattern": r"(?i)(pasti\s*(kaya|sukses|cuan|untung|profit|balik\s*modal)|(dijamin|garansi|jaminan)\s*(\d{1,3}%\s*)?(pasti\s*)?(untung|profit|cuan|kaya|sukses|balik\s*modal|hasil\s*pasti|omzet\s*naik)|100%\s*(pasti\s*)?(untung|profit|cuan|balik\s*modal))",
        "category": "META_ADS_POLICY",
        "severity": "HIGH",
        "reason": "Klaim hasil finansial absolut dilarang dalam kebijakan periklanan Meta & Google.",
        "fix": "Gunakan kata estimasi atau studi kasus riil dengan disclaimer hasil dapat bervariasi."
    },
    {
        "pattern": r"(?i)(tanpa\s*risiko|bebas\s*risiko\s*total)",
        "category": "META_ADS_POLICY",
        "severity": "HIGH",
        "reason": "Klaim tanpa risiko dianggap menyesatkan konsumen jika tidak disertai syarat & ketentuan jelas.",
        "fix": "Sertakan disclaimer: 'Syarat & ketentuan berlaku'."
    },
    {
        "pattern": r"(?i)(nik|ktp|no\s*rekening|password)\s*[:=]\s*\w+",
        "category": "UU_PDP",
        "severity": "HIGH",
        "reason": "Paparan data pribadi sensitif melanggar UU Pelindungan Data Pribadi (UU PDP No. 27/2022).",
        "fix": "Sensor atau hilangkan data identitas spesifik."
    },
    {
        "pattern": r"(?i)(izin\s*kemenag\s*(tidak\s*ada|belum\s*keluar|tanpa\s*izin))",
        "category": "PERIZINAN_USAHA",
        "severity": "HIGH",
        "reason": "Penyelenggaraan umroh tanpa izin resmi Kemenag melanggar regulasi PPIU.",
        "fix": "Cantumkan nomor SK izin resmi PPIU Kemenag RI."
    },
    {
        "pattern": r"(?i)(hanya\s*hari\s*ini\s*aja|jangan\s*sampai\s*menyesal\s*seumur\s*hidup)",
        "category": "KLAIM_BERLEBIHAN",
        "severity": "LOW",
        "reason": "FOMO agresif berlebihan dapat menurunkan reputasi brand dan berpotensi dinilai spam.",
        "fix": "Gunakan frasa penawaran terbatas yang lebih elegan dan terukur."
    },
    {
        "pattern": r"(?i)(paling\s*(ampuh|hebat|canggih|sempurna)\s*se(dunia|alam|jagad)|nomor\s*1\s*di\s*dunia\s*tanpa\s*tandingan)",
        "category": "KLAIM_BERLEBIHAN",
        "severity": "MEDIUM",
        "reason": "Superlatif mutlak tanpa bukti audit independen melanggar etika periklanan.",
        "fix": "Sertakan nomor riset independen atau gunakan klaim keunggulan yang objektif."
    },
    {
        "pattern": r"(?i)(100%\s*(pasti\s*manjur|manjur\s*total|sembuh\s*seketika)|pasti\s*sembuh\s*(total|100%))",
        "category": "KLAIM_KESEHATAN",
        "severity": "HIGH",
        "reason": "Klaim penyembuhan mutlak instan dilarang dalam regulasi kesehatan & kebijakan iklan.",
        "fix": "Gunakan frasa 'membantu meredakan gejala' dan anjurkan konsultasi dokter."
    },
    {
        "pattern": r"(?i)(garansi\s*(uang\s*kembali\s*tanpa\s*syarat|pasti\s*balik\s*modal|pasti\s*cuan|\d{1,3}%\s*(untung|profit|cuan|balik\s*modal)))",
        "category": "META_ADS_POLICY",
        "severity": "HIGH",
        "reason": "Janji jaminan balik modal atau hasil pasti melanggar kebijakan bisnis Meta/Google Ads.",
        "fix": "Sertakan syarat & ketentuan yang berlaku serta pernyataan risiko."
    }
]

class ComplianceEngine:
    async def audit_content(self, req: ComplianceAuditRequest) -> ComplianceAuditResponse:
        issues: List[ComplianceIssue] = []
        text = req.content_text

        # 1. Rule-based pattern matching (Fast & Strict)
        for rule in PROHIBITED_RULES:
            match = re.search(rule["pattern"], text)
            if match:
                issues.append(ComplianceIssue(
                    rule_category=rule["category"],
                    severity=rule["severity"],
                    violating_phrase=match.group(0),
                    reason=rule["reason"],
                    suggested_fix=rule["fix"]
                ))

        # 2. Category specific checks (e.g. Umroh requires permit number)
        if req.product_category and "umroh" in req.product_category.lower():
            if not re.search(r"(?i)(izin\s*kemenag|ppiu|no\.\s*\d+)", text):
                issues.append(ComplianceIssue(
                    rule_category="PERIZINAN_USAHA",
                    severity="MEDIUM",
                    violating_phrase="Teks promosi Umroh tidak mencantumkan nomor izin PPIU",
                    reason="Regulasi Kemenag mewajibkan pencantuman nomor SK PPIU resmi pada materi iklan Umroh.",
                    suggested_fix="Tambahkan footer: 'Izin Kemenag RI No. XXX/Tahun XXX'."
                ))

        # Risk scoring
        high_count = sum(1 for i in issues if i.severity == "HIGH")
        med_count = sum(1 for i in issues if i.severity == "MEDIUM")
        low_count = sum(1 for i in issues if i.severity == "LOW")

        risk_score = min(100, (high_count * 45) + (med_count * 20) + (low_count * 10))
        is_safe = risk_score < 40 and high_count == 0

        # Suggested revision
        revised_text = text
        for issue in issues:
            if issue.severity in ["HIGH", "MEDIUM"]:
                revised_text = revised_text.replace(issue.violating_phrase, f"[{issue.suggested_fix}]")

        return ComplianceAuditResponse(
            status="PASSED" if is_safe else "FLAGGED",
            is_safe_to_publish=is_safe,
            risk_score=risk_score,
            issues_found=issues,
            suggested_revised_text=revised_text if not is_safe else None,
            token_usage=None
        )

compliance_engine = ComplianceEngine()
