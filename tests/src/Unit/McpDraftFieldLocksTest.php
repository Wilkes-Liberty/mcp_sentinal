<?php

declare(strict_types=1);

namespace Drupal\Tests\mcp_sentinel\Unit;

use Drupal\mcp_sentinel\Draft\McpDraftFieldLocks;
use Drupal\Tests\UnitTestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Pins the shared draft lock lists so component and nested denies cannot drift.
 *
 * @coversDefaultClass \Drupal\mcp_sentinel\Draft\McpDraftFieldLocks
 *
 * @group mcp_sentinel
 */
#[CoversClass(McpDraftFieldLocks::class)]
#[Group('mcp_sentinel')]
final class McpDraftFieldLocksTest extends UnitTestCase {

  /**
   * Component locks stay the names the draft save already refuses.
   */
  public function testComponentLocksKeepTheHistoricalNames(): void {
    $this->assertSame([
      'status',
      'langcode',
      'default_langcode',
      'parent_id',
      'parent_type',
      'parent_field_name',
      'behavior_settings',
      'revision_translation_affected',
      'revision_default',
      'created',
    ], McpDraftFieldLocks::COMPONENT);
  }

  /**
   * Nested replacement extends that list with identity and moderation keys.
   */
  public function testNestedLocksExtendComponentWithIdentityAndModeration(): void {
    $this->assertSame([
      ...McpDraftFieldLocks::COMPONENT,
      'changed',
      'vid',
      'nid',
      'mid',
      'id',
      'revision_id',
      'uuid',
      'type',
      'uid',
      'revision_uid',
      'moderation_state',
    ], McpDraftFieldLocks::NESTED);
  }

  /**
   * Nested extra keys must not repeat a name already on the component list.
   */
  public function testNestedLocksHaveNoDuplicates(): void {
    $this->assertSame(
      McpDraftFieldLocks::NESTED,
      array_values(array_unique(McpDraftFieldLocks::NESTED)),
    );
  }

}
