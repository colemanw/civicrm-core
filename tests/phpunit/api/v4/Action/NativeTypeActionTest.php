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

namespace api\v4\Action;

use api\v4\Api4TestBase;
use Civi\API\Event\PrepareEvent;
use Civi\Api4\Event\Subscriber\ValidateFieldsSubscriber;
use Civi\Api4\Generic\AbstractAction;
use Civi\Api4\Generic\Result;
use Civi\Api4\Provider\ActionObjectProvider;
use Civi\Api4\Result\ReplaceResult;

/**
 * Test API actions whose params and result are declared with native types instead of annotations.
 *
 * @group headless
 */
class NativeTypeActionTest extends Api4TestBase {

  private function createExample(): AbstractAction {
    return new class('Example', 'gogo') extends AbstractAction {

      protected ?int $count = NULL;

      protected bool|array $boolOrArray = FALSE;

      protected ?\DateTimeInterface $date = NULL;

      protected ?iterable $items = NULL;

      /**
       * @var string|int
       */
      protected mixed $narrowed = NULL;

      public function execute(): ReplaceResult {
        return parent::execute();
      }

      public function _run(Result $result) {
      }

    };
  }

  private function validate(AbstractAction $action): void {
    $event = new PrepareEvent(new ActionObjectProvider(), $action, \Civi::service('civi_api_kernel'));
    (new ValidateFieldsSubscriber())->onApiPrepare($event);
  }

  public function testParamInfo(): void {
    $info = $this->createExample()->getParamInfo();
    $this->assertSame(['int'], $info['count']['type']);
    $this->assertSame(['array', 'bool'], $info['boolOrArray']['type']);
    $this->assertSame(['string', 'int'], $info['narrowed']['type']);
  }

  public function testValidParams(): void {
    $action = $this->createExample()
      ->setCount('5')
      ->setBoolOrArray('1')
      ->setItems(['a'])
      ->setNarrowed('abc');
    $this->validate($action);
    $this->assertSame(5, $action->getCount());
    $this->assertTrue($action->getBoolOrArray());
  }

  public function testInvalidNarrowedParam(): void {
    $action = $this->createExample()->setNarrowed(['not', 'a', 'string']);
    $this->expectException(\CRM_Core_Exception::class);
    $this->expectExceptionMessage('Parameter "narrowed" is not of the correct type. Expecting string or int.');
    $this->validate($action);
  }

  public function testObjectNotAllowed(): void {
    $action = $this->createExample()->setDate(new \DateTime());
    $this->expectException(\CRM_Core_Exception::class);
    $this->expectExceptionMessage('Parameter "date" is not of the correct type.');
    $this->validate($action);
  }

  public function testResultClass(): void {
    $result = (new ActionObjectProvider())->invoke($this->createExample());
    $this->assertInstanceOf(ReplaceResult::class, $result);
  }

}
