<?php

declare(strict_types=1);

namespace Reinfi\DependencyInjection\Service\AutoWiring\Resolver;

use ReflectionParameter;
use Reinfi\DependencyInjection\Injection\InjectionInterface;

interface ResolverInterface
{
    public function resolve(ReflectionParameter $reflectionParameter): ?InjectionInterface;
}
