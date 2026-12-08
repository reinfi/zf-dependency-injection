<?php

declare(strict_types=1);

namespace Reinfi\DependencyInjection\Test\Unit\Annotation;

use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use Reinfi\DependencyInjection\Annotation\InjectContainer;

final class InjectContainerTest extends TestCase
{
    public function testItCallsContainerWithValue(): void
    {
        $injectContainer = new InjectContainer();

        $container = $this->createStub(ContainerInterface::class);

        self::assertEquals($container, $injectContainer($container), 'Invoke should return provided container');
    }
}
