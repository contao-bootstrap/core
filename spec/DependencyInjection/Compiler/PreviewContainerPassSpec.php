<?php

declare(strict_types=1);

namespace spec\ContaoBootstrap\Core\DependencyInjection\Compiler;

use ContaoBootstrap\Core\DependencyInjection\Compiler\PreviewContainerPass;
use ContaoBootstrap\Core\Preview\PreviewContainerRegistry;
use PhpSpec\ObjectBehavior;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Exception\InvalidArgumentException;

/** @SuppressWarnings(PHPMD.CamelCaseMethodName) */
final class PreviewContainerPassSpec extends ObjectBehavior
{
    public function it_is_initializable(): void
    {
        $this->shouldHaveType(PreviewContainerPass::class);
    }

    public function it_sets_unique_types_as_registry_argument(): void
    {
        $container = $this->container();
        $container->setDefinition('a', (new Definition())->addTag(PreviewContainerRegistry::TAG, ['type' => 'one']));
        $container->setDefinition('b', (new Definition())
            ->addTag(PreviewContainerRegistry::TAG, ['type' => 'two'])
            ->addTag(PreviewContainerRegistry::TAG, ['type' => 'one']));

        $this->process($container);

        if ($container->getDefinition(PreviewContainerRegistry::class)->getArgument(0) !== ['one', 'two']) {
            throw new \RuntimeException('Unexpected types');
        }
    }

    public function it_throws_if_type_is_missing(): void
    {
        $container = $this->container();
        $container->setDefinition('a', (new Definition())->addTag(PreviewContainerRegistry::TAG));

        $this->shouldThrow(InvalidArgumentException::class)->during('process', [$container]);
    }

    public function it_throws_if_type_is_empty(): void
    {
        $container = $this->container();
        $container->setDefinition('a', (new Definition())->addTag(PreviewContainerRegistry::TAG, ['type' => '']));

        $this->shouldThrow(InvalidArgumentException::class)->during('process', [$container]);
    }

    private function container(): ContainerBuilder
    {
        $container = new ContainerBuilder();
        $container->setDefinition(PreviewContainerRegistry::class, new Definition(PreviewContainerRegistry::class, [[]]));

        return $container;
    }
}
