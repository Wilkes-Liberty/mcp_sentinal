<?php

declare(strict_types=1);

namespace Drupal\mcp_sentinel\Draft;

/**
 * Locked paragraph field names shared by draft component and nested writes.
 *
 * Component saves and nested replacement both refuse status, language, and
 * parent pointers. Nested replacement also refuses identity and moderation
 * keys because it creates a new paragraph rather than editing a pinned one.
 */
final class McpDraftFieldLocks {

  /**
   * Component fields that a draft save must never change.
   *
   * Status and language follow the host revision; the parent fields describe
   * where the paragraph sits, which a component change cannot move.
   *
   * @var list<string>
   */
  public const COMPONENT = [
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
  ];

  /**
   * Identity and moderation keys nested replacement adds to the component list.
   *
   * A replacement paragraph gets new ids. Owner and workflow stay off the
   * client payload; they come from the host draft, not the nested attributes.
   *
   * @var list<string>
   */
  private const NESTED_EXTRA = [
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
  ];

  /**
   * Fields nested replacement must not write onto a new paragraph.
   *
   * The component lock list plus identity and moderation keys, so the extra
   * keys cannot drift independently of the component deny path.
   *
   * @var list<string>
   */
  public const NESTED = [
    ...self::COMPONENT,
    ...self::NESTED_EXTRA,
  ];

}
