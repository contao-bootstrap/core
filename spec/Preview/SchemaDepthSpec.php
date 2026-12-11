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

    public function it_counts_the_top_level_container_as_first_level(): void
    {
        // Level 1 is the top level container, which is never entered.
        $this->canEnter()->shouldBe(true);
        $this->enter();
        // Level 2 entered, level 3 may still be a schema.
        $this->canEnter()->shouldBe(true);
        $this->enter();
        // Level 3 entered, level 4 becomes the summary.
        $this->canEnter()->shouldBe(false);
        $this->current()->shouldBe(2);
    }

    public function it_stops_at_max_depth(): void
    {
        $this->beConstructedWith(2);

        $this->canEnter()->shouldBe(true);
        $this->enter();
        $this->canEnter()->shouldBe(false);
    }

    public function it_releases_depth_on_leave(): void
    {
        $this->beConstructedWith(2);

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
