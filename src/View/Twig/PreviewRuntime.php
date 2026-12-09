<?php

declare(strict_types=1);

namespace ContaoBootstrap\Core\View\Twig;

use Contao\ContentModel;
use Contao\CoreBundle\Fragment\Reference\ContentElementReference;
use Contao\CoreBundle\Twig\Runtime\FragmentRuntime;
use ContaoBootstrap\Core\Preview\PreviewContainerRegistry;
use ContaoBootstrap\Core\Preview\SchemaDepth;
use Symfony\Contracts\Translation\TranslatorInterface;
use Twig\Environment;
use Twig\Extension\RuntimeExtensionInterface;

use function count;
use function is_array;
use function is_string;
use function unserialize;

final class PreviewRuntime implements RuntimeExtensionInterface
{
    private const string LEAF_TEMPLATE = '@Contao/twig/backend/bs_preview_leaf.html.twig';

    public function __construct(
        private readonly FragmentRuntime $fragmentRuntime,
        private readonly PreviewContainerRegistry $containers,
        private readonly SchemaDepth $depth,
        private readonly TranslatorInterface $translator,
        private readonly Environment $twig,
    ) {
    }

    public function renderChild(ContentElementReference $fragment): string
    {
        $model = $fragment->getContentModel();

        // Without a loaded model no type information is available, so render the element as usual.
        if (! $model instanceof ContentModel) {
            return $this->fragmentRuntime->renderContent($fragment);
        }

        $row         = $model->row();
        $type        = (string) ($row['type'] ?? '');
        $isContainer = $this->containers->isContainer($type);

        if ($isContainer && $this->depth->canEnter()) {
            $this->depth->enter();

            try {
                return $this->fragmentRuntime->renderContent($fragment);
            } finally {
                $this->depth->leave();
            }
        }

        $nested = $fragment->attributes['nestedFragments'] ?? [];

        return $this->twig->render(
            self::LEAF_TEMPLATE,
            [
                'type' => $type,
                'label' => $this->translator->trans('CTE.' . $type . '.0', [], 'contao_default'),
                'headline' => $this->headline($row),
                'childCount' => is_array($nested) ? count($nested) : 0,
                'summary' => $isContainer,
            ],
        );
    }

    /** @param array<string, mixed> $row */
    private function headline(array $row): string
    {
        $headline = $row['headline'] ?? null;

        if (is_string($headline) && $headline !== '') {
            $headline = unserialize($headline, ['allowed_classes' => false]);
        }

        if (is_array($headline) && is_string($headline['value'] ?? null) && $headline['value'] !== '') {
            return $headline['value'];
        }

        $name = $row['name'] ?? null;

        return is_string($name) ? $name : '';
    }
}
