<?php

declare(strict_types=1);

use Laminas\Stdlib\ArrayUtils;
use Reinfi\DependencyInjection\Module;

return ArrayUtils::merge((new Module())->getConfig(), require __DIR__ . '/config.php');
