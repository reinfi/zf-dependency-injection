<?php

declare(strict_types=1);

namespace Reinfi\DependencyInjection\Test\Unit\Injection;

use Laminas\ServiceManager\AbstractPluginManager;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use Reinfi\DependencyInjection\Exception\AutoWiringNotPossibleException;
use Reinfi\DependencyInjection\Injection\AutoWiring;
use Reinfi\DependencyInjection\Test\Service\Service1;

final class AutoWiringTest extends TestCase
{
    public function testItReturnsServiceFromContainer(): void
    {
        $service1 = $this->createStub(Service1::class);

        $container = $this->createMock(ContainerInterface::class);
        $container->expects($this->atLeastOnce())->method('has')
            ->with(Service1::class)
            ->willReturn(true);
        $container->expects($this->atLeastOnce())->method('get')
            ->with(Service1::class)
            ->willReturn($service1);

        $autoWiring = new AutoWiring(Service1::class);

        self::assertInstanceOf(Service1::class, $autoWiring($container));
    }

    public function testItReturnsServiceFromParentLocator(): void
    {
        $service1 = $this->createStub(Service1::class);

        $container = $this->createMock(ContainerInterface::class);
        $container->expects($this->atLeastOnce())->method('has')
            ->with(Service1::class)
            ->willReturn(true);
        $container->expects($this->atLeastOnce())->method('get')
            ->with(Service1::class)
            ->willReturn($service1);

        $pluginManager = $this->createMock(AbstractPluginManager::class);
        $pluginManager->expects($this->atLeastOnce())->method('has')
            ->with(Service1::class)
            ->willReturn(false);
        $pluginManager->method('getServiceLocator')
            ->willReturn($container);

        $autoWiring = new AutoWiring(Service1::class);

        self::assertInstanceOf(Service1::class, $autoWiring($pluginManager));
    }

    public function testItThrowsExceptionIfServiceNotFound(): void
    {
        $this->expectException(AutoWiringNotPossibleException::class);

        $container = $this->createMock(ContainerInterface::class);
        $container->expects($this->atLeastOnce())->method('has')
            ->with(Service1::class)
            ->willReturn(false);

        $autoWiring = new AutoWiring(Service1::class);

        $autoWiring($container);
    }
}
