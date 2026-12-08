<?php

declare(strict_types=1);

namespace Reinfi\DependencyInjection\Test\Base;

use Laminas\ServiceManager\Config;
use Laminas\ServiceManager\ServiceManager;
use Laminas\Stdlib\ArrayUtils;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

abstract class AbstractIntegration extends TestCase
{
    protected function getServiceManager(array $config = []): ServiceManager
    {
        $moduleServices = require __DIR__ . '/../../config/module.config.php';
        $services = ArrayUtils::merge($moduleServices['service_manager'] ?? [], $config['service_manager'] ?? []);

        $reflectionClass = new ReflectionClass(ServiceManager::class);
        $reflConstructor = $reflectionClass->getConstructor();
        $constructorParameter = $reflConstructor->getParameters()[0];

        if ($constructorParameter->getType()->isBuiltin()) {
            $container = new ServiceManager($services);
        } else {
            $container = new ServiceManager(new Config($services));
        }

        $container->setService('config', $config);

        return $container;
    }
}
