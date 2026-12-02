<?php

/**
 * DISCLAIMER
 * Do not edit or add to this file if you wish to upgrade Smile Elastic Suite to newer
 * versions in the future.
 *
 * @category  Smile
 * @package   Smile\ElasticsuiteCms
 * @author    Fanny DECLERCK <fadec@smile.fr>
 * @copyright 2016 Smile
 * @license   Open Software License ("OSL") v. 3.0
 */

declare(strict_types=1);

namespace Smile\ElasticsuiteCms\Model\Page\Indexer\Fulltext\Action;

use InvalidArgumentException;
use LogicException;
use Magento\Cms\Model\Template\FilterProvider;
use Magento\Framework\App\Area;
use Magento\Framework\App\AreaList;
use Magento\Framework\Filter\RemoveTags;
use Smile\ElasticsuiteCms\Model\ResourceModel\Page\Indexer\Fulltext\Action\Full as ResourceModel;

/**
 * ElasticSearch CMS Pages full indexer
 *
 * @category Smile
 * @package  Smile\ElasticsuiteCms
 * @author   Fanny DECLERCK <fadec@smile.fr>
 */
class Full
{
    /**
     * Constructor.
     *
     * @param ResourceModel  $resourceModel  Indexer resource model.
     * @param FilterProvider $filterProvider Model template filter provider.
     * @param AreaList       $areaList       Area List
     * @param RemoveTags     $stripTags      HTML Tags remover
     */
    public function __construct(
        private ResourceModel $resourceModel,
        private FilterProvider $filterProvider,
        private AreaList $areaList,
        private RemoveTags $stripTags
    ) {
    }

    /**
     * Get data for a list of cms in a store id.
     *
     * @param int    $storeId    Store id.
     * @param int[]|null $cmsPageIds List of cms page ids.
     * @return \Traversable
     */
    public function rebuildStoreIndex($storeId, $cmsPageIds = null)
    {
        $lastCmsPageId = 0;

        try {
            $this->areaList->getArea(Area::AREA_FRONTEND)->load(Area::PART_DESIGN);
        // phpcs:ignore Magento2.CodeAnalysis.EmptyBlock.DetectedCatch
        } catch (InvalidArgumentException | LogicException $exception) {
            // Can occur especially when magento sample data are triggering a full reindex.
        }

        do {
            $cmsPages = $this->getSearchableCmsPage($storeId, $cmsPageIds, $lastCmsPageId);
            foreach ($cmsPages as $pageData) {
                $pageData = $this->processPageData($pageData);
                $lastCmsPageId = (int) $pageData['page_id'];
                yield $lastCmsPageId => $pageData;
            }
        } while (!empty($cmsPages));
    }

    /**
     * Load a bulk of cms page data.
     *
     * @param int     $storeId    Store id.
     * @param int[]|null $cmsPageIds Cms page ids filter.
     * @param int $fromId     Load product with id greater than.
     * @param int $limit      Number of product to get loaded.
     * @return array
     */
    private function getSearchableCmsPage($storeId, $cmsPageIds = null, $fromId = 0, $limit = 100)
    {
        return $this->resourceModel->getSearchableCmsPage($storeId, $cmsPageIds, $fromId, $limit);
    }

    /**
     * Parse template processor cms page content
     *
     * @param array $pageData Cms page data.
     * @return array
     */
    private function processPageData($pageData)
    {
        if (isset($pageData['content'])) {
            $content = html_entity_decode($this->filterProvider->getPageFilter()->filter($pageData['content']));
            $content = $this->stripTags->filter($content);
            $content = preg_replace('/\s\s+/', ' ', $content);
            $pageData['content'] = $content;
        }

        return $pageData;
    }
}
