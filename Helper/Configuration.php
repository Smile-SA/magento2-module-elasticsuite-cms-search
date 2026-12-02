<?php

declare(strict_types=1);

namespace Smile\ElasticsuiteCms\Helper;

use Smile\ElasticsuiteCore\Helper\AbstractConfiguration;

/**
 * Smile_ElasticsuiteCore search engine configuration default implementation.
 */
class Configuration extends AbstractConfiguration
{
    /**
     * Location of Elasticsuite cms page settings configuration.
     */
    public const CONFIG_XML_PREFIX = 'smile_elasticsuite_cms/cms_settings';

    /**
     * Retrieve a configuration value by its key
     *
     * @param string $key The configuration key
     * @return mixed
     */
    public function getConfigValue($key)
    {
        return $this->scopeConfig->getValue(self::CONFIG_XML_PREFIX . "/" . $key);
    }
}
