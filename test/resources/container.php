<?php

declare(strict_types=1);

use Laminas\ServiceManager\ServiceManager;
use Laminas\Stdlib\ArrayUtils;
use Psr\Container\ContainerInterface;
use Reinfi\DependencyInjection\Module;

return (static fn (): ContainerInterface => (static function (): ServiceManager {
    $config = ArrayUtils::merge((new Module())->getConfig(), require __DIR__ . '/config.php');

    $container = new ServiceManager($config['service_manager'] ?? []);
    $container->setService('config', $config);

    return $container;
})())();
