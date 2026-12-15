<?php

declare(strict_types=1);

namespace spec\ContaoBootstrap\Core\View\Twig;

use Contao\ContentModel;
use Contao\Controller;
use Contao\Model;
use Contao\CoreBundle\Fragment\Reference\ContentElementReference;
use Contao\CoreBundle\Framework\Adapter;
use Contao\CoreBundle\Framework\ContaoFramework;
use Contao\CoreBundle\Twig\Runtime\FragmentRuntime;
use ContaoBootstrap\Core\Preview\PreviewContainerRegistry;
use ContaoBootstrap\Core\Preview\SchemaDepth;
use ContaoBootstrap\Core\View\Twig\PreviewRuntime;
use PhpSpec\ObjectBehavior;
use Prophecy\Argument;
use ReflectionClass;
use ReflectionProperty;
use RuntimeException;
use Symfony\Contracts\Translation\TranslatorInterface;
use Twig\Environment;

/** @SuppressWarnings(PHPMD.CamelCaseMethodName) */
final class PreviewRuntimeSpec extends ObjectBehavior
{
    private SchemaDepth $depth;

    /** @var list<ContentElementReference> */
    private array $rendered = [];

    private bool $failOnRender = false;

    public function let(
        ContaoFramework $framework,
        TranslatorInterface $translator,
        Environment $twig,
    ): void {
        $this->rendered     = [];
        $this->failOnRender = false;

        // Adapter proxies static Controller calls via __call, so replace it with a recording stub.
        $spec       = $this;
        $controller = new class ($spec) extends Adapter {
            public function __construct(private readonly object $spec)
            {
            }

            public function __call(string $name, array $arguments): mixed
            {
                return $this->spec->render($arguments[0]);
            }
        };

        $framework->getAdapter(Controller::class)->willReturn($controller);
        $translator->trans(Argument::cetera())->willReturnArgument(0);

        $this->depth = new SchemaDepth(2);

        $this->beConstructedWith(
            new FragmentRuntime($framework->getWrappedObject()),
            new PreviewContainerRegistry(['bs_grid_wrapper']),
            $this->depth,
            $translator,
            $twig,
        );
    }

    /** @internal Used by the controller stub */
    public function render(ContentElementReference $fragment): string
    {
        if ($this->failOnRender) {
            throw new RuntimeException('fail');
        }

        $this->rendered[] = $fragment;

        return '<div>grid</div>';
    }

    public function it_is_initializable(): void
    {
        $this->shouldHaveType(PreviewRuntime::class);
    }

    public function it_renders_container_children_recursively(): void
    {
        $fragment = $this->fragment('bs_grid_wrapper');

        $this->renderChild($fragment)->shouldBe('<div>grid</div>');

        if ($this->rendered !== [$fragment]) {
            throw new RuntimeException('Container was not rendered via the fragment runtime');
        }
    }

    public function it_releases_depth_after_exception(): void
    {
        $fragment           = $this->fragment('bs_grid_wrapper');
        $this->failOnRender = true;

        $this->shouldThrow(RuntimeException::class)->during('renderChild', [$fragment]);

        if ($this->depth->current() !== 0) {
            throw new RuntimeException('Depth was not released');
        }
    }

    public function it_renders_the_backend_preview_of_non_containers(Environment $twig): void
    {
        $fragment = $this->fragment('text', ['headline' => serialize(['value' => 'Über mich', 'unit' => 'h2'])]);

        $twig->render(
            '@Contao/backend/bs_preview_leaf.html.twig',
            [
                'type' => 'text',
                'container' => false,
                'label' => 'CTE.text.0',
                'headline' => 'Über mich',
                'childCount' => 0,
                'content' => '<div>grid</div>',
            ],
        )->shouldBeCalled()->willReturn('element');

        $this->renderChild($fragment)->shouldBe('element');

        if ($this->rendered !== [$fragment]) {
            throw new RuntimeException('Element was not rendered via the fragment runtime');
        }
    }

