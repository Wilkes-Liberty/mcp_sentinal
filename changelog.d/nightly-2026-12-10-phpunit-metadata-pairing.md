---
section: Tests
---
Webhook SSRF data providers now carry both `@dataProvider` (PHPUnit 9.6 on
Drupal 10.6) and `#[DataProvider]` (PHPUnit 11). Six process-isolation classes
that already had `#[RunTestsInSeparateProcesses]` now also carry
`@runTestsInSeparateProcesses`, so PHPUnit 9.6 isolates them. Product
behavior is unchanged.
