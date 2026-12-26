<?php

/*
 +--------------------------------------------------------------------+
 | Copyright CiviCRM LLC. All rights reserved.                        |
 |                                                                    |
 | This work is published under the GNU AGPLv3 license with some      |
 | permitted exceptions and without any warranty. For full license    |
 | and copyright information, see https://civicrm.org/licensing       |
 +--------------------------------------------------------------------+
 */

/**
 *
 * @package CRM
 * @copyright CiviCRM LLC https://civicrm.org/licensing
 */

namespace api\v4\Mock;

/**
 * Parent class for testing types in combination with `@inheritDoc`.
 */
class MockV4ReflectionTypesBase {

  /**
   * @var string[]
   */
  protected array $inherited;

  /**
   * Overridden with a wider param and a narrower return.
   *
   * @return \Traversable
   */
  public function overridden(int $value): \Traversable {
    return new \ArrayObject();
  }

}