    public function it_renders_non_containers_regardless_of_the_depth(Environment $twig): void
    {
        $this->depth->enter();
        $this->depth->enter();

        $fragment = $this->fragment('text');

        $twig->render('@Contao/backend/bs_preview_leaf.html.twig', Argument::withEntry('container', false))
            ->shouldBeCalled()
            ->willReturn('element');

        $this->renderChild($fragment)->shouldBe('element');

        if ($this->depth->current() !== 2) {
            throw new RuntimeException('Depth was changed by an element');
        }
    }

    public function it_falls_back_to_name_when_headline_is_empty(
        TranslatorInterface $translator,
        Environment $twig,
    ): void {
        $this->depth->enter();
        $this->depth->enter();

        $fragment = $this->fragment('bs_grid_wrapper', ['name' => 'Intro']);

        $translator->trans('CTE.bs_grid_wrapper.0', [], 'contao_default')->willReturn('Grid');
        $twig->render(
            '@Contao/backend/bs_preview_leaf.html.twig',
            [
                'type' => 'bs_grid_wrapper',
                'label' => 'Grid',
                'headline' => 'Intro',
                'childCount' => 0,
                'container' => true,
                'content' => null,
            ],
        )->shouldBeCalled()->willReturn('leaf');

        $this->renderChild($fragment)->shouldBe('leaf');
        $this->assertNothingRendered();
    }

    public function it_renders_summary_when_depth_exceeded(
        TranslatorInterface $translator,
        Environment $twig,
    ): void {
        $this->depth->enter();
        $this->depth->enter();

        $child    = $this->fragment('text');
        $fragment = $this->fragment('bs_grid_wrapper');
        $fragment->setNestedFragments([$child, $child]);

        $translator->trans('CTE.bs_grid_wrapper.0', [], 'contao_default')->willReturn('Grid');
        $twig->render(
            '@Contao/backend/bs_preview_leaf.html.twig',
            [
                'type' => 'bs_grid_wrapper',
                'label' => 'Grid',
                'headline' => '',
                'childCount' => 2,
                'container' => true,
                'content' => null,
            ],
        )->shouldBeCalled()->willReturn('summary');

        $this->renderChild($fragment)->shouldBe('summary');
        $this->assertNothingRendered();
    }

    public function it_guards_depth_for_containers_without_inlined_model(Environment $twig, TranslatorInterface $translator): void
    {
        $fragment = $this->fragment('bs_grid_wrapper', [], false);

        $this->renderChild($fragment)->shouldBe('<div>grid</div>');

        if ($this->depth->current() !== 0) {
            throw new RuntimeException('Depth was not released');
        }

        $this->depth->enter();
        $this->depth->enter();
        $this->rendered = [];

        $translator->trans('CTE.bs_grid_wrapper.0', [], 'contao_default')->willReturn('Grid');
        $twig->render(
            '@Contao/backend/bs_preview_leaf.html.twig',
            [
                'type' => 'bs_grid_wrapper',
                'label' => 'Grid',
                'headline' => '',
                'childCount' => 0,
                'container' => true,
                'content' => null,
            ],
        )->shouldBeCalled()->willReturn('summary');

        $this->renderChild($fragment)->shouldBe('summary');
        $this->assertNothingRendered();
    }

    private function assertNothingRendered(): void
    {
        if ($this->rendered !== []) {
            throw new RuntimeException('Fragment was rendered although depth was exceeded or element is a leaf');
        }
    }

    /** @param array<string,mixed> $data */
    private function fragment(string $type, array $data = [], bool $inline = true): ContentElementReference
    {
        // The model constructor needs the Contao framework, so bypass it and fill the data directly.
        $reflection = new ReflectionClass(ContentModel::class);
        $model      = $reflection->newInstanceWithoutConstructor();
        $property   = new ReflectionProperty(Model::class, 'arrData');
        $property->setValue($model, ['id' => 1, 'type' => $type] + $data);

        return new ContentElementReference($model, 'main', [], $inline);
    }
}
