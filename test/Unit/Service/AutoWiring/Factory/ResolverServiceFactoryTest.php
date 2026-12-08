<?php

declare(strict_types=1);

namespace Reinfi\DependencyInjection\Test\Unit\Service\AutoWiring\Factory;

use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use Reinfi\DependencyInjection\Config\ModuleConfig;
use Reinfi\DependencyInjection\Service\AutoWiring\Factory\ResolverServiceFactory;
use Reinfi\DependencyInjection\Service\AutoWiring\Resolver\BuildInTypeWithDefaultResolver;
use Reinfi\DependencyInjection\Service\AutoWiring\Resolver\ContainerInterfaceResolver;
use Reinfi\DependencyInjection\Service\AutoWiring\Resolver\ContainerResolver;
use Reinfi\DependencyInjection\Service\AutoWiring\Resolver\PluginManagerResolver;
use Reinfi\DependencyInjection\Service\AutoWiring\Resolver\RequestResolver;
use Reinfi\DependencyInjection\Service\AutoWiring\Resolver\ResponseResolver;
use Reinfi\DependencyInjection\Service\AutoWiring\ResolverService;
use Reinfi\DependencyInjection\Test\Service\Resolver\TestResolver;

final class ResolverServiceFactoryTest extends TestCase
{
    public function testItCreatesResolverServiceWithDefaultResolvers(): void
    {
        $container = $this->createStub(ContainerInterface::class);

        $container->method('get')
            ->willReturnCallback(function (string $service): mixed {
                if ($service === ModuleConfig::class) {
                    return [];
                }

                return match ($service) {
                    ContainerResolver::class => $this->createStub(ContainerResolver::class),
                    PluginManagerResolver::class => $this->createStub(PluginManagerResolver::class),
                    ContainerInterfaceResolver::class => $this->createStub(ContainerInterfaceResolver::class),
                    RequestResolver::class => $this->createStub(RequestResolver::class),
                    ResponseResolver::class => $this->createStub(ResponseResolver::class),
                    BuildInTypeWithDefaultResolver::class => $this->createStub(BuildInTypeWithDefaultResolver::class),
                    default => null,
                };
            });

        $resolverServiceFactory = new ResolverServiceFactory();

        self::assertInstanceOf(
            ResolverService::class,
            $resolverServiceFactory($container),
            'factory should return instance of ' . ResolverService::class
        );
    }

    public function testItCreatesResolverServiceWithAdditionalResolvers(): void
    {
        $container = $this->createStub(ContainerInterface::class);

        $container->method('get')
            ->willReturnCallback(function (string $service): mixed {
                if ($service === ModuleConfig::class) {
                    return [
                        'autowire_resolver' => [TestResolver::class],
                    ];
                }

                return match ($service) {
                    ContainerResolver::class => $this->createStub(ContainerResolver::class),
                    PluginManagerResolver::class => $this->createStub(PluginManagerResolver::class),
                    ContainerInterfaceResolver::class => $this->createStub(ContainerInterfaceResolver::class),
                    RequestResolver::class => $this->createStub(RequestResolver::class),
                    ResponseResolver::class => $this->createStub(ResponseResolver::class),
                    BuildInTypeWithDefaultResolver::class => $this->createStub(BuildInTypeWithDefaultResolver::class),
                    TestResolver::class => $this->createStub(TestResolver::class),
                    default => null,
                };
            });

        $resolverServiceFactory = new ResolverServiceFactory();

        self::assertInstanceOf(
            ResolverService::class,
            $resolverServiceFactory($container),
            'factory should return instance of ' . ResolverService::class
        );
    }
}
