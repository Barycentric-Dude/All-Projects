import json
from flask_jwt_extended import get_jwt_identity


def get_jwt_identity_dict():
    """Get JWT identity as a dictionary (handles string-based JSON identities)"""
    identity = get_jwt_identity()
    if isinstance(identity, str):
        return json.loads(identity)
    return identity
