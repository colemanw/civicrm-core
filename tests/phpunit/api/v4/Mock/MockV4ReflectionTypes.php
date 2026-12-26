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
 * Combinations of native types and docblock annotations.
 *
 * Some of the annotations are deliberately wrong.
 */
class MockV4ReflectionTypes extends MockV4ReflectionTypesBase {

  protected $neither;

  /**
   * @var int|string
   */
  protected $docOnly;

  protected int $nativeOnly;

  protected ?int $nativeNullable;

  protected string|int|null $nativeUnion;

  protected mixed $nativeMixed;

  protected ?\ArrayObject $nativeClass;

  protected ?self $nativeSelf;

  protected \Countable&\Traversable $nativeIntersection;

  /**
   * @var int
   */
  protected int $same;

  /**
   * @var int|null
   */
  protected ?int $sameNullable;

  /**
   * @var \ArrayObject
   */
  protected \ArrayObject $sameClass;

  /**
   * @var string|int
   */
  protected mixed $mixedNarrowed;

  /**
   * @var mixed
   */
  protected mixed $mixedBoth;

  /**
   * @var int
   */
  protected int|string $unionNarrowed;

  /**
   * @var int
   */
  protected ?int $nullOmitted;

  /**
   * @var string[]
   */
  protected array $arrayOfStrings;

  /**
   * @var array<string,int>
   */
  protected ?array $arrayGeneric;

  /**
   * @var array{a: string, b: int}
   */
  protected array $arrayShape;

  /**
   * @var false
   */
  protected bool|string $boolLiteral;

  /**
   * @var array
   */
  protected iterable $iterableNarrowed;

  /**
   * @var \ArrayObject
   */
  protected \Traversable $classNarrowed;

  /**
   * @var \ArrayObject
   */
  protected object $objectNarrowed;

  /**
   * @var \ArrayObject
   */
  protected \Countable&\Traversable $intersectionNarrowed;

  /**
   * @var string
   */
  protected int $contradictory;

  /**
   * @var mixed
   */
  protected int $docTooBroad;

  /**
   * @var int|bool
   */
  protected int|string $partlyContradictory;

  /**
   * @var array{a: string}
   */
  protected string $contradictoryShape;

  /**
   * @var \Traversable
   */
  protected \ArrayObject $classTooBroad;

  /**
   * @var \DateTime
   */
  protected \ArrayObject $unrelatedClass;

  /**
   * @var NoSuchClass
   */
  protected \ArrayObject $unknownClass;

  /**
   * @inheritDoc
   */
  protected array $inherited;

  /**
   * @param $undescribed
   * @param string[] $narrowed
   *   A list of strings.
   * @param string $contradictory
   * @param int $docOnly
   * @return \ArrayObject
   */
  public function documented(int $undescribed, array $narrowed, int $contradictory, $docOnly): \Traversable {
    return new \ArrayObject();
  }

  public function nativeReturn(?bool $undocumented = NULL): ?string {
    return NULL;
  }

  /**
   * @return array{id: int}
   */
  public function shapeReturn(): array {
    return [];
  }

  /**
   * @return $this
   */
  public function fluentReturn(): self {
    return $this;
  }

  /**
   * @return int
   */
  public function docReturn() {
    return 1;
  }

  public function noReturn() {
  }

  /**
   * @inheritDoc
   */
  public function overridden(int|string $value): \ArrayObject {
    return new \ArrayObject();
  }

}
