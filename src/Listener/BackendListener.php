<?php

declare(strict_types=1);

namespace ContaoBootstrap\Core\Listener;

use Contao\CoreBundle\Routing\ScopeMatcher;
use Netzmacht\Contao\Toolkit\View\Assets\AssetsManager;
use Symfony\Component\HttpKernel\Event\RequestEvent;

final class BackendListener
{
    /** @param list<string> $styles */
    public function __construct(
        private readonly AssetsManager $assets,
        private readonly ScopeMatcher $scopeMatcher,
        private readonly array $styles,
    ) {
    }

    public function __invoke(RequestEvent $event): void
    {
        $request = $event->getRequest();
        if (! $this->scopeMatcher->isBackendRequest($request)) {
            return;
        }

        $this->assets->addStylesheets($this->styles);
    }
}
