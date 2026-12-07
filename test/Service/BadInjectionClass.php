<?php

declare(strict_types=1);

namespace Reinfi\DependencyInjection\Test\Service;

/**
 * Does not implement InjectionInterface.
 */
class BadInjectionClass
{
    public function __construct(
        private readonly array $property
    ) {
    }
}
