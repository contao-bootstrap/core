<?php

declare(strict_types=1);

namespace ContaoBootstrap\Core\Listener\Dca;

use BadMethodCallException;
use Contao\BackendUser;
use Contao\Controller;
use Contao\CoreBundle\Framework\Adapter;
use Contao\CoreBundle\Framework\ContaoFramework;
use Contao\Database;
use Contao\DataContainer;
use Contao\Input;
use Doctrine\DBAL\Connection;
use Netzmacht\Contao\Toolkit\Dca\DcaManager;
use Netzmacht\Contao\Toolkit\Dca\Listener\AbstractListener;
use Override;
use Symfony\Contracts\Translation\TranslatorInterface;

use function array_key_exists;
use function array_map;
use function array_merge;
use function array_unique;
use function assert;
use function implode;

final class ModuleDcaListener extends AbstractListener
{
    /** @param Adapter<Input> $inputAdapter */
    public function __construct(
        DcaManager $dcaManager,
        private readonly TranslatorInterface $translator,
        private readonly Connection $connection,
        private readonly ContaoFramework $framework,
        private readonly Adapter $inputAdapter,
    ) {
        parent::__construct($dcaManager);
    }

    #[Override]
    public static function getName(): string
    {
        return 'tl_module';
    }

    /**
     * Get all templates. A templatePrefix can be defined using eval.templatePrefix.
     *
     * @param DataContainer $dataContainer The data container driver.
     *
     * @return array<string>
     *
     * @SuppressWarnings(PHPMD.Superglobals)
     */
    public function getTemplates(DataContainer $dataContainer): array
    {
        $config = [];
        $prefix = '';

        $field      = $dataContainer->field;
        $table      = $dataContainer->table;
        $definition = $this->getDefinition($table);

        if ($definition->has(['fields', $field, 'eval'])) {
            $config = $definition->get(['fields', $field, 'eval']);
        }

        if (array_key_exists('templatePrefix', $config)) {
            $prefix = $config['templatePrefix'];
        }

        return Controller::getTemplateGroup($prefix);
    }

    /**
     * Generate the page picker.
     *
     * The page picker relied on the contao_backend_page route which does not exist since Contao 5.0.
     *
     * @deprecated Deprecated since 3.2 and will be removed in 4.0. Use the native DCA picker via
     *             'eval' => ['dcaPicker' => true] instead.
     *
     * @param DataContainer $dataContainer The data container driver.
     *
     * @throws BadMethodCallException Always as the page picker is not supported anymore.
     *
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function pagePicker(DataContainer $dataContainer): string
    {
        throw new BadMethodCallException(
            'The page picker is not supported anymore. Use the native DCA picker via '
            . '\'eval\' => [\'dcaPicker\' => true] instead.',
        );
    }

    /**
     * Get all articles and return them as array.
     *
     * @return array<string,array<string|int,string>>
     *
     * @SuppressWarnings(PHPMD.Superglobals)
     */
    public function getAllArticles(): array
    {
        $user = BackendUser::getInstance();
        assert($user instanceof BackendUser);

        $pids     = [];
        $articles = [];

        // Limit pages to the user's pagemounts
        if ($user->isAdmin) {
            $result = $this->connection->executeQuery(
                'SELECT a.id, a.pid, a.title, a.inColumn, p.title AS parent FROM tl_article a
                LEFT JOIN tl_page p ON p.id=a.pid ORDER BY parent, a.sorting',
            );
        } else {
            foreach ($user->pagemounts as $id) {
                $pids[] = $id;
                $pids   = array_merge(
                    $pids,
                    $this->framework->createInstance(Database::class)->getChildRecords($id, 'tl_page'),
                );
            }

            if ($pids === []) {
                return $articles;
            }

            $pids = implode(',', array_map('intval', array_unique($pids)));

            $result = $this->connection->executeQuery(
                'SELECT a.id, a.pid, a.title, a.inColumn, p.title AS parent
                FROM tl_article a LEFT JOIN tl_page p ON p.id=a.pid WHERE a.pid IN(' . $pids . ')
                ORDER BY parent, a.sorting',
            );
        }

        // Edit the result
        if ($result->rowCount()) {
            Controller::loadLanguageFile('tl_article');

            while ($row = $result->fetchAssociative()) {
                $transKey    = 'tl_article.' . $row['inColumn'];
                $translation = $this->translator->trans($transKey);
                $key         = $row['parent'] . ' (ID ' . $row['pid'] . ')';

                $articles[$key][$row['id']] = $row['title']
                    . ' ('
                    . ($translation === $transKey ? $row['inColumn'] : $translation)
                    . ', ID '
                    . $row['id']
                    . ')';
            }
        }

        return $articles;
    }

    /**
     * Get all modules prepared for select wizard.
     *
     * @return array<string,array<int|string,string>>
     */
    public function getAllModules(): array
    {
        $modules = [];
        $query   = 'SELECT m.id, m.name, t.name AS theme FROM tl_module m LEFT JOIN tl_theme t ON m.pid=t.id';

        if ($this->inputAdapter->get('table') === 'tl_module' && $this->inputAdapter->get('act') === 'edit') {
            $query .= ' WHERE m.id != :id';
        }

        $query .= ' ORDER BY t.name, m.name';
        $result = $this->connection->executeQuery($query, ['id' => $this->inputAdapter->get('id')]);

        while ($row = $result->fetchAssociative()) {
            $modules[$row['theme']][$row['id']] = $row['name'] . ' (ID ' . $row['id'] . ')';
        }

        return $modules;
    }
}
