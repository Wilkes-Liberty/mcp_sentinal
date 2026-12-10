---
section: Tests
---
Webhook SSRF data providers now carry both `@dataProvider` (PHPUnit 9.6 on
Drupal 10.6) and `#[DataProvider]` (PHPUnit 11). Six process-isolation classes
that already had `#[RunTestsInSeparateProcesses]` now also carry
`@runTestsInSeparateProcesses`, so PHPUnit 9.6 isolates them.
`McpAuthorizationAuditTest` follows mcp/sdk 0.10 event namespaces
(`Mcp\Server\Event`, `Mcp\Server\Server`) and no longer throws
`McpAuthorizationDeniedException`, which mcp_server 2.0.0-beta8 removed.
Product behavior is unchanged.
