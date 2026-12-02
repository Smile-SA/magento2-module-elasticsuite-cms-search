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
use Magento\Store\Model\Store;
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
class Result extends Template
{
    private Collection $pageCollection;

    /**
     * Suggest constructor.
     *
     * @param TemplateContext          $context               Template contexte.
     * @param QueryFactory             $queryFactory          Query factory.
     * @param PageCollectionFactory    $pageCollectionFactory Page collection factory.
     * @param \Magento\Cms\Helper\Page $cmsPage               Cms helper page.
     * @param array                    $data                  Data.
     */
    public function __construct(
        TemplateContext $context,
        private QueryFactory $queryFactory,
        PageCollectionFactory $pageCollectionFactory,
        protected Page $cmsPage,
        array $data = []
    ) {
        parent::__construct($context, $data);

        $this->pageCollection = $this->initPageCollection($pageCollectionFactory);
    }

    /**
     * Prepare layout
     *
     * @return $this
     */
    protected function _prepareLayout()
    {
        $title = $this->getSearchQueryText();
        $this->pageConfig->getTitle()->set((string) $title);
        // add Home breadcrumb
        /** @var \Magento\Theme\Block\Html\Breadcrumbs|false $breadcrumbs */
        $breadcrumbs = $this->getLayout()->getBlock('breadcrumbs');
        if ($breadcrumbs) {
            /** @var Store $store */
            $store = $this->_storeManager->getStore();
            $breadcrumbs->addCrumb(
                'home',
                [
                    'label' => __('Home'),
                    'title' => __('Go to Home Page'),
                    'link' => $store->getBaseUrl(),
                ]
            )->addCrumb(
                'search',
                ['label' => $title, 'title' => $title]
            );
        }

        return parent::_prepareLayout();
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
     * Get search query text
     *
     * @return \Magento\Framework\Phrase
     */
    public function getSearchQueryText()
    {
        return __("Search results for: '%1'", $this->escapeHtml($this->getQueryText()));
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

        $queryText = $this->getQueryText();
        $pageCollection->addSearchFilter($queryText);

        return $pageCollection;
    }
}
