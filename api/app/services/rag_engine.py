import re
import logging
from typing import List, Dict, Any, Optional
from datetime import datetime
from rank_bm25 import BM25Okapi
from app.services.vector_service import vector_service
from app.schemas.knowledge import RetrievedDocumentChunk

logger = logging.getLogger("razen.ai.rag")

class RAGEngine:
    def __init__(self):
        pass

    def chunk_text(self, text: str, chunk_size: int = 1500, overlap: int = 200) -> List[str]:
        """
        Splits text into chunks preserving sentence boundaries where possible.
        """
        cleaned = re.sub(r'\s+', ' ', text).strip()
        if len(cleaned) <= chunk_size:
            return [cleaned] if cleaned else []

        chunks = []
        start = 0
        while start < len(cleaned):
            end = start + chunk_size
            if end >= len(cleaned):
                chunks.append(cleaned[start:])
                break
            
            # Find closest sentence end or whitespace before end
            cutoff = cleaned.rfind('. ', start, end)
            if cutoff == -1 or cutoff <= start + (chunk_size // 2):
                cutoff = cleaned.rfind(' ', start, end)
            if cutoff == -1:
                cutoff = end
            else:
                cutoff += 1  # include space or period
            
            chunk_slice = cleaned[start:cutoff].strip()
            if chunk_slice:
                chunks.append(chunk_slice)
            
            start = max(cutoff - overlap, start + 1)

        return chunks

    async def hybrid_retrieve(
        self,
        query: str,
        brand_id: str,
        product_id: str,
        top_k: int = 4
    ) -> List[RetrievedDocumentChunk]:
        """
        Executes Hybrid Retrieval using Dense Cosine Vector + Sparse BM25
        combined via Reciprocal Rank Fusion (RRF).
        """
        # 1. Dense retrieval
        dense_results = await vector_service.search_dense(
            query=query,
            brand_id=brand_id,
            product_id=product_id,
            limit=top_k * 2
        )

        # 2. Sparse BM25 retrieval
        # Gather matching documents from memory
        candidate_records = [
            c for c in vector_service.chunks_db
            if c["brand_id"] == brand_id and (not product_id or c["product_id"] == product_id)
        ]

        sparse_ranks: Dict[str, int] = {}
        if candidate_records:
            tokenized_corpus = [c["text"].lower().split() for c in candidate_records]
            bm25 = BM25Okapi(tokenized_corpus)
            tokenized_query = query.lower().split()
            bm25_scores = bm25.get_scores(tokenized_query)

            scored_records = sorted(
                zip(candidate_records, bm25_scores),
                key=lambda x: x[1],
                reverse=True
            )
            for rank, (rec, score) in enumerate(scored_records[:top_k * 2], 1):
                if score > 0:
                    sparse_ranks[rec["chunk_id"]] = rank

        # 3. Reciprocal Rank Fusion (RRF)
        rrf_scores: Dict[str, float] = {}
        chunk_map: Dict[str, RetrievedDocumentChunk] = {}

        # Dense ranks
        for rank, res in enumerate(dense_results, 1):
            chunk_map[res.chunk_id] = res
            rrf_scores[res.chunk_id] = rrf_scores.get(res.chunk_id, 0.0) + (1.0 / (60.0 + rank))

        # Sparse ranks
        for chunk_id, rank in sparse_ranks.items():
            if chunk_id not in chunk_map:
                rec = next(c for c in candidate_records if c["chunk_id"] == chunk_id)
                chunk_map[chunk_id] = RetrievedDocumentChunk(
                    chunk_id=rec["chunk_id"],
                    doc_title=rec["doc_title"],
                    text=rec["text"],
                    score=0.0,
                    metadata={"brand_id": rec["brand_id"], "product_id": rec["product_id"]}
                )
            rrf_scores[chunk_id] = rrf_scores.get(chunk_id, 0.0) + (1.0 / (60.0 + rank))

        # Sort by final RRF score
        sorted_ids = sorted(rrf_scores.keys(), key=lambda cid: rrf_scores[cid], reverse=True)
        final_results = []
        for cid in sorted_ids[:top_k]:
            item = chunk_map[cid]
            item.score = round(rrf_scores[cid], 5)
            final_results.append(item)

        return final_results

rag_engine = RAGEngine()
