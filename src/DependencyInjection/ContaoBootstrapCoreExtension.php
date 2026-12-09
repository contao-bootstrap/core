<?php

declare(strict_types=1);

namespace ContaoBootstrap\Core\DependencyInjection;

use ContaoBootstrap\Core\ContaoBootstrapComponent;
use Override;
use Symfony\Component\Config\Definition\ConfigurationInterface;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

final class ContaoBootstrapCoreExtension extends Extension
{
    /** @var list<ContaoBootstrapComponent> */
    private array $components = [];

    #[Override]
    public function getAlias(): string
    {
        return 'contao_bootstrap';
    }

    public function addComponent(ContaoBootstrapComponent $component): void
    {
        $this->components[] = $component;
    }

    /**
     * {@inheritDoc}
     */
    #[Override]
    public function getConfiguration(array $config, ContainerBuilder $container): ConfigurationInterface
    {
        return new Configuration($this->components);
    }

    /**
     * {@inheritDoc}
     */
    #[Override]
    public function load(array $configs, ContainerBuilder $container): void
    {
        $loader = new YamlFileLoader(
            $container,
            new FileLocator(__DIR__ . '/../Resources/config'),
        );

        $config = $this->processConfiguration(new Configuration($this->components), $configs);
        $container->setParameter('contao_bootstrap.config', $config['config'] ?? []);
        $container->setParameter('contao_bootstrap.backend.css', $config['backend']['css']);

        $container->setParameter('contao_bootstrap.preview.containers', $config['preview']['containers']);
        $container->setParameter('contao_bootstrap.preview.max_depth', $config['preview']['max_depth']);

        $loader->load('services.yaml');
        $loader->load('listeners.yaml');
    }
}
