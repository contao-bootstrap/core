<?php

declare(strict_types=1);

namespace ContaoBootstrap\Core\Preview;

use function in_array;

/**
 * Knows the content element types which contain nested elements.
 *
 * Register a type by adding the #[AsPreviewContainer('my_wrapper_type')] attribute to the service class (requires
 * autoconfigure), or by tagging its service (YAML cannot import the constant, so use the literal name):
 *   tags: [{ name: contao_bootstrap.preview_container, type: my_wrapper_type }]
 * The attribute "type" is required and may be given by multiple tags per service.
 */
final class PreviewContainerRegistry
{
    public const string TAG = 'contao_bootstrap.preview_container';

    /** @param list<string> $types */
    public function __construct(private readonly array $types)
    {
    }

    public function isContainer(string $type): bool
    {
        return in_array($type, $this->types, true);
    }
}
