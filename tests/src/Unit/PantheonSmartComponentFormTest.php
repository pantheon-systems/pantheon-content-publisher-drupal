<?php

declare(strict_types=1);

namespace Drupal\Tests\pantheon_content_publisher\Unit;

use Drupal\Core\DependencyInjection\ContainerBuilder;
use Drupal\Core\Extension\ModuleHandlerInterface;
use Drupal\pantheon_content_publisher\Form\PantheonSmartComponentForm;
use Drupal\Tests\UnitTestCase;
use PHPUnit\Framework\Attributes\Group;

/**
 * Tests the smart component entity form.
 *
 * @group pantheon_content_publisher
 * @coversDefaultClass \Drupal\pantheon_content_publisher\Form\PantheonSmartComponentForm
 */
#[Group('pantheon_content_publisher')]
class PantheonSmartComponentFormTest extends UnitTestCase {

  /**
   * The form class loads and uses the module handler it is given.
   *
   * Loading the class used to be a fatal error, because the constructor
   * redeclared the untyped EntityForm::$moduleHandler property with a type.
   *
   * @covers ::__construct
   * @covers ::create
   */
  public function testFormLoadsAndUsesModuleHandler(): void {
    $moduleHandler = $this->createMock(ModuleHandlerInterface::class);
    $container = new ContainerBuilder();
    $container->set(ModuleHandlerInterface::class, $moduleHandler);

    $form = PantheonSmartComponentForm::create($container);

    $this->assertInstanceOf(PantheonSmartComponentForm::class, $form);
    $property = new \ReflectionProperty($form, 'moduleHandler');
    $this->assertSame($moduleHandler, $property->getValue($form));
  }

}
