---
section: Removed
---
The unused `mcp_sentinel.principal_key` container service and its
instance accessors are gone. Compose keys with
`McpPrincipalKey::fromClaims()` or `McpPrincipalContext::principalKey()`
/ `humanKey()`. Fail-closed key rules are unchanged.
