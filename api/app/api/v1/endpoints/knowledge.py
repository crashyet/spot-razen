from fastapi import APIRouter, Depends
from app.core.security import verify_bearer_token
from app.schemas.knowledge import (
    EmbedDocumentRequest, EmbedDocumentResponse,
    DeleteKnowledgeRequest, DeleteKnowledgeResponse
)
from app.services.rag_engine import rag_engine
from app.services.vector_service import vector_service

router = APIRouter()

@router.post(
    "/embed",
    response_model=EmbedDocumentResponse,
    summary="Memproses teks/dokumen produk menjadi vektor di Vector DB",
    dependencies=[Depends(verify_bearer_token)]
)
async def embed_document(request: EmbedDocumentRequest):
    # 1. Chunking text
    raw_chunks = rag_engine.chunk_text(request.content_text)
    
    # 2. Build structured chunk payload
    chunk_records = []
    for idx, ctext in enumerate(raw_chunks, 1):
        chunk_records.append({
            "chunk_id": f"{request.doc_id}_chk_{idx}",
            "text": ctext,
            "valid_until": request.valid_until
        })

    # 3. Store into Vector DB
    indexed_count = await vector_service.upsert_chunks(
        brand_id=request.brand_id,
        product_id=request.product_id,
        doc_id=request.doc_id,
        doc_title=request.doc_title,
        chunks=chunk_records
    )

    return EmbedDocumentResponse(
        status="SUCCESS",
        message=f"Berhasil mengindeks {indexed_count} potongan dokumen ke Vector DB.",
        brand_id=request.brand_id,
        product_id=request.product_id,
        doc_id=request.doc_id,
        chunks_indexed=indexed_count
    )

@router.post(
    "/delete",
    response_model=DeleteKnowledgeResponse,
    summary="Menghapus embedding dokumen produk tertentu",
    dependencies=[Depends(verify_bearer_token)]
)
async def delete_knowledge(request: DeleteKnowledgeRequest):
    deleted_count = vector_service.delete_chunks(
        brand_id=request.brand_id,
        product_id=request.product_id,
        doc_id=request.doc_id
    )

    return DeleteKnowledgeResponse(
        status="SUCCESS",
        message=f"Berhasil menghapus {deleted_count} data vektor terkait.",
        deleted_count=deleted_count
    )
