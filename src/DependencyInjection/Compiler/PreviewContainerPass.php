<?php

declare(strict_types=1);

namespace ContaoBootstrap\Core\DependencyInjection\Compiler;

use ContaoBootstrap\Core\Preview\PreviewContainerRegistry;
use Override;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Exception\InvalidArgumentException;

use function array_keys;
use function is_string;
use function sprintf;

/** Collects the types of services tagged with "contao_bootstrap.preview_container". */
final class PreviewContainerPass implements CompilerPassInterface
{
    #[Override]
    public function process(ContainerBuilder $container): void
    {
        if (! $container->hasDefinition(PreviewContainerRegistry::class)) {
            return;
        }

        $types = [];
        foreach ($container->findTaggedServiceIds(PreviewContainerRegistry::TAG) as $serviceId => $tags) {
            foreach ($tags as $attributes) {
                $type = $attributes['type'] ?? null;
                if (! is_string($type) || $type === '') {
                    throw new InvalidArgumentException(
                        sprintf(
                            'Service "%s" tagged "%s" requires a non-empty "type" attribute.',
                            $serviceId,
                            PreviewContainerRegistry::TAG,
                        ),
                    );
                }

                $types[$type] = true;
            }
        }

        $container
            ->getDefinition(PreviewContainerRegistry::class)
            ->setArgument(0, array_keys($types));
    }
}
