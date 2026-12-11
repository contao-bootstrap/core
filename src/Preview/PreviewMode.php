<?php

declare(strict_types=1);

namespace ContaoBootstrap\Core\Preview;

interface PreviewMode
{
    public function isSchemaEnabled(): bool;

    public function isInteractive(): bool;
}
