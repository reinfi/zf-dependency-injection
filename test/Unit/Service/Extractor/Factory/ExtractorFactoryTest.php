<?php

declare(strict_types=1);

namespace Reinfi\DependencyInjection\Test\Unit\Service\Extractor\Factory;

use Laminas\Config\Config;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use ReflectionClass;
use Reinfi\DependencyInjection\Config\ModuleConfig;
use Reinfi\DependencyInjection\Service\Extractor\AttributeExtractor;
use Reinfi\DependencyInjection\Service\Extractor\ExtractorChain;
use Reinfi\DependencyInjection\Service\Extractor\ExtractorInterface;
use Reinfi\DependencyInjection\Service\Extractor\Factory\ExtractorFactory;

final class ExtractorFactoryTest extends TestCase
{
    public function testItReturnsExtractorDefinedInConfig(): void
    {
        $moduleConfig = new Config([
            'extractor' => AttributeExtractor::class,
        ]);

        $configuredExtractor = $this->createStub(ExtractorInterface::class);
        $attributeExtractor = $this->createStub(AttributeExtractor::class);
        $container = $this->createStub(ContainerInterface::class);

        $container->method('get')
            ->willReturnCallback(fn (string $service): mixed => match ($service) {
                ModuleConfig::class => $moduleConfig->toArray(),
                ExtractorInterface::class => $configuredExtractor,
                AttributeExtractor::class => $attributeExtractor,
                default => null,
            });

        $extractorFactory = new ExtractorFactory();

        $extractor = $extractorFactory($container);

        self::assertInstanceOf(ExtractorChain::class, $extractor);

        $reflectionClass = new ReflectionClass($extractor);
        $reflectionProperty = $reflectionClass->getProperty('chain');

        $chain = $reflectionProperty->getValue($extractor);

        self::assertIsArray($chain);

        self::assertCount(2, $chain);

        self::assertContainsOnlyInstancesOf(ExtractorInterface::class, $chain);
    }

    public function testItReturnsArrayOfExtractorsDefinedInConfig(): void
    {
        $moduleConfig = new Config([
            'extractor' => [AttributeExtractor::class],
        ]);

        $configuredExtractor = $this->createStub(ExtractorInterface::class);
        $attributeExtractor = $this->createStub(AttributeExtractor::class);
        $container = $this->createStub(ContainerInterface::class);

        $container->method('get')
            ->willReturnCallback(fn (string $service): mixed => match ($service) {
                ModuleConfig::class => $moduleConfig->toArray(),
                ExtractorInterface::class => $configuredExtractor,
                AttributeExtractor::class => $attributeExtractor,
                default => null,
            });

        $extractorFactory = new ExtractorFactory();

        $extractor = $extractorFactory($container);

        self::assertInstanceOf(ExtractorChain::class, $extractor);

        $reflectionClass = new ReflectionClass($extractor);
        $reflectionProperty = $reflectionClass->getProperty('chain');

        $chain = $reflectionProperty->getValue($extractor);

        self::assertIsArray($chain);

        self::assertCount(2, $chain);

        self::assertContainsOnlyInstancesOf(ExtractorInterface::class, $chain);
    }

    public function testItReturnsAttributeExtractorIfNoneDefined(): void
    {
        $moduleConfig = new Config([]);

        $attributeExtractor = $this->createStub(AttributeExtractor::class);
        $container = $this->createStub(ContainerInterface::class);

        $container->method('get')
            ->willReturnCallback(fn (string $service): mixed => match ($service) {
                ModuleConfig::class => $moduleConfig->toArray(),
                AttributeExtractor::class => $attributeExtractor,
                default => null,
            });

        $extractorFactory = new ExtractorFactory();

        $extractor = $extractorFactory($container);

        self::assertInstanceOf(ExtractorChain::class, $extractor);

        $reflectionClass = new ReflectionClass($extractor);
        $reflectionProperty = $reflectionClass->getProperty('chain');

        $chain = $reflectionProperty->getValue($extractor);

        self::assertIsArray($chain);

        self::assertCount(1, $chain);

        self::assertInstanceOf(AttributeExtractor::class, $chain[0]);

        self::assertContainsOnlyInstancesOf(ExtractorInterface::class, $chain);
    }
}
