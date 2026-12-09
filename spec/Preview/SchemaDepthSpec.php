<?php

declare(strict_types=1);

namespace spec\ContaoBootstrap\Core\Preview;

use ContaoBootstrap\Core\Preview\SchemaDepth;
use PhpSpec\ObjectBehavior;

/** @SuppressWarnings(PHPMD.CamelCaseMethodName) */
final class SchemaDepthSpec extends ObjectBehavior
{
    public function it_is_initializable(): void
    {
        $this->shouldHaveType(SchemaDepth::class);
    }

    public function it_allows_three_levels_by_default(): void
    {
        $this->enter();
        $this->enter();
        $this->enter();

        $this->canEnter()->shouldBe(false);
        $this->current()->shouldBe(3);
    }

    public function it_stops_at_max_depth(): void
    {
        $this->beConstructedWith(2);

        $this->enter();
        $this->canEnter()->shouldBe(true);
        $this->enter();
        $this->canEnter()->shouldBe(false);
    }

    public function it_releases_depth_on_leave(): void
    {
        $this->beConstructedWith(1);

        $this->enter();
        $this->leave();

        $this->current()->shouldBe(0);
        $this->canEnter()->shouldBe(true);
    }

    public function it_does_not_go_below_zero(): void
    {
        $this->leave();

        $this->current()->shouldBe(0);
    }
}
