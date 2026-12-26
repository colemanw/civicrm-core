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


namespace api\v4\Utils;

use Civi\Api4\Utils\ReflectionUtils;
use api\v4\Mock\MockV4ReflectionGrandchild;
use api\v4\Mock\MockV4ReflectionTypes;
use api\v4\Api4TestBase;

/**
 * @group headless
 */
class ReflectionUtilsTest extends Api4TestBase {

  /**
   * Test that class annotations are returned across @inheritDoc
   */
  public function testGetDocBlockForClass(): void {
    $grandChild = new MockV4ReflectionGrandchild();
    $reflection = new \ReflectionClass($grandChild);
    $doc = ReflectionUtils::getCodeDocs($reflection, NULL, ['entity' => "Test"]);

    $this->assertTrue($doc['internal']);
    $this->assertSame('Grandchild class for Test, with a 2-line description!', $doc['description']);

    $expectedComment = 'This is an extended comment.

  There is a line break in this comment.

This is the base class.';

    $this->assertEquals($expectedComment, $doc['comment']);
  }

  /**
   * Test that property annotations are returned across @inheritDoc
   */
  public function testGetDocBlockForProperty(): void {
    $grandChild = new MockV4ReflectionGrandchild();
    $reflection = new \ReflectionClass($grandChild);
    $doc = ReflectionUtils::getCodeDocs($reflection->getProperty('foo'), 'Property');

    $this->assertSame('This is the foo property.', $doc['description']);
    $this->assertSame("In the child class, foo has been barred.\n\n - In general, you can do nothing with it.", $doc['comment']);
  }

  public static function propertyTypeExamples(): array {
    return [
      'neither' => ['neither', NULL],
      'docOnly' => ['docOnly', ['int', 'string']],
      'nativeOnly' => ['nativeOnly', ['int']],
      'nativeNullable' => ['nativeNullable', ['int', 'null']],
      'nativeUnion' => ['nativeUnion', ['string', 'int', 'null']],
      'nativeMixed' => ['nativeMixed', ['mixed']],
      'nativeClass' => ['nativeClass', ['\ArrayObject', 'null']],
      'nativeSelf' => ['nativeSelf', ['\api\v4\Mock\MockV4ReflectionTypes', 'null']],
      'nativeIntersection' => ['nativeIntersection', ['object']],
      'same' => ['same', ['int']],
      'sameNullable' => ['sameNullable', ['int', 'null']],
      'sameClass' => ['sameClass', ['\ArrayObject']],
      'mixedNarrowed' => ['mixedNarrowed', ['string', 'int']],
      'mixedBoth' => ['mixedBoth', ['mixed']],
      'unionNarrowed' => ['unionNarrowed', ['int']],
      'nullOmitted' => ['nullOmitted', ['int']],
      'arrayOfStrings' => ['arrayOfStrings', ['string[]']],
      'arrayGeneric' => ['arrayGeneric', ['array<string,int>']],
      'arrayShape' => ['arrayShape', ['array']],
      'boolLiteral' => ['boolLiteral', ['false']],
      'iterableNarrowed' => ['iterableNarrowed', ['array']],
      'classNarrowed' => ['classNarrowed', ['\ArrayObject']],
      'objectNarrowed' => ['objectNarrowed', ['\ArrayObject']],
      'intersectionNarrowed' => ['intersectionNarrowed', ['\ArrayObject']],
      'contradictory' => ['contradictory', ['int']],
      'docTooBroad' => ['docTooBroad', ['int']],
      'partlyContradictory' => ['partlyContradictory', ['int']],
      'contradictoryShape' => ['contradictoryShape', ['string']],
      'classTooBroad' => ['classTooBroad', ['\ArrayObject']],
      'unrelatedClass' => ['unrelatedClass', ['\ArrayObject']],
      'unknownClass' => ['unknownClass', ['\ArrayObject']],
      'inherited' => ['inherited', ['string[]']],
    ];
  }

  /**
   * Native types are canonical, but may be narrowed by the docblock.
   *
   * @dataProvider propertyTypeExamples
   */
  public function testMergePropertyTypes(string $property, ?array $expected): void {
    $docs = ReflectionUtils::getCodeDocs(new \ReflectionProperty(MockV4ReflectionTypes::class, $property), 'Property');
    $this->assertSame($expected, $docs['type'] ?? NULL);
  }

  public function testMergePropertyShape(): void {
    $getDocs = fn($name) => ReflectionUtils::getCodeDocs(new \ReflectionProperty(MockV4ReflectionTypes::class, $name), 'Property');
    $this->assertSame(['a' => ['string'], 'b' => ['int']], $getDocs('arrayShape')['shape']);
    $this->assertArrayNotHasKey('shape', $getDocs('contradictoryShape'));
  }

  public function testMergeMethodParamTypes(): void {
    $docs = ReflectionUtils::getCodeDocs(new \ReflectionMethod(MockV4ReflectionTypes::class, 'documented'), 'Method');
    $this->assertSame([
      '$undescribed' => ['int'],
      '$narrowed' => ['string[]'],
      '$contradictory' => ['int'],
      '$docOnly' => ['int'],
    ], array_map(fn($param) => $param['type'], $docs['params']));
    $this->assertSame("  A list of strings.\n", $docs['params']['$narrowed']['comment']);

    $docs = ReflectionUtils::getCodeDocs(new \ReflectionMethod(MockV4ReflectionTypes::class, 'nativeReturn'), 'Method');
    $this->assertSame(['bool', 'null'], $docs['params']['$undocumented']['type']);

    // The type of the overriding method applies, not that of the parent
    $docs = ReflectionUtils::getCodeDocs(new \ReflectionMethod(MockV4ReflectionTypes::class, 'overridden'), 'Method');
    $this->assertSame(['string', 'int'], $docs['params']['$value']['type']);
  }

