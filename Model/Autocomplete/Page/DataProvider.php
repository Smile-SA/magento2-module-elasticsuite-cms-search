<?php

/**
 * DISCLAIMER
 *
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

namespace Smile\ElasticsuiteCms\Model\Autocomplete\Page;

use Magento\Framework\Event\ManagerInterface as EventManager;
use Magento\Search\Model\Autocomplete\DataProviderInterface;
use Magento\Search\Model\Autocomplete\ItemFactory;
use Magento\Search\Model\QueryFactory;
use Magento\Store\Model\Store;
use Magento\Store\Model\StoreManagerInterface;
use Smile\ElasticsuiteCms\Model\ResourceModel\Page\Fulltext\CollectionFactory as CmsCollectionFactory;
use Smile\ElasticsuiteCore\Helper\Autocomplete as ConfigurationHelper;
use Smile\ElasticsuiteCore\Model\Autocomplete\Terms\DataProvider as TermDataProvider;

/**
 * Catalog product autocomplete data provider.
 *
 * @category Smile
 * @package  Smile\ElasticsuiteCms
 * @author   Fanny DECLERCK <fadec@smile.fr>
 */
class DataProvider implements DataProviderInterface
{
    /**
     * Autocomplete type
     */
    public const AUTOCOMPLETE_TYPE = "cms_page";

    /**
     * Autocomplete result item factory
     */
    protected ItemFactory $itemFactory;

    /**
     * Query factory
     */
    protected QueryFactory $queryFactory;

    /**
     * Store manager
     */
    protected StoreManagerInterface $storeManager;

    /**
     * @var string Autocomplete result type
     */
    private string $type;

    /**
     * Constructor.
     *
     * @param ItemFactory           $itemFactory          Suggest item factory.
     * @param QueryFactory          $queryFactory         Search query factory.
     * @param TermDataProvider      $termDataProvider     Search terms suggester.
     * @param CmsCollectionFactory  $cmsCollectionFactory Cms collection factory.
     * @param ConfigurationHelper   $configurationHelper  Autocomplete configuration helper.
     * @param StoreManagerInterface $storeManager         Store manager.
     * @param EventManager          $eventManager         Event dispatcher
     * @param string                $type                 Autocomplete provider type.
     */
    public function __construct(
        ItemFactory $itemFactory,
        QueryFactory $queryFactory,
        protected TermDataProvider $termDataProvider,
        protected CmsCollectionFactory $cmsCollectionFactory,
        protected ConfigurationHelper $configurationHelper,
        StoreManagerInterface $storeManager,
        protected EventManager $eventManager,
        $type = self::AUTOCOMPLETE_TYPE
    ) {
        $this->itemFactory          = $itemFactory;
        $this->queryFactory         = $queryFactory;
        $this->type                 = $type;
        $this->storeManager         = $storeManager;
    }

    /**
     * Get the autocomplete type.
     *
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * @inheritdoc
     */
    public function getItems()
    {
        $result = [];
        if ($this->configurationHelper->isEnabled($this->getType())) {
            $pageCollection = $this->getCmsPageCollection();
            /** @var Store $store */
            $store = $this->storeManager->getStore();
            foreach ($pageCollection as $page) {
                $item = $this->itemFactory->create(
                    [
                        'title' => $page->getTitle(),
                        'url'   => $store->getBaseUrl() . $page->getIdentifier(),
                        'type'  => $this->getType(),
                    ]
                );

                $this->eventManager->dispatch(
                    'smile_elasticsuite_cms_search_autocomplete_page_item',
                    ['page' => $page, 'item' => $item]
                );

                $result[] = $item;
            }
        }

        return $result;
    }

    /**
     * Suggested pages collection.
     *
     * @return \Smile\ElasticsuiteCms\Model\ResourceModel\Page\Fulltext\Collection
     */
    private function getCmsPageCollection()
    {
        $pageCollection = $this->cmsCollectionFactory->create();
        
        $pageCollection->setPageSize($this->getResultsPageSize());
        
        $queryText = $this->queryFactory->get()->getQueryText();
        $pageCollection->addSearchFilter($queryText);

        return $pageCollection;
    }

    /**
     * Retrieve number of pages to display in autocomplete results
     *
     * @return int
     */
    private function getResultsPageSize()
    {
        return $this->configurationHelper->getMaxSize($this->getType());
    }
}
