<?php

declare(strict_types=1);

namespace Smile\ElasticsuiteCms\Controller\Result;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\View\Result\PageFactory;

/**
 * Cms page results.
 *
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 */
class Index extends Action implements HttpGetActionInterface
{
    /**
     * Page Factory
     */
    protected PageFactory $resultPageFactory;

    /**
     * PHP Constructor
     *
     * @param \Magento\Framework\App\Action\Context      $context     Action context
     * @param \Magento\Framework\View\Result\PageFactory $pageFactory Page Factory
     * @return Index
     */
    public function __construct(
        Context $context,
        PageFactory $pageFactory
    ) {
        parent::__construct($context);

        $this->resultPageFactory = $pageFactory;
    }

    /**
     * Execute the action
     *
     * @return \Magento\Framework\View\Result\Page
     */
    public function execute()
    {
        $resultPage = $this->resultPageFactory->create();

        return $resultPage;
    }
}
