<?php

declare(strict_types=1);

namespace ContaoBootstrap\Core\Preview;

use Override;

final class ThemeDefaultPreviewSizeResolver implements PreviewSizeResolver
{
    /** {@inheritDoc} */
    #[Override]
    public function resolve(string $themeDefault, array $availableSizes): string
    {
        return $themeDefault;
    }
}
