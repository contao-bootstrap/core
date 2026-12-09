<?php

declare(strict_types=1);

namespace spec\ContaoBootstrap\Core\View\Twig;

use ContaoBootstrap\Core\View\Twig\PreviewExtension;
use PhpSpec\ObjectBehavior;
use Twig\TwigFunction;

/** @SuppressWarnings(PHPMD.CamelCaseMethodName) */
final class PreviewExtensionSpec extends ObjectBehavior
{
    public function it_is_initializable(): void
    {
        $this->shouldHaveType(PreviewExtension::class);
    }

    public function it_registers_the_preview_child_function(): void
    {
        $functions = $this->getFunctions();
        $functions->shouldHaveCount(1);
        $functions[0]->shouldBeAnInstanceOf(TwigFunction::class);
        $functions[0]->getName()->shouldBe('bs_preview_child');
        $functions[0]->getSafe(new \Twig\Node\Node())->shouldBe(['html']);
    }
}
