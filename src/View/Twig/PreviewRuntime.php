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
use function strlen;
use function substr;
use function unserialize;

final class PreviewRuntime implements RuntimeExtensionInterface
{
    private const string LEAF_TEMPLATE = '@Contao/backend/bs_preview_leaf.html.twig';

    private const string ELEMENT_TEMPLATE = '@Contao/backend/bs_preview_element.html.twig';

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

        // Without an inlined model only the type from the fragment controller is known.
        $row          = $model instanceof ContentModel ? $model->row() : [];
        $prefixLength = strlen(ContentElementReference::TAG_NAME) + 1;
        $type         = (string) ($row['type'] ?? substr($fragment->controller, $prefixLength));
        $isContainer  = $this->containers->isContainer($type);

        if ($isContainer && $this->depth->canEnter()) {
            $this->depth->enter();

            try {
                return $this->fragmentRuntime->renderContent($fragment);
            } finally {
                $this->depth->leave();
            }
        }

        // Other elements are shown with their real backend preview. Containers beyond the depth are summarized.
        if (! $isContainer) {
            return $this->twig->render(
                self::ELEMENT_TEMPLATE,
                ['type' => $type, 'content' => $this->fragmentRuntime->renderContent($fragment)],
            );
        }

        $nested = $fragment->attributes['nestedFragments'] ?? [];

        return $this->twig->render(
            self::LEAF_TEMPLATE,
            [
                'type' => $type,
                'label' => $this->translator->trans('CTE.' . $type . '.0', [], 'contao_default'),
                'headline' => $this->headline($row),
                'childCount' => is_array($nested) ? count($nested) : 0,
                'summary' => true,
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
