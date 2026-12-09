<?php

declare(strict_types=1);

namespace ContaoBootstrap\Core\Preview;

interface PreviewSizeResolver
{
    /** @param list<string> $availableSizes Theme sizes in order */
    public function resolve(string $themeDefault, array $availableSizes): string;
}
