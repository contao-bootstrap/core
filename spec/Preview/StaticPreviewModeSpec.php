<?php

declare(strict_types=1);

namespace spec\ContaoBootstrap\Core\Preview;

use ContaoBootstrap\Core\Preview\PreviewMode;
use ContaoBootstrap\Core\Preview\StaticPreviewMode;
use PhpSpec\ObjectBehavior;

/** @SuppressWarnings(PHPMD.CamelCaseMethodName) */
final class StaticPreviewModeSpec extends ObjectBehavior
{
    public function it_is_a_preview_mode(): void
    {
        $this->shouldHaveType(StaticPreviewMode::class);
        $this->shouldImplement(PreviewMode::class);
    }

    public function it_enables_schema_but_is_not_interactive(): void
    {
        $this->isSchemaEnabled()->shouldBe(true);
        $this->isInteractive()->shouldBe(false);
    }
}
