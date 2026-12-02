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

namespace Smile\ElasticsuiteCms\Block\Page;

use Magento\Cms\Helper\Page;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context as TemplateContext;
use Magento\Search\Model\QueryFactory;
use Magento\Search\Model\QueryInterface;
use Smile\ElasticsuiteCms\Helper\Configuration;
use Smile\ElasticsuiteCms\Model\ResourceModel\Page\Fulltext\Collection;
use Smile\ElasticsuiteCms\Model\ResourceModel\Page\Fulltext\CollectionFactory as PageCollectionFactory;

/**
 * Plugin that happend custom fields dedicated to search configuration
 *
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 *
 * @category Smile
 * @package  Smile\ElasticsuiteCms
 * @author   Fanny DECLERCK <fadec@smile.fr>
 */
class Suggest extends Template
{
    /**
     * Name of field to get max results.
     */
    public const MAX_RESULT = 'max_result';

    private Collection $pageCollection;

    /**
     * Suggest constructor.
     *
     * @param TemplateContext          $context               Template contexte.
     * @param QueryFactory             $queryFactory          Query factory.
     * @param PageCollectionFactory    $pageCollectionFactory Page collection factory.
     * @param Configuration            $helper                Configuration helper.
     * @param \Magento\Cms\Helper\Page $cmsPage               Cms helper page.
     * @param array                    $data                  Data.
     */
    public function __construct(
        TemplateContext $context,
        private QueryFactory $queryFactory,
        PageCollectionFactory $pageCollectionFactory,
        private Configuration $helper,
        protected Page $cmsPage,
        array $data = []
    ) {
        parent::__construct($context, $data);

        $this->pageCollection = $this->initPageCollection($pageCollectionFactory);
    }

    /**
     * Returns if block can be display.
     *
     * @return bool
     */
    public function canShowBlock()
    {
        return $this->getResultCount() > 0;
    }

    /**
     * Returns cms page collection.
     *
     * @return \Smile\ElasticsuiteCms\Model\ResourceModel\Page\Fulltext\Collection
     */
    public function getPageCollection()
    {
        return $this->pageCollection;
    }

    /**
     * Returns number of results.
     *
     * @return int
     */
    public function getNumberOfResults()
    {
        return $this->helper->getConfigValue(self::MAX_RESULT);
    }

    /**
     * Returns collection size.
     *
     * @return int|null
     */
    public function getResultCount()
    {
        return $this->getPageCollection()->getSize();
    }

    /**
     * Returns query.
     *
     * @return QueryInterface
     */
    public function getQuery()
    {
        return $this->queryFactory->get();
    }

    /**
     * Returns query text.
     *
     * @return string
     */
    public function getQueryText()
    {
        return $this->getQuery()->getQueryText();
    }

    /**
     * Returns all results url page.
     *
     * @return string
     */
    public function getShowAllUrl()
    {
        return $this->getUrl('elasticsuite_cms/result', ['q' => $this->getQueryText()]);
    }

    /**
     * Returns page url.
     *
     * @param string|null $pageId Page id
     * @return string|null
     */
    public function getPageUrl($pageId)
    {
        return $this->cmsPage->getPageUrl($pageId);
    }

    /**
     * Init cms page collection.
     *
     * @param PageCollectionFactory $collectionFactory Cms page collection.
     * @return mixed
     */
    private function initPageCollection($collectionFactory)
    {
        $pageCollection = $collectionFactory->create();

        $pageCollection->setPageSize($this->getNumberOfResults());

        $queryText = $this->getQueryText();
        $pageCollection->addSearchFilter($queryText);

        return $pageCollection;
    }
}
