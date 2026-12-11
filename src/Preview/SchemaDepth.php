<?php

declare(strict_types=1);

namespace ContaoBootstrap\Core\Preview;

use function max;

final class SchemaDepth
{
    private int $current = 0;

    public function __construct(private readonly int $maxDepth = 3)
    {
    }

    public function canEnter(): bool
    {
        // The top level container is rendered by Contao's list and never entered, so it counts as one level.
        return $this->current + 1 < $this->maxDepth;
    }

    public function enter(): void
    {
        $this->current++;
    }

    public function leave(): void
    {
        $this->current = max(0, $this->current - 1);
    }

    public function current(): int
    {
        return $this->current;
    }
}
