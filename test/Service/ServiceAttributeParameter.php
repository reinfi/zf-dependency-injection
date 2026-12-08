<?php

declare(strict_types=1);

namespace Reinfi\DependencyInjection\Test\Service;

use Reinfi\DependencyInjection\Attribute\Inject;

class ServiceAttributeParameter
{
    public function __construct(
        #[Inject(Service2::class)]
        Service2 $service2,
    ) {
        $this->service2 = $service2;
    }

    public Service2 $service2;
}
