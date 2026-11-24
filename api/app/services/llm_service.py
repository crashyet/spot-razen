import json
import logging
import re
from typing import List, Dict, Any, Optional
import httpx
from fastapi import HTTPException, status
from app.core.config import settings
from app.schemas.common import TokenUsage
from app.services.budget_service import budget_service

logger = logging.getLogger("razen.ai.llm")

USD_TO_IDR = 16000.0

class LLMService:
    def __init__(self):
        self.litellm = None
        try:
            import litellm
            self.litellm = litellm
            if settings.OPENAI_API_KEY and not self.is_placeholder_key(settings.OPENAI_API_KEY):
                litellm.openai_key = settings.OPENAI_API_KEY
            if settings.GEMINI_API_KEY and not self.is_placeholder_key(settings.GEMINI_API_KEY):
                litellm.gemini_key = settings.GEMINI_API_KEY
            if settings.ANTHROPIC_API_KEY and not self.is_placeholder_key(settings.ANTHROPIC_API_KEY):
                litellm.anthropic_key = settings.ANTHROPIC_API_KEY
            if settings.DEEPSEEK_API_KEY and not self.is_placeholder_key(settings.DEEPSEEK_API_KEY):
                litellm.deepseek_key = settings.DEEPSEEK_API_KEY
            litellm.drop_params = True
            litellm.num_retries = 0
        except ImportError:
            logger.info("LiteLLM not installed. LLMService using native async HTTP client.")

    def is_placeholder_key(self, key: Optional[str]) -> bool:
        if not key:
            return True
        placeholders = ["random", "placeholder", "sk-xxx", "test", "your_api_key"]
        return any(p in key.lower() for p in placeholders)

    def _clean_model_name(self, model: str) -> str:
        """Strips prefixes and sanitizes Gemini/OpenAI/DeepSeek/Anthropic model names"""
        clean = model.strip()
        lower = clean.lower()
        if lower.startswith("gemini/"):
            clean = clean[7:]
        elif lower.startswith("openai/"):
            clean = clean[7:]
        elif lower.startswith("deepseek/"):
            clean = clean[9:]
        elif lower.startswith("anthropic/"):
            clean = clean[10:]
        return clean

    def _has_api_key_for_model(self, model: str) -> bool:
        """Cek apakah API key untuk provider model yang diminta tersedia"""
        lower = model.lower()
        if "gemini" in lower:
            return bool(settings.GEMINI_API_KEY and not self.is_placeholder_key(settings.GEMINI_API_KEY))
        if "gpt" in lower or "o1" in lower or "o3" in lower:
            return bool(settings.OPENAI_API_KEY and not self.is_placeholder_key(settings.OPENAI_API_KEY))
        if "claude" in lower or "anthropic" in lower:
            return bool(settings.ANTHROPIC_API_KEY and not self.is_placeholder_key(settings.ANTHROPIC_API_KEY))
        if "deepseek" in lower:
            return bool(settings.DEEPSEEK_API_KEY and not self.is_placeholder_key(settings.DEEPSEEK_API_KEY))
        return True

    async def generate_completion(
        self,
        messages: List[Dict[str, str]],
        model: Optional[str] = None,
        temperature: float = 0.2,
        max_tokens: int = 1500,
        response_format: Optional[Dict[str, str]] = None,
        service_name: str = "general",
        brand_id: Optional[str] = None
    ) -> Dict[str, Any]:
        """
        Unified completion call with automatic multi-model fallback cascade.
        """
        # 0. Daily LLM Budget Protection Check (RS-07)
        if budget_service.is_budget_exceeded():
            logger.warning(
                f"Panggilan LLM ditolak: Kuota anggaran harian (${budget_service.get_daily_budget_usd():.2f} USD) telah tercapai."
            )
            raise HTTPException(
                status_code=status.HTTP_429_TOO_MANY_REQUESTS,
                detail=f"Panggilan LLM ditolak: Kuota anggaran harian (${budget_service.get_daily_budget_usd():.2f} USD) telah tercapai."
            )

        # Build candidate models list: primary model + fallbacks
        primary_model = model or settings.DEFAULT_FAST_MODEL
        candidates = [primary_model]

        # Add fallback models if defined (supports comma-separated string)
        if settings.FALLBACK_MODEL:
            for fb in settings.FALLBACK_MODEL.split(","):
                fb = fb.strip()
                if fb and fb not in candidates:
                    candidates.append(fb)

        errors = []

        for attempt_idx, candidate_model in enumerate(candidates):
            if not self._has_api_key_for_model(candidate_model):
                logger.info(f"Melewati model '{candidate_model}' karena API key provider tidak diatur di .env")
                continue

            clean_model = self._clean_model_name(candidate_model)
            model_lower = candidate_model.lower()
            logger.info(f"Mencoba memanggil model AI (attempt {attempt_idx + 1}/{len(candidates)}): {candidate_model}")

            # 1. Native Gemini API Call
            if ("gemini" in model_lower) and settings.GEMINI_API_KEY and not self.is_placeholder_key(settings.GEMINI_API_KEY):
                try:
                    res = await self._call_gemini_api(clean_model, messages, temperature, max_tokens)
                    if res and res.get("content"):
                        if "token_usage" in res and res["token_usage"]:
                            budget_service.record_usage(service_name=service_name, token_usage=res["token_usage"], brand_id=brand_id, model_name=clean_model)
                        if attempt_idx > 0:
                            logger.info(f"Fallback berhasil menggunakan model: {candidate_model}")
                        return res
                    else:
                        errors.append(f"{candidate_model}: Gemini API tidak mengembalikan konten respons.")
                except Exception as e:
                    logger.warning(f"Model {candidate_model} gagal via Gemini API: {e}")
                    errors.append(f"{candidate_model} (Gemini API): {str(e)}")
                continue

            # 2. Native OpenAI API Call
            elif ("gpt" in model_lower or "o1" in model_lower or "o3" in model_lower) and settings.OPENAI_API_KEY and not self.is_placeholder_key(settings.OPENAI_API_KEY):
                try:
                    res = await self._call_openai_api(clean_model, messages, temperature, max_tokens)
                    if res and res.get("content"):
                        if "token_usage" in res and res["token_usage"]:
                            budget_service.record_usage(service_name=service_name, token_usage=res["token_usage"], brand_id=brand_id, model_name=clean_model)
                        if attempt_idx > 0:
                            logger.info(f"Fallback berhasil menggunakan model: {candidate_model}")
                        return res
                    else:
                        errors.append(f"{candidate_model}: OpenAI API tidak mengembalikan konten respons.")
                except Exception as e:
                    logger.warning(f"Model {candidate_model} gagal via OpenAI API: {e}")
                    errors.append(f"{candidate_model} (OpenAI API): {str(e)}")
                continue

            # 3. LiteLLM (Universal Fallback for Claude, DeepSeek, or other Gemini/GPT endpoints)
            if self.litellm:
                try:
                    kwargs = {
                        "model": candidate_model,
                        "messages": messages,
                        "temperature": temperature,
                        "max_tokens": max_tokens
                    }
                    if response_format:
                        kwargs["response_format"] = response_format

                    res = await self.litellm.acompletion(**kwargs)
                    content = res.choices[0].message.content
                    usage = res.usage
                    total_tokens = usage.total_tokens if usage else 150
                    cost_idr = round((total_tokens / 1_000_000.0) * 0.20 * USD_TO_IDR, 2)
                    t_usage = TokenUsage(
                        prompt_tokens=usage.prompt_tokens if usage else 100,
                        completion_tokens=usage.completion_tokens if usage else 50,
                        total_tokens=total_tokens,
                        estimated_cost_idr=cost_idr
                    )
                    budget_service.record_usage(service_name=service_name, token_usage=t_usage, brand_id=brand_id, model_name=clean_model)

                    if attempt_idx > 0:
                        logger.info(f"Fallback berhasil via LiteLLM menggunakan model: {candidate_model}")

                    return {
                        "content": content,
                        "token_usage": t_usage
                    }
                except Exception as e:
                    logger.warning(f"Model {candidate_model} gagal via LiteLLM: {e}")
                    errors.append(f"{candidate_model} (LiteLLM): {str(e)}")

        # Jika semua kandidat model AI gagal
        err_msg = " | ".join(errors) if errors else "Semua kandidat model AI gagal merespon."
        raise HTTPException(
            status_code=status.HTTP_502_BAD_GATEWAY,
            detail=f"Gagal memanggil model AI (sudah mencoba {len(candidates)} model): {err_msg}"
        )

    async def call_llm(
        self,
        system_prompt: str,
        user_prompt: str,
        model: Optional[str] = None,
        temperature: float = 0.2,
        max_tokens: int = 1500,
        service_name: str = "general",
        brand_id: Optional[str] = None,
    ) -> tuple:
        """Wrapper praktis untuk pemanggilan LLM dengan system dan user prompt."""
        messages = [
            {"role": "system", "content": system_prompt},
            {"role": "user", "content": user_prompt},
        ]
        res = await self.generate_completion(
            messages=messages,
            model=model,
            temperature=temperature,
            max_tokens=max_tokens,
            service_name=service_name,
            brand_id=brand_id,
        )
        content = res.get("content", "")
        usage = res.get(
            "token_usage",
            TokenUsage(
                prompt_tokens=0,
                completion_tokens=0,
                total_tokens=0,
                estimated_cost_idr=0.0,
            ),
        )
        return content, usage

    async def _call_gemini_api(
        self,
        model: str,
        messages: List[Dict[str, str]],
        temperature: float,
        max_tokens: int
    ) -> Optional[Dict[str, Any]]:
        # Map model name
        gemini_model = model if "gemini" in model else "gemini-3.5-flash"
        url = f"https://generativelanguage.googleapis.com/v1beta/models/{gemini_model}:generateContent?key={settings.GEMINI_API_KEY}"

        system_instruction = None
        contents = []

        for m in messages:
            role = m.get("role")
            content = m.get("content", "")
            if role == "system":
                system_instruction = {"parts": [{"text": content}]}
            elif role == "assistant":
                contents.append({"role": "model", "parts": [{"text": content}]})
            else:
                contents.append({"role": "user", "parts": [{"text": content}]})

        # Ensure at least one user content
        if not contents:
            contents.append({"role": "user", "parts": [{"text": "Halo"}]})

        payload = {
            "contents": contents,
            "generationConfig": {
                "temperature": temperature,
                "maxOutputTokens": max_tokens
            }
        }
        if system_instruction:
            payload["system_instruction"] = system_instruction

        async with httpx.AsyncClient(timeout=45.0) as client:
            resp = await client.post(url, json=payload)
            if resp.status_code == 200:
                data = resp.json()
                candidates = data.get("candidates", [])
                if candidates and "content" in candidates[0]:
                    parts = candidates[0]["content"].get("parts", [])
                    text = "".join(p.get("text", "") for p in parts)
                    
                    usage = data.get("usageMetadata", {})
                    prompt_tokens = usage.get("promptTokenCount", 0)
                    cand_tokens = usage.get("candidatesTokenCount", 0)
                    total_tokens = usage.get("totalTokenCount", prompt_tokens + cand_tokens)
                    cost_idr = round((total_tokens / 1_000_000.0) * 0.15 * USD_TO_IDR, 2)

                    return {
                        "content": text.strip(),
                        "token_usage": TokenUsage(
                            prompt_tokens=prompt_tokens,
                            completion_tokens=cand_tokens,
                            total_tokens=total_tokens,
                            estimated_cost_idr=cost_idr
                        )
                    }
            else:
                logger.error(f"Gemini API returned error {resp.status_code}: {resp.text}")
                return None

    async def _call_openai_api(
        self,
        model: str,
        messages: List[Dict[str, str]],
        temperature: float,
        max_tokens: int
    ) -> Optional[Dict[str, Any]]:
        url = "https://api.openai.com/v1/chat/completions"
        headers = {
            "Authorization": f"Bearer {settings.OPENAI_API_KEY}",
            "Content-Type": "application/json"
        }
        payload = {
            "model": model if not "gemini" in model else "gpt-4o-mini",
            "messages": messages,
            "temperature": temperature,
            "max_tokens": max_tokens
        }
        async with httpx.AsyncClient(timeout=45.0) as client:
            resp = await client.post(url, json=payload, headers=headers)
            if resp.status_code == 200:
                data = resp.json()
                content = data["choices"][0]["message"]["content"]
                usage = data.get("usage", {})
                total_tokens = usage.get("total_tokens", 100)
                cost_idr = round((total_tokens / 1_000_000.0) * 0.20 * USD_TO_IDR, 2)
                return {
                    "content": content.strip(),
                    "token_usage": TokenUsage(
                        prompt_tokens=usage.get("prompt_tokens", 0),
                        completion_tokens=usage.get("completion_tokens", 0),
                        total_tokens=total_tokens,
                        estimated_cost_idr=cost_idr
                    )
                }
        return None

llm_service = LLMService()
