<?php

declare(strict_types=1);

namespace spec\ContaoBootstrap\Core\Listener;

use Contao\CoreBundle\Event\LayoutEvent;
use Contao\CoreBundle\Twig\LayoutTemplate;
use Contao\LayoutModel;
use Contao\PageModel;
use ContaoBootstrap\Core\Environment;
use ContaoBootstrap\Core\Listener\HookListener;
use ContaoBootstrap\Core\Message\Command\InitializeLayout;
use PhpSpec\Exception\Example\SkippingException;
use PhpSpec\ObjectBehavior;
use Prophecy\Argument;
use ReflectionClass;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

use function class_exists;

/** @SuppressWarnings(PHPMD.CamelCaseMethodName) */
final class HookListenerSpec extends ObjectBehavior
{
    private Environment $environment;

    public function let(EventDispatcherInterface $eventDispatcher): void
    {
        $this->environment = new Environment($eventDispatcher->getWrappedObject());

        $this->beConstructedWith($eventDispatcher, $this->environment);
    }

    public function it_is_initializable(): void
    {
        $this->shouldHaveType(HookListener::class);
    }

    public function it_initializes_layout_on_layout_event(EventDispatcherInterface $eventDispatcher): void
    {
        $this->skipWithoutLayoutEvent();

        $layout = $this->createModel(LayoutModel::class);

        $eventDispatcher
            ->dispatch(Argument::type(InitializeLayout::class))
            ->shouldBeCalledOnce()
            ->willReturnArgument(0);

        $this->onLayout($this->createLayoutEvent($layout));

        if ($this->environment->layout !== $layout) {
            throw new \RuntimeException('Layout was not assigned to the environment.');
        }
    }

    public function it_skips_layout_event_without_layout(EventDispatcherInterface $eventDispatcher): void
    {
        $this->skipWithoutLayoutEvent();

        $eventDispatcher->dispatch(Argument::any())->shouldNotBeCalled();

        $this->onLayout($this->createLayoutEvent(null));
    }

    /**
     * The LayoutEvent and the LayoutTemplate are available since Contao 5.7.
     */
    private function skipWithoutLayoutEvent(): void
    {
        if (! class_exists(LayoutEvent::class) || ! class_exists(LayoutTemplate::class)) {
            throw new SkippingException('The LayoutEvent requires Contao 5.7 or later.');
        }
    }

    private function createLayoutEvent(LayoutModel|null $layout): LayoutEvent
    {
        $template = new LayoutTemplate('page/layout', static fn () => new Response());

        return new LayoutEvent($template, $this->createModel(PageModel::class), $layout);
    }

    /**
     * @param class-string<T> $className
     *
     * @return T
     *
     * @template T of object
     */
    private function createModel(string $className): object
    {
        return (new ReflectionClass($className))->newInstanceWithoutConstructor();
    }
}
