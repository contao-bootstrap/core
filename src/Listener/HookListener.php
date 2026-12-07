<?php

declare(strict_types=1);

namespace ContaoBootstrap\Core\Listener;

use Contao\CoreBundle\DependencyInjection\Attribute\AsHook;
use Contao\CoreBundle\Event\LayoutEvent;
use Contao\LayoutModel;
use Contao\PageModel;
use ContaoBootstrap\Core\Environment;
use ContaoBootstrap\Core\Message\Command\InitializeEnvironment;
use ContaoBootstrap\Core\Message\Command\InitializeLayout;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

final class HookListener
{
    /**
     * Construct.
     *
     * @param EventDispatcherInterface $eventDispatcher The event dispatcher.
     * @param Environment              $environment     The bootstrap environment.
     *
     * @SuppressWarnings(PHPMD.Superglobals)
     */
    public function __construct(
        private readonly EventDispatcherInterface $eventDispatcher,
        private readonly Environment $environment,
    ) {
    }

    /**
     * Initialize bootstrap at initialize system hook.
     */
    #[AsHook('initializeSystem')]
    public function initializeSystem(): void
    {
        $this->initializeEnvironment();
    }

    /**
     * Initialize bootstrap environment.
     */
    protected function initializeEnvironment(): void
    {
        $event = new InitializeEnvironment($this->environment);
        $this->eventDispatcher->dispatch($event);
    }

    /**
     * Initialize Layout.
     *
     * @param PageModel   $page   Current page.
     * @param LayoutModel $layout Page layout.
     */
    #[AsHook('getPageLayout')]
    public function initializeLayout(PageModel $page, LayoutModel $layout): void
    {
        $environment         = $this->environment;
        $environment->layout = $layout;
        /** @psalm-suppress UndefinedMagicPropertyFetch */
        $environment->enabled = $layout->layoutType === 'bootstrap';

        $event = new InitializeLayout($environment, $layout, $page);
        $this->eventDispatcher->dispatch($event);
    }

    /**
     * Initialize layout for modern layouts.
     *
     * Modern layouts are rendered by the content composition builder which does not trigger the getPageLayout hook.
     * The layout event is dispatched before the slots are rendered, so the environment is initialized in time.
     */
    public function onLayout(LayoutEvent $event): void
    {
        $layout = $event->getLayout();
        if ($layout === null) {
            return;
        }

        $this->initializeLayout($event->getPage(), $layout);
    }
}
