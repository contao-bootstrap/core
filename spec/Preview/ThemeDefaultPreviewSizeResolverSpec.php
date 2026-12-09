<?php

declare(strict_types=1);

namespace spec\ContaoBootstrap\Core\Preview;

use ContaoBootstrap\Core\Preview\PreviewSizeResolver;
use ContaoBootstrap\Core\Preview\ThemeDefaultPreviewSizeResolver;
use PhpSpec\ObjectBehavior;

/** @SuppressWarnings(PHPMD.CamelCaseMethodName) */
final class ThemeDefaultPreviewSizeResolverSpec extends ObjectBehavior
{
    public function it_is_a_preview_size_resolver(): void
    {
        $this->shouldHaveType(ThemeDefaultPreviewSizeResolver::class);
        $this->shouldImplement(PreviewSizeResolver::class);
    }

    public function it_returns_the_theme_default(): void
    {
        $this->resolve('md', ['xs', 'md', 'lg'])->shouldBe('md');
    }
}
