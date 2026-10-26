from fastapi import HTTPException, Security, status
from fastapi.security import HTTPBearer, HTTPAuthorizationCredentials
from app.core.config import settings

security_scheme = HTTPBearer(auto_error=False)

async def verify_bearer_token(
    credentials: HTTPAuthorizationCredentials = Security(security_scheme)
) -> bool:
    """
    Validates Bearer token in the Authorization header.
    Matches against AI_SERVICE_SECRET_KEY.
    """
    if not credentials:
        raise HTTPException(
            status_code=status.HTTP_401_UNAUTHORIZED,
            detail={"status": "ERROR", "message": "Missing Authorization header with Bearer token."},
            headers={"WWW-Authenticate": "Bearer"},
        )
    
    if credentials.credentials != settings.AI_SERVICE_SECRET_KEY:
        raise HTTPException(
            status_code=status.HTTP_403_FORBIDDEN,
            detail={"status": "ERROR", "message": "Invalid or expired AI service token."},
            headers={"WWW-Authenticate": "Bearer"},
        )
    
    return True
