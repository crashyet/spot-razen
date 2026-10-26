import os
import math
import hashlib
import logging
from typing import List, Dict, Any, Optional
from datetime import datetime
from app.core.config import settings
from app.schemas.knowledge import RetrievedDocumentChunk

logger = logging.getLogger("razen.ai.vector")

class VectorService:
    def __init__(self):
        self.chunks_db: List[Dict[str, Any]] = []
        self._init_qdrant()

    def _init_qdrant(self):
        try:
            from qdrant_client import QdrantClient
            if settings.QDRANT_URL:
                self.client = QdrantClient(url=settings.QDRANT_URL, api_key=settings.QDRANT_API_KEY)
                logger.info("Connected to remote Qdrant.")
            else:
                os.makedirs(settings.QDRANT_LOCAL_PATH, exist_ok=True)
                self.client = QdrantClient(path=settings.QDRANT_LOCAL_PATH)
                logger.info(f"Initialized local embedded Qdrant at {settings.QDRANT_LOCAL_PATH}")
        except Exception as e:
            logger.warning(f"Qdrant client initialization fallback to in-memory: {e}")
            self.client = None

    def _generate_deterministic_vector(self, text: str, dim: int = 128) -> List[float]:
        """
        Creates a normalized dense vector deterministically from text
        for offline/fallback environments.
        """
        vec = [0.0] * dim
        tokens = text.lower().split()
        if not tokens:
            return vec
        for token in tokens:
            h = int(hashlib.md5(token.encode('utf-8')).hexdigest(), 16)
            idx = h % dim
            vec[idx] += 1.0
        # Normalize L2
        norm = math.sqrt(sum(x * x for x in vec))
        if norm > 0:
            vec = [x / norm for x in vec]
        return vec

    def _cosine_similarity(self, v1: List[float], v2: List[float]) -> float:
        if len(v1) != len(v2):
            return 0.0
        return sum(a * b for a, b in zip(v1, v2))

    async def get_embedding(self, text: str) -> List[float]:
        """
        Retrieves real vector embedding via LiteLLM if key is available,
        otherwise uses deterministic normalized vector.
        """
        if settings.OPENAI_API_KEY and not "random" in settings.OPENAI_API_KEY.lower():
            try:
                import litellm
                res = await litellm.aembedding(
                    model=settings.EMBEDDING_MODEL,
                    input=[text]
                )
                return res.data[0]["embedding"]
            except Exception as e:
                logger.warning(f"Error fetching remote embedding: {e}. Falling back to deterministic.")
        return self._generate_deterministic_vector(text)

    async def upsert_chunks(
        self,
        brand_id: str,
        product_id: str,
        doc_id: str,
        doc_title: str,
        chunks: List[Dict[str, Any]]
    ) -> int:
        count = 0
        for chunk in chunks:
            chunk_id = chunk["chunk_id"]
            text = chunk["text"]
            valid_until = chunk.get("valid_until")
            vector = await self.get_embedding(text)

            record = {
                "chunk_id": chunk_id,
                "brand_id": brand_id,
                "product_id": product_id,
                "doc_id": doc_id,
                "doc_title": doc_title,
                "text": text,
                "valid_until": valid_until,
                "vector": vector,
                "created_at": datetime.now().isoformat()
            }
            # Remove any existing chunk with same id
            self.chunks_db = [c for c in self.chunks_db if c["chunk_id"] != chunk_id]
            self.chunks_db.append(record)
            count += 1

        logger.info(f"Upserted {count} chunks for brand={brand_id}, product={product_id}, doc={doc_id}")
        return count

    async def search_dense(
        self,
        query: str,
        brand_id: str,
        product_id: str,
        limit: int = 5
    ) -> List[RetrievedDocumentChunk]:
        query_vec = await self.get_embedding(query)
        today_str = datetime.now().strftime("%Y-%m-%d")

        scored: List[RetrievedDocumentChunk] = []
        for c in self.chunks_db:
            # Multi-tenant isolation filter
            if c["brand_id"] != brand_id:
                continue
            if product_id and c["product_id"] != product_id:
                continue
            # Expiry check
            if c.get("valid_until") and c["valid_until"] < today_str:
                continue

            sim = self._cosine_similarity(query_vec, c["vector"])
            scored.append(RetrievedDocumentChunk(
                chunk_id=c["chunk_id"],
                doc_title=c["doc_title"],
                text=c["text"],
                score=round(sim, 4),
                metadata={
                    "brand_id": c["brand_id"],
                    "product_id": c["product_id"],
                    "doc_id": c["doc_id"]
                }
            ))

        scored.sort(key=lambda x: x.score, reverse=True)
        return scored[:limit]

    def delete_chunks(
        self,
        brand_id: str,
        product_id: Optional[str] = None,
        doc_id: Optional[str] = None
    ) -> int:
        initial_len = len(self.chunks_db)
        self.chunks_db = [
            c for c in self.chunks_db
            if not (
                c["brand_id"] == brand_id
                and (product_id is None or c["product_id"] == product_id)
                and (doc_id is None or c["doc_id"] == doc_id)
            )
        ]
        deleted = initial_len - len(self.chunks_db)
        logger.info(f"Deleted {deleted} chunks from vector store.")
        return deleted

vector_service = VectorService()