  public static function returnTypeExamples(): array {
    return [
      'narrowed' => ['documented', ['\ArrayObject']],
      'native only' => ['nativeReturn', ['string', 'null']],
      'array shape' => ['shapeReturn', ['type' => ['array'], 'shape' => ['id' => ['int']]]],
      'fluent' => ['fluentReturn', ['$this']],
      'docblock only' => ['docReturn', ['int']],
      'neither' => ['noReturn', NULL],
      'native narrower than inherited docblock' => ['overridden', ['\ArrayObject']],
    ];
  }

  /**
   * @dataProvider returnTypeExamples
   */
  public function testMergeReturnTypes(string $method, ?array $expected): void {
    $docs = ReflectionUtils::getCodeDocs(new \ReflectionMethod(MockV4ReflectionTypes::class, $method), 'Method');
    $this->assertSame($expected, $docs['return'] ?? NULL);
  }

  public static function docBlockExamples(): array {
    return [
      'function' => [
        'doc_block' => "/**
          * This is a function.
          *
          * Comment.
          * IDK
          * @see 0
          * @param int|string \$foo
          *   Nothing interesting.
          * @see no evil
          * @throws tantrums
          * @param \$bar: - Has a title
          * @return nothing|something
          */
        ",
        'parsed' => [
          'description' => 'This is a function.',
          'comment' => "Comment.\nIDK",
          'params' => [
            '$foo' => [
              'type' => ['int', 'string'],
              'description' => '',
              'comment' => "  Nothing interesting.\n",
            ],
            '$bar' => [
              'type' => NULL,
              'description' => 'Has a title',
              'comment' => '',
            ],
          ],
          'see' => ['0', 'no evil'],
          'throws' => ['tantrums'],
          'return' => ['nothing', 'something'],
        ],
      ],
      'type_names' => [
        'doc_block' => '/**
         * Aliases are normalized, but class names keep their case.
         *
         * @var Boolean|integer|double|\Civi\Api4\Contact
         */',
        'parsed' => [
          'description' => 'Aliases are normalized, but class names keep their case.',
          'comment' => NULL,
          'type' => ['bool', 'int', 'float', '\Civi\Api4\Contact'],
        ],
      ],
      'property_with_options' => [
        'doc_block' => '/**
         * Property Array
         *
         * @var array{
         *    a: string,
         *    z: int,
         *    x: float|string|int,
         *    }
         */',
        'parsed' => [
          'description' => 'Property Array',
          'type' => ['array'],
          'comment' => NULL,
          'shape' => ['a' => ['string'], 'z' => ['int'], 'x' => ['float', 'string', 'int']],
        ],
      ],
      'params_with_nested_array_shape' => [
        'doc_block' => '/**
           * @param array{ name: string, phone: string|null } $first
           * @param array{
           *   limit: int,
           *   offset: int,
           *   thresholds: double[],
           *   color: array{red: int, green: int, blue: int}
           * } $second
           * @return array{
           *     id: int,
           *     name: string,
           *     contact: array{
           *         email: string,
           *         phone: string|null
           *     },
           *     preferences: array{notifications: bool, theme: string}
           * }
           */',
        'parsed' => [
          'params' => [
            '$first' => [
              'type' => ['array'],
              'shape' => ['name' => ['string'], 'phone' => ['string', 'null']],
              'description' => '',
              'comment' => '',
            ],
            '$second' => [
              'type' => ['array'],
              'shape' => [
                'limit' => ['int'],
                'offset' => ['int'],
                'thresholds' => ['double[]'],
                'color' => [
                  'type' => ['array'],
                  'shape' => [
                    'red' => ['int'],
                    'green' => ['int'],
                    'blue' => ['int'],
                  ],
                ],
              ],
              'description' => '',
              'comment' => '',
            ],
          ],
          'return' => [
            'type' => ['array'],
            'shape' => [
              'id' => ['int'],
              'name' => ['string'],
              'contact' => [
                'type' => ['array'],
                'shape' => [
                  'email' => ['string'],
                  'phone' => ['string', 'null'],
                ],
              ],
              'preferences' => [
                'type' => ['array'],
                'shape' => [
                  'notifications' => ['bool'],
                  'theme' => ['string'],
                ],
              ],
            ],
          ],
        ],
      ],
    ];
  }

  /**
   * @dataProvider docBlockExamples
   * @param string $input
   * @param array $expected
   */
  public function testParseDocBlock(string $input, array $expected) {
    $this->assertEquals($expected, ReflectionUtils::parseDocBlock($input));
  }

  public function testIsMethodDeprecated(): void {
    $mockClass = 'api\v4\Mock\MockV4ReflectionGrandchild';
    $this->assertTrue(ReflectionUtils::isMethodDeprecated($mockClass, 'deprecatedFn'));
    $this->assertFalse(ReflectionUtils::isMethodDeprecated($mockClass, 'nonDeprecatedFn'));
  }

}
