<?php

declare(strict_types=1);

namespace ContaoBootstrap\Core\View\Twig;

use Override;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

final class PreviewExtension extends AbstractExtension
{
    /** {@inheritDoc} */
    #[Override]
    public function getFunctions(): array
    {
        return [
            new TwigFunction(
                'bs_preview_child',
                [PreviewRuntime::class, 'renderChild'],
                ['is_safe' => ['html']],
            ),
        ];
    }
}
