<?php

declare(strict_types=1);

namespace spec\ContaoBootstrap\Core\Preview;

use ContaoBootstrap\Core\Preview\PreviewContainerRegistry;
use PhpSpec\ObjectBehavior;

/** @SuppressWarnings(PHPMD.CamelCaseMethodName) */
final class PreviewContainerRegistrySpec extends ObjectBehavior
{
    public function let(): void
    {
        $this->beConstructedWith(['bs_grid_wrapper', 'bs_tab_wrapper']);
    }

    public function it_is_initializable(): void
    {
        $this->shouldHaveType(PreviewContainerRegistry::class);
    }

    public function it_knows_registered_container_types(): void
    {
        $this->isContainer('bs_grid_wrapper')->shouldBe(true);
        $this->isContainer('text')->shouldBe(false);
    }
}
