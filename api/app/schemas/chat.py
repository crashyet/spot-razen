from pydantic import BaseModel, Field
from typing import List, Optional, Dict, Any
from app.schemas.common import TokenUsage

class MessageItem(BaseModel):
    role: str = Field(..., description="'user', 'assistant', or 'system'")
    content: str = Field(..., description="Message text content")

class LeadProfile(BaseModel):
    name: Optional[str] = Field(default=None, description="Name of the customer/lead")
    city: Optional[str] = Field(default=None, description="City / Region")
    phone: Optional[str] = Field(default=None, description="Phone / WhatsApp number")
    known_slots: Dict[str, Any] = Field(default_factory=dict, description="Previously extracted slots")

class ChatQueryRequest(BaseModel):
    session_id: str = Field(..., description="Unique conversation session ID (e.g. wa_session_628xxx)")
    product_id: Optional[str] = Field(default="prod_general", description="Product ID being discussed")
    brand_id: Optional[str] = Field(default="brand_razen", description="Brand tenant ID")
    lead_profile: Optional[LeadProfile] = Field(default=None, description="Profile context of lead")
    conversation_history: List[MessageItem] = Field(default_factory=list, description="Prior conversation messages")
    latest_user_message: str = Field(..., description="Most recent message received from user")
    custom_context: Optional[str] = Field(default=None, description="Dynamic facts and product catalog injected from database")
    active_languages: List[str] = Field(default_factory=lambda: ["id"], description="Allowed/active response languages for this product/brand (CB-09)")

class SourceCitation(BaseModel):
    doc_title: str
    chunk_id: str

class ChatQueryResponse(BaseModel):
    reply_text: str = Field(..., description="Generated message response for customer")
    detected_intent: str = Field(..., description="INQUIRY_PRICE | QUALIFICATION_ANSWER | ASK_HUMAN | COMPLAINT_NEGATIVE | UNSUBSCRIBE_STOP | GENERAL_GREETING | SCHEDULE_CONSULTATION")
    trigger_handover: bool = Field(default=False, description="Whether to handover this conversation to human CS")
    handover_reason: Optional[str] = Field(default=None, description="Reason for human handover if triggered")
    extracted_slots: Dict[str, Any] = Field(default_factory=dict, description="Newly extracted slots from this turn")
    sources_cited: List[SourceCitation] = Field(default_factory=list, description="Document chunks used as factual basis")
    detected_language: Optional[str] = Field(default="id", description="Language detected from customer message (CB-09)")
    scheduled_consultation: Optional[Dict[str, Any]] = Field(default=None, description="Consultation/demo booking details if scheduled (CB-08)")
    token_usage: Optional[TokenUsage] = None
