<?php

declare(strict_types=1);

namespace ContaoBootstrap\Core\Preview;

use function in_array;

final class PreviewContainerRegistry
{
    /** @param list<string> $types */
    public function __construct(private readonly array $types)
    {
    }

    public function isContainer(string $type): bool
    {
        return in_array($type, $this->types, true);
    }
}
