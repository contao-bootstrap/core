<?php

declare(strict_types=1);

namespace spec\ContaoBootstrap\Core\DependencyInjection;

use ContaoBootstrap\Core\Attribute\AsPreviewContainer;
use ContaoBootstrap\Core\DependencyInjection\Configuration;
use ContaoBootstrap\Core\DependencyInjection\ContaoBootstrapCoreExtension;
use PhpSpec\ObjectBehavior;
use Prophecy\Argument;
use Symfony\Component\DependencyInjection\ChildDefinition;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/** @SuppressWarnings(PHPMD.CamelCaseMethodName) */
final class ContaoBootstrapCoreExtensionSpec extends ObjectBehavior
{
    public function it_is_initializable(): void
    {
        $this->shouldBeAnInstanceOf(ContaoBootstrapCoreExtension::class);
    }

    public function it_has_custom_alias(): void
    {
        $this->getAlias()->shouldBe('contao_bootstrap');
    }

    public function it_creates_configuration(ContainerBuilder $builder): void
    {
        $this->getConfiguration([], $builder)->shouldBeAnInstanceOf(Configuration::class);
    }

    public function it_loads_default_configuration(ContainerBuilder $container): void
    {
        $container->fileExists(Argument::any())->willReturn(true);
        $container->hasParameter(Argument::any())->willReturn(false);
        $container->removeBindings(Argument::cetera());
        $container->setDefinition(Argument::cetera());
        $container->registerAttributeForAutoconfiguration(Argument::cetera());

        $container
            ->setParameter('contao_bootstrap.config', [])
            ->shouldBeCalled();

        $container->setParameter('contao_bootstrap.backend.css', [])->shouldBeCalled();

        $container->setParameter('contao_bootstrap.preview.max_depth', 3)->shouldBeCalled();

        $this->load([], $container);
    }

    public function it_loads_custom_configuration(ContainerBuilder $container): void
    {
        $container->fileExists(Argument::any())->willReturn(true);
        $container->hasParameter(Argument::any())->willReturn(false);
        $container->removeBindings(Argument::cetera());
        $container->setDefinition(Argument::cetera());
        $container->registerAttributeForAutoconfiguration(Argument::cetera());

        $container
            ->setParameter(
                'contao_bootstrap.config',
                [
                    'layout' => [
                        'metapalette' => [
                            '+title' => ['layoutType'],
                        ],
                        'metasubselectpalettes' => [],
                    ],
                ],
            )
            ->shouldBeCalled();

        $container->setParameter('contao_bootstrap.backend.css', ['style.css'])->shouldBeCalled();

        $container->setParameter('contao_bootstrap.preview.max_depth', 3)->shouldBeCalled();

        $this->load(
            [
                'contao_bootstrap' => [
                    'config' => [
                        'layout' => [
                            'metapalette' => [
                                '+title' => ['layoutType'],
                            ],
                            'metasubselectpalettes' => [],
                        ],
                    ],
                    'backend' => [
                        'css' => ['style.css'],
                    ],
                ],
            ],
            $container,
        );
    }

    public function it_registers_preview_container_attribute_for_autoconfiguration(): void
    {
        $container = new ContainerBuilder();
        $this->load([], $container);

        $conditionals = $container->getAutoconfiguredAttributes();
        if (! isset($conditionals[AsPreviewContainer::class])) {
            throw new \RuntimeException('Attribute is not registered for autoconfiguration.');
        }

        $definition = new ChildDefinition('');
        $conditionals[AsPreviewContainer::class]($definition, new AsPreviewContainer('my_type'), new \ReflectionClass(self::class));

        if ($definition->getTag('contao_bootstrap.preview_container') !== [['type' => 'my_type']]) {
            throw new \RuntimeException('Tag was not added.');
        }
    }
}
