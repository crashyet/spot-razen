import json
import logging
import re
from typing import List, Dict, Any, Optional
import httpx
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
        except ImportError:
            logger.info("LiteLLM not installed. LLMService using native async HTTP client.")

    def is_placeholder_key(self, key: Optional[str]) -> bool:
        if not key:
            return True
        placeholders = ["random", "placeholder", "sk-xxx", "test", "your_api_key"]
        return any(p in key.lower() for p in placeholders)

    def _clean_model_name(self, model: str) -> str:
        """Strips prefixes and sanitizes Gemini/OpenAI model names"""
        clean = model.strip().lower()
        if clean.startswith("gemini/"):
            clean = clean.replace("gemini/", "")
        elif clean.startswith("openai/"):
            clean = clean.replace("openai/", "")
        
        # Map deprecated models to 3.5-flash
        if "1.5" in clean or "2.0" in clean or "2.5" in clean:
            clean = "gemini-3.5-flash"
        return clean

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
        Unified completion call supporting direct Google Gemini API,
        OpenAI API, LiteLLM, or fallback simulation with Daily Budget Guard (RS-07).
        """
        selected_model = model or settings.DEFAULT_FAST_MODEL
        clean_model = self._clean_model_name(selected_model)

        # 0. Daily LLM Budget Protection Check (RS-07)
        if budget_service.is_budget_exceeded():
            logger.warning(
                f"Panggilan LLM ditolak: Kuota anggaran harian (${budget_service.get_daily_budget_usd():.2f} USD) telah tercapai. "
                "Beralih otomatis ke Fallback Heuristik."
            )
            sim_res = self._generate_simulated_response(messages, selected_model)
            budget_service.record_usage(service_name=service_name, token_usage=sim_res["token_usage"], brand_id=brand_id, model_name=clean_model)
            return sim_res

        # 1. Native Gemini API Call
        if settings.GEMINI_API_KEY and not self.is_placeholder_key(settings.GEMINI_API_KEY):
            try:
                res = await self._call_gemini_api(clean_model, messages, temperature, max_tokens)
                if res and res.get("content"):
                    if "token_usage" in res and res["token_usage"]:
                        budget_service.record_usage(service_name=service_name, token_usage=res["token_usage"], brand_id=brand_id, model_name=clean_model)
                    return res
            except Exception as e:
                logger.error(f"Error calling Gemini API: {e}", exc_info=True)

        # 2. Native OpenAI API Call
        if settings.OPENAI_API_KEY and not self.is_placeholder_key(settings.OPENAI_API_KEY):
            try:
                res = await self._call_openai_api(clean_model, messages, temperature, max_tokens)
                if res and res.get("content"):
                    if "token_usage" in res and res["token_usage"]:
                        budget_service.record_usage(service_name=service_name, token_usage=res["token_usage"], brand_id=brand_id, model_name=clean_model)
                    return res
            except Exception as e:
                logger.error(f"Error calling OpenAI API: {e}", exc_info=True)

        # 3. LiteLLM fallback
        if self.litellm:
            try:
                kwargs = {
                    "model": selected_model,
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

                return {
                    "content": content,
                    "token_usage": t_usage
                }
            except Exception as e:
                logger.warning(f"LiteLLM call failed: {e}")

        # 4. Simulation fallback if no real keys
        sim_res = self._generate_simulated_response(messages, selected_model)
        budget_service.record_usage(service_name=service_name, token_usage=sim_res["token_usage"], brand_id=brand_id, model_name=clean_model)
        return sim_res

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

    def _generate_simulated_response(self, messages: List[Dict[str, str]], model: str) -> Dict[str, Any]:
        return {
            "content": "Simulated response: Informasi telah diproses sesuai katalog resmi Razen.",
            "token_usage": TokenUsage(
                prompt_tokens=150,
                completion_tokens=50,
                total_tokens=200,
                estimated_cost_idr=0.48
            )
        }

llm_service = LLMService()
