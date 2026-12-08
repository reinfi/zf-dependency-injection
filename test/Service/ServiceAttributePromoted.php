<?php

declare(strict_types=1);

namespace Reinfi\DependencyInjection\Test\Service;

use Reinfi\DependencyInjection\Attribute\Inject;
use Reinfi\DependencyInjection\Attribute\InjectConfig;

class ServiceAttributePromoted
{
    public function __construct(
        #[Inject(Service2::class)]
        public readonly Service2 $service2,
        #[InjectConfig('test.value')]
        public readonly int $testValue,
    ) {
    }
}
