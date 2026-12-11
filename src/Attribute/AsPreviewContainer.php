<?php

declare(strict_types=1);

namespace ContaoBootstrap\Core\Attribute;

use Attribute;

/**
 * Marks a content element controller as preview container, so its nested elements are rendered in the backend preview.
 *
 * The attribute is turned into a "contao_bootstrap.preview_container" tag by autoconfiguration. The type is the
 * content element type and is required. Tagging the service manually remains a supported alternative.
 */
#[Attribute(Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE)]
final class AsPreviewContainer
{
    public function __construct(public readonly string $type)
    {
    }
}
