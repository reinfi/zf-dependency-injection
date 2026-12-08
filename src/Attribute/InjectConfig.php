<?php

declare(strict_types=1);

namespace Reinfi\DependencyInjection\Attribute;

use Attribute;
use Laminas\Config\Config;
use Psr\Container\ContainerInterface;
use Reinfi\DependencyInjection\Service\ConfigService;

#[Attribute(
    Attribute::TARGET_METHOD | Attribute::TARGET_PROPERTY | Attribute::TARGET_PARAMETER | Attribute::IS_REPEATABLE
)]
final class InjectConfig extends AbstractAttribute
{
    /**
     * @param bool $asArray only converts {@see Config} values to arrays, plain
     *                      array values are returned as is; deprecated, will be
     *                      removed together with {@see Config} support in 9.0.0
     */
    public function __construct(
        private readonly string $configPath,
        private readonly bool $asArray = false
    ) {
    }

    public function __invoke(ContainerInterface $container): mixed
    {
        $container = $this->determineContainer($container);

        $resolvedConfig = $container->get(ConfigService::class)->resolve($this->configPath);

        if ($this->asArray && $resolvedConfig instanceof Config) {
            trigger_error(
                sprintf(
                    'Support for %s values is deprecated and will be removed in version 9.0.0, use plain array configuration values.',
                    Config::class
                ),
                E_USER_DEPRECATED
            );

            return $resolvedConfig->toArray();
        }

        return $resolvedConfig;
    }
}
