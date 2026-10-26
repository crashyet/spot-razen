from pydantic import BaseModel, Field
from typing import Optional, List, Dict

class EmbedDocumentRequest(BaseModel):
    brand_id: str = Field(..., description="Brand tenant ID")
    product_id: str = Field(..., description="Product ID")
    doc_id: str = Field(..., description="Unique document ID (e.g. doc_123)")
    doc_title: str = Field(..., description="Title of the document (e.g. Brosur Umroh 2026.pdf)")
    doc_type: str = Field(default="BROCHURE", description="BROCHURE | FAQ | TERMS | PRICE_LIST")
    content_text: str = Field(..., description="Full text to chunk and embed")
    valid_until: Optional[str] = Field(default=None, description="Expiry date in ISO format YYYY-MM-DD")

class EmbedDocumentResponse(BaseModel):
    status: str = Field(default="SUCCESS")
    message: str = Field(...)
    brand_id: str
    product_id: str
    doc_id: str
    chunks_indexed: int

class DeleteKnowledgeRequest(BaseModel):
    brand_id: str = Field(..., description="Brand tenant ID")
    product_id: Optional[str] = Field(default=None, description="Optional filter by product ID")
    doc_id: Optional[str] = Field(default=None, description="Optional filter by specific doc ID")

class DeleteKnowledgeResponse(BaseModel):
    status: str = Field(default="SUCCESS")
    message: str = Field(...)
    deleted_count: int

class RetrievedDocumentChunk(BaseModel):
    chunk_id: str
    doc_title: str
    text: str
    score: float
    metadata: Dict[str, str] = Field(default_factory=dict)
