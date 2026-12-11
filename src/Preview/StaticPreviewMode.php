<?php

declare(strict_types=1);

namespace ContaoBootstrap\Core\Preview;

use Override;

final class StaticPreviewMode implements PreviewMode
{
    #[Override]
    public function isSchemaEnabled(): bool
    {
        return true;
    }

    #[Override]
    public function isInteractive(): bool
    {
        return false;
    }
}
