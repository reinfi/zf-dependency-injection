<?php

declare(strict_types=1);

namespace Reinfi\DependencyInjection\Test\Integration\Factory;

use Laminas\ServiceManager\AbstractPluginManager;
use Laminas\ServiceManager\Exception\InvalidServiceException;
use PHPUnit\Framework\Attributes\Group;
use Reinfi\DependencyInjection\Factory\InjectionFactory;
use Reinfi\DependencyInjection\Test\Base\AbstractIntegration;
use Reinfi\DependencyInjection\Test\Service\PluginService;
use Reinfi\DependencyInjection\Test\Service\Service2;
use Reinfi\DependencyInjection\Test\Service\Service3;
use Reinfi\DependencyInjection\Test\Service\ServiceAttributeParameter;
use Reinfi\DependencyInjection\Test\Service\ServiceAttributePromoted;

#[Group('integration')]
final class InjectionFactoryTest extends AbstractIntegration
{
    public function testItCreatesServiceWithNoInjectionsDefined(): void
    {
        $serviceManager = $this->getServiceManager([
            'service_manager' => [
                'factories' => [
                    Service3::class => InjectionFactory::class,
                ],
            ],
        ]);

        $injectionFactory = new InjectionFactory();

        $instance = $injectionFactory->createService($serviceManager, Service3::class, Service3::class);

        self::assertInstanceOf(Service3::class, $instance);
    }

    public function testItCreatesServiceWithDependenciesFromConstructorPromotion(): void
    {
        $serviceManager = $this->getServiceManager(require __DIR__ . '/../../resources/config.php');

        $factory = new InjectionFactory();

        $instance = $factory->createService($serviceManager, ServiceAttributePromoted::class);

        self::assertInstanceOf(ServiceAttributePromoted::class, $instance);
        self::assertInstanceOf(Service2::class, $instance->service2);
        self::assertSame(1, $instance->testValue);
    }

    public function testItCreatesServiceWithDependenciesFromParameterAttribute(): void
    {
        $serviceManager = $this->getServiceManager(require __DIR__ . '/../../resources/config.php');

        $factory = new InjectionFactory();

        $instance = $factory->createService($serviceManager, ServiceAttributeParameter::class);

        self::assertInstanceOf(ServiceAttributeParameter::class, $instance);
        self::assertInstanceOf(Service2::class, $instance->service2);
    }

    public function testItCreatesServiceFromCanonicalName(): void
    {
        $serviceManager = $this->getServiceManager([
            'service_manager' => [
                'factories' => [
                    Service3::class => InjectionFactory::class,
                ],
            ],
        ]);

        $factory = new InjectionFactory();

        $instance = $factory->createService($serviceManager, Service3::class);

        self::assertInstanceOf(Service3::class, $instance);
    }

    public function testItCreatesServiceFromPluginManager(): void
    {
        $serviceManager = $this->getServiceManager(require __DIR__ . '/../../resources/config.php');

        $pluginManager = $this->createMock(AbstractPluginManager::class);
        $pluginManager->expects($this->atLeastOnce())
            ->method('getServiceLocator')
            ->willReturn($serviceManager);

        $factory = new InjectionFactory();

        $instance = $factory->createService($pluginManager, PluginService::class);

        self::assertInstanceOf(PluginService::class, $instance);
    }

    public function testItThrowsExceptionIfServiceNotFound(): void
    {
        $this->expectException(InvalidServiceException::class);

        $serviceManager = $this->getServiceManager(require __DIR__ . '/../../resources/config.php');

        $factory = new InjectionFactory();

        $factory->createService($serviceManager, 'NoServiceClass', 'NoServiceClass');
    }
}
