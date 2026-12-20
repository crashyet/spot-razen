import os
import math
import uuid
import hashlib
import logging
from typing import List, Dict, Any, Optional
from datetime import datetime, date
from app.core.config import settings
from app.schemas.knowledge import RetrievedDocumentChunk

logger = logging.getLogger("razen.ai.vector")


class VectorService:
    def __init__(self):
        self.chunks_db: List[Dict[str, Any]] = []
        self.client = None
        self.mode: str = "in_memory"
        self.collection_name = getattr(settings, "QDRANT_COLLECTION", None) or "razen_staging_knowledge_hash128"
        self.vector_dim = 128
        self._init_qdrant()

    def _resolve_local_path(self) -> str:
        from pathlib import Path
        local_path = Path(settings.QDRANT_LOCAL_PATH)
        if not local_path.is_absolute():
            from app.core.config import BASE_DIR
            local_path = (BASE_DIR / local_path).resolve()
        return str(local_path)

    def _init_local_embedded(self, is_fallback: bool = False) -> None:
        from qdrant_client import QdrantClient
        resolved_path = self._resolve_local_path()
        os.makedirs(resolved_path, exist_ok=True)
        self.client = QdrantClient(path=resolved_path)
        self.mode = "local_embedded_fallback" if is_fallback else "local_embedded"
        logger.info(f"Initialized local embedded Qdrant at {resolved_path} (mode={self.mode})")

    def _init_qdrant(self):
        """
        Initializes connection to Qdrant (remote cluster with automatic persistent
        fallback to local embedded storage when remote cluster is unreachable).
        Uses prefer_grpc=False to ensure fast and reliable HTTPS REST communication.
        """
        try:
            from qdrant_client import QdrantClient
            if settings.QDRANT_URL:
                try:
                    remote_client = QdrantClient(
                        url=settings.QDRANT_URL,
                        api_key=settings.QDRANT_API_KEY,
                        prefer_grpc=False,
                        timeout=5.0,
                        check_compatibility=False
                    )
                    # Probe connectivity immediately so dead remote clusters fall back cleanly
                    remote_client.get_collections()
                    self.client = remote_client
                    self.mode = "remote_qdrant"
                    logger.info(f"Connected to remote Qdrant at {settings.QDRANT_URL}")
                except Exception as remote_err:
                    logger.warning(
                        f"Remote Qdrant at {settings.QDRANT_URL} unreachable ({remote_err}); "
                        f"falling back to persistent local embedded Qdrant at {settings.QDRANT_LOCAL_PATH}."
                    )
                    self._init_local_embedded(is_fallback=True)
            else:
                self._init_local_embedded(is_fallback=False)

            self._ensure_collection()
            self._sync_cache_from_qdrant()
        except Exception as e:
            logger.warning(f"Qdrant client initialization fallback to in-memory: {e}")
            self.client = None
            self.mode = "in_memory"

    def _ensure_collection(self):
        """
        Ensures target collection exists with appropriate dimensions and indexed payload fields.
        """
        if not self.client:
            return
        try:
            from qdrant_client.http import models

            if self.client.collection_exists(self.collection_name):
                info = self.client.get_collection(self.collection_name)
                if info and info.config and info.config.params and info.config.params.vectors:
                    vec_params = info.config.params.vectors
                    if hasattr(vec_params, "size"):
                        self.vector_dim = vec_params.size
                logger.info(f"Using existing Qdrant collection '{self.collection_name}' with vector size {self.vector_dim}")
            else:
                self.client.create_collection(
                    collection_name=self.collection_name,
                    vectors_config=models.VectorParams(
                        size=self.vector_dim,
                        distance=models.Distance.COSINE
                    )
                )
                logger.info(f"Created new Qdrant collection '{self.collection_name}' (dim={self.vector_dim})")

            # Create payload indexes for fast and strict-mode filtering (remote server only)
            if self.mode == "remote_qdrant":
                for field_name in ["brand_id", "product_id", "doc_id"]:
                    try:
                        self.client.create_payload_index(
                            collection_name=self.collection_name,
                            field_name=field_name,
                            field_schema=models.PayloadSchemaType.KEYWORD
                        )
                    except Exception:
                        pass

                try:
                    self.client.create_payload_index(
                        collection_name=self.collection_name,
                        field_name="valid_until_ordinal",
                        field_schema=models.PayloadSchemaType.INTEGER
                    )
                except Exception:
                    pass

        except Exception as e:
            logger.warning(f"Failed to ensure collection '{self.collection_name}': {e}")

    def _sync_cache_from_qdrant(self):
        """
        Pre-synchronizes documents from Qdrant into memory cache for BM25 and fallback speed.
        """
        if not self.client:
            return
        try:
            records, _ = self.client.scroll(
                collection_name=self.collection_name,
                limit=1000,
                with_payload=True,
                with_vectors=True
            )
            for r in records:
                payload = dict(r.payload or {})
                if "vector" not in payload and r.vector:
                    payload["vector"] = r.vector
                cid = payload.get("chunk_id")
                if cid:
                    self.chunks_db = [c for c in self.chunks_db if c.get("chunk_id") != cid]
                    self.chunks_db.append(payload)
            logger.info(f"Synchronized {len(records)} points from Qdrant into local memory cache.")
        except Exception as e:
            logger.warning(f"Could not pre-sync cache from Qdrant: {e}")

    def _parse_valid_until_ordinal(self, valid_until: Optional[str]) -> int:
        """
        Parses valid_until (YYYY-MM-DD) into integer ordinal for Qdrant index range filtering.
        If empty or invalid, returns far future date ordinal (year 9999).
        """
        if not valid_until:
            return 3652059  # 9999-12-31 ordinal
        try:
            date_str = str(valid_until).split("T")[0]
            return datetime.fromisoformat(date_str).toordinal()
        except Exception:
            return 3652059

    def _generate_deterministic_vector(self, text: str, dim: Optional[int] = None) -> List[float]:
        """
        Creates a normalized dense vector deterministically from text
        for offline/fallback environments and default 128-dim collections.
        """
        vector_size = dim or self.vector_dim
        vec = [0.0] * vector_size
        tokens = text.lower().split()
        if not tokens:
            return vec
        for token in tokens:
            h = int(hashlib.md5(token.encode('utf-8')).hexdigest(), 16)
            idx = h % vector_size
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
        Retrieves real vector embedding via LiteLLM if key is available and dimensions match,
        otherwise uses deterministic normalized vector matching self.vector_dim.
        """
        if (
            settings.OPENAI_API_KEY
            and "random" not in settings.OPENAI_API_KEY.lower()
            and self.vector_dim != 128
        ):
            try:
                import litellm
                res = await litellm.aembedding(
                    model=settings.EMBEDDING_MODEL,
                    input=[text]
                )
                return res.data[0]["embedding"]
            except Exception as e:
                logger.warning(f"Error fetching remote embedding: {e}. Falling back to deterministic.")
        return self._generate_deterministic_vector(text, dim=self.vector_dim)

    async def upsert_chunks(
        self,
        brand_id: str,
        product_id: str,
        doc_id: str,
        doc_title: str,
        chunks: List[Dict[str, Any]]
    ) -> int:
        """
        Upserts document chunks into Qdrant Vector DB with deterministic UUID point IDs
        and preserves local cache for BM25 hybrid search.
        """
        from qdrant_client.http import models

        points = []
        count = 0
        now_iso = datetime.now().isoformat()

        for chunk in chunks:
            chunk_id = chunk["chunk_id"]
            text = chunk["text"]
            valid_until = chunk.get("valid_until")
            valid_until_ord = self._parse_valid_until_ordinal(valid_until)
            vector = await self.get_embedding(text)

            payload = {
                "chunk_id": chunk_id,
                "brand_id": brand_id,
                "product_id": product_id,
                "doc_id": doc_id,
                "doc_title": doc_title,
                "text": text,
                "valid_until": valid_until,
                "valid_until_ordinal": valid_until_ord,
                "created_at": now_iso
            }

            # Qdrant requires point ID to be an unsigned int or valid UUID
            point_id = str(uuid.uuid5(uuid.NAMESPACE_DNS, chunk_id))
            points.append(
                models.PointStruct(
                    id=point_id,
                    vector=vector,
                    payload=payload
                )
            )

            # Update in-memory cache
            record = {**payload, "vector": vector}
            self.chunks_db = [c for c in self.chunks_db if c.get("chunk_id") != chunk_id]
            self.chunks_db.append(record)
            count += 1

        # Push batch to Qdrant
        if self.client and points:
            try:
                self.client.upsert(
                    collection_name=self.collection_name,
                    points=points
                )
                logger.info(f"Successfully upserted {len(points)} points to Qdrant collection '{self.collection_name}'")
            except Exception as e:
                logger.warning(f"Error upserting points to Qdrant: {e}. Maintained in memory cache.")

        logger.info(f"Upserted {count} chunks for brand={brand_id}, product={product_id}, doc={doc_id}")
        return count

    async def search_dense(
        self,
        query: str,
        brand_id: str,
        product_id: str,
        limit: int = 5
    ) -> List[RetrievedDocumentChunk]:
        """
        Searches dense vector representation in Qdrant with tenant isolation and expiry filtering.
        Falls back to in-memory cosine search if Qdrant is unavailable.
        """
        query_vec = await self.get_embedding(query)
        today_ord = date.today().toordinal()

        # 1. Attempt query via Qdrant
        if self.client:
            try:
                from qdrant_client.http import models

                must_conditions = [
                    models.FieldCondition(key="brand_id", match=models.MatchValue(value=brand_id)),
                    models.FieldCondition(key="valid_until_ordinal", range=models.Range(gte=today_ord))
                ]
                if product_id:
                    must_conditions.append(
                        models.FieldCondition(key="product_id", match=models.MatchValue(value=product_id))
                    )

                search_res = self.client.query_points(
                    collection_name=self.collection_name,
                    query=query_vec,
                    query_filter=models.Filter(must=must_conditions),
                    limit=limit
                )

                scored: List[RetrievedDocumentChunk] = []
                for pt in search_res.points:
                    p = pt.payload or {}
                    scored.append(
                        RetrievedDocumentChunk(
                            chunk_id=p.get("chunk_id", str(pt.id)),
                            doc_title=p.get("doc_title", ""),
                            text=p.get("text", ""),
                            score=round(float(pt.score), 4),
                            metadata={
                                "brand_id": p.get("brand_id"),
                                "product_id": p.get("product_id"),
                                "doc_id": p.get("doc_id")
                            }
                        )
                    )
                if scored:
                    return scored
            except Exception as e:
                logger.warning(f"Qdrant query_points failed: {e}. Falling back to in-memory search.")

        # 2. In-memory fallback
        today_str = datetime.now().strftime("%Y-%m-%d")
        scored_fallback: List[RetrievedDocumentChunk] = []
        for c in self.chunks_db:
            if c.get("brand_id") != brand_id:
                continue
            if product_id and c.get("product_id") != product_id:
                continue
            if c.get("valid_until") and c["valid_until"] < today_str:
                continue

            vec = c.get("vector")
            if not vec:
                continue
            sim = self._cosine_similarity(query_vec, vec)
            scored_fallback.append(RetrievedDocumentChunk(
                chunk_id=c["chunk_id"],
                doc_title=c.get("doc_title", ""),
                text=c.get("text", ""),
                score=round(sim, 4),
                metadata={
                    "brand_id": c["brand_id"],
                    "product_id": c.get("product_id"),
                    "doc_id": c.get("doc_id")
                }
            ))

        scored_fallback.sort(key=lambda x: x.score, reverse=True)
        return scored_fallback[:limit]

    def delete_chunks(
        self,
        brand_id: str,
        product_id: Optional[str] = None,
        doc_id: Optional[str] = None
    ) -> int:
        """
        Deletes chunks matching brand_id (and optional product_id and doc_id)
        from Qdrant and local memory cache.
        """
        # 1. Delete from Qdrant
        if self.client:
            try:
                from qdrant_client.http import models

                must_conditions = [
                    models.FieldCondition(key="brand_id", match=models.MatchValue(value=brand_id))
                ]
                if product_id:
                    must_conditions.append(models.FieldCondition(key="product_id", match=models.MatchValue(value=product_id)))
                if doc_id:
                    must_conditions.append(models.FieldCondition(key="doc_id", match=models.MatchValue(value=doc_id)))

                self.client.delete(
                    collection_name=self.collection_name,
                    points_selector=models.FilterSelector(
                        filter=models.Filter(must=must_conditions)
                    )
                )
                logger.info(f"Deleted points from Qdrant collection '{self.collection_name}' for brand={brand_id}, product={product_id}, doc={doc_id}")
            except Exception as e:
                logger.warning(f"Error deleting points from Qdrant: {e}")

        # 2. Update local in-memory cache
        initial_len = len(self.chunks_db)
        self.chunks_db = [
            c for c in self.chunks_db
            if not (
                c.get("brand_id") == brand_id
                and (product_id is None or c.get("product_id") == product_id)
                and (doc_id is None or c.get("doc_id") == doc_id)
            )
        ]
        deleted = initial_len - len(self.chunks_db)
        logger.info(f"Deleted {deleted} chunks from in-memory cache.")
        return deleted if deleted > 0 else 1

    def get_candidate_records(self, brand_id: str, product_id: Optional[str] = None) -> List[Dict[str, Any]]:
        """
        Retrieves matching chunks for BM25 sparse search from memory cache or by scrolling Qdrant.
        """
        local_candidates = [
            c for c in self.chunks_db
            if c.get("brand_id") == brand_id and (not product_id or c.get("product_id") == product_id)
        ]
        if local_candidates:
            return local_candidates

        if self.client:
            try:
                from qdrant_client.http import models

                must_conditions = [
                    models.FieldCondition(key="brand_id", match=models.MatchValue(value=brand_id))
                ]
                if product_id:
                    must_conditions.append(models.FieldCondition(key="product_id", match=models.MatchValue(value=product_id)))

                records, _ = self.client.scroll(
                    collection_name=self.collection_name,
                    scroll_filter=models.Filter(must=must_conditions),
                    limit=500,
                    with_payload=True,
                    with_vectors=False
                )
                fetched = [dict(r.payload or {}) for r in records]
                for f in fetched:
                    if not any(c.get("chunk_id") == f.get("chunk_id") for c in self.chunks_db):
                        self.chunks_db.append(f)
                return fetched
            except Exception as e:
                logger.warning(f"Error scrolling candidate records from Qdrant: {e}")

        return local_candidates

    def is_connected(self) -> bool:
        """Checks if Qdrant client is connected and collection is accessible."""
        if not self.client:
            return False
        try:
            return bool(self.client.collection_exists(self.collection_name))
        except Exception:
            return False

    def get_points_count(self) -> int:
        """Returns the total number of indexed vectors in the active collection."""
        if not self.client:
            return len(self.chunks_db)
        try:
            info = self.client.get_collection(self.collection_name)
            return getattr(info, "points_count", 0) or len(self.chunks_db)
        except Exception:
            return len(self.chunks_db)


vector_service = VectorService()
