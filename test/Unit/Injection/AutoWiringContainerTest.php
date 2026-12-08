<?php

declare(strict_types=1);

namespace Reinfi\DependencyInjection\Test\Unit\Injection;

use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use Reinfi\DependencyInjection\Injection\AutoWiringContainer;

final class AutoWiringContainerTest extends TestCase
{
    public function testItReturnsContainer(): void
    {
        $container = $this->createStub(ContainerInterface::class);

        $autoWiringContainer = new AutoWiringContainer();

        self::assertInstanceOf(ContainerInterface::class, $autoWiringContainer($container));
    }
}
