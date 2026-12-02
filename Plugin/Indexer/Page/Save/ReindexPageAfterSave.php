<?php

declare(strict_types=1);

namespace Smile\ElasticsuiteCms\Plugin\Indexer\Page\Save;

use Magento\Cms\Model\ResourceModel\Page;
use Magento\Framework\Indexer\IndexerRegistry;
use Magento\Framework\Model\AbstractModel;
use Magento\Framework\Model\ResourceModel\Db\AbstractDb;
use Smile\ElasticsuiteCms\Model\Page\Indexer\Fulltext;

/**
 * Plugin that proceed cms page reindex in ES after cms page save
 */
class ReindexPageAfterSave
{
    /**
     * ReindexCategoryAfterSave constructor.
     *
     * @param IndexerRegistry $indexerRegistry The indexer registry
     */
    public function __construct(private IndexerRegistry $indexerRegistry)
    {
    }

    /**
     * Reindex cms page's data into search engine after saving the cms page.
     *
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     * @param \Magento\Cms\Model\ResourceModel\Page                $subject The resource model.
     * @param \Magento\Framework\Model\ResourceModel\Db\AbstractDb $result  Result of save() method.
     * @param \Magento\Framework\Model\AbstractModel               $page    The CMS page being reindexed.
     * @return \Magento\Framework\Model\ResourceModel\Db\AbstractDb
     */
    public function afterSave(
        Page $subject,
        AbstractDb $result,
        AbstractModel $page
    ) {
        $isSearchable  = $page->getIsSearchable();
        $wasSearchable = ($page->dataHasChangedFor('is_searchable') && (int) $page->getOrigData('is_searchable') === 1);
        if ($isSearchable || $wasSearchable) {
            $cmsPageIndexer = $this->indexerRegistry->get(Fulltext::INDEXER_ID);
            if (!$cmsPageIndexer->isScheduled()) {
                $cmsPageIndexer->reindexRow($page->getId());
            }
        }

        return $result;
    }
}
