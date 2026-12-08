<?php

declare(strict_types=1);

namespace Reinfi\DependencyInjection\Command;

use InvalidArgumentException;
use Laminas\ServiceManager\ServiceManager;
use Psr\Container\ContainerInterface;
use Reinfi\DependencyInjection\Service\AutoWiring\ResolverService;
use Reinfi\DependencyInjection\Service\CacheService;
use Reinfi\DependencyInjection\Service\Extractor\ExtractorInterface;
use Reinfi\DependencyInjection\Traits\WarmupTrait;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class CacheWarmupCommand extends Command
{
    use WarmupTrait;

    protected function configure(): void
    {
        $this
            ->setName('reinfi:di:cache')
            ->setDescription('Warm up the cache');

        $this
            ->addArgument(
                'applicationConfig',
                InputArgument::REQUIRED,
                'Path to application config which includes services'
            );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln('Start up application with supplied config...');

        $config = $input->getArgument('applicationConfig');

        if (! is_string($config)) {
            throw new InvalidArgumentException('Invalid config path provided');
        }

        $path = stream_resolve_include_path($config);
        if ($path === false || ! is_readable($path)) {
            throw new InvalidArgumentException(sprintf('Invalid config path: %s', $config));
        }

        $serviceManager = $this->createServiceManager(include $path);

        $serviceManagerConfig = $this->getServiceManagerConfig($serviceManager);

        $this->warmupConfig(
            $serviceManagerConfig['factories'] ?? [],
            $serviceManager->get(ExtractorInterface::class),
            $serviceManager->get(ResolverService::class),
            $serviceManager->get(CacheService::class)
        );

        $output->writeln('Finished cache warmup');

        return self::SUCCESS;
    }

    private function createServiceManager(mixed $applicationConfig): ServiceManager
    {
        if (! is_array($applicationConfig)) {
            throw new InvalidArgumentException('Config file must return an array');
        }

        $serviceManager = new ServiceManager($applicationConfig['service_manager'] ?? []);
        $serviceManager->setService('config', $applicationConfig);

        return $serviceManager;
    }

    private function getServiceManagerConfig(ContainerInterface $container): array
    {
        $configuration = $container->get('config');

        return $configuration['service_manager'] ?? [];
    }
}
