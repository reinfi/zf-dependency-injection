<?php

declare(strict_types=1);

namespace Reinfi\DependencyInjection\Test\Unit\Attribute;

use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use Reinfi\DependencyInjection\Attribute\InjectConstant;
use Reinfi\DependencyInjection\Test\Service\Service2;

final class InjectConstantTest extends TestCase
{
    public function testItShouldConvertScalarTypes(): void
    {
        $injectConstant = new InjectConstant(Service2::class . '::CONSTANT');

        self::assertSame(Service2::CONSTANT, $injectConstant($this->createStub(ContainerInterface::class)));
    }
}
