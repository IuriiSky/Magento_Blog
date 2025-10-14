<?php declare(strict_types=1);

namespace IuriiS\Blog\Plugin\Cms;

class PageRepositoryPlugin
{
    /**
     * @var \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
     */
    private \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig;

    /**
     * @var \Magento\Config\Model\ResourceModel\Config $configResource
     */
    private \Magento\Config\Model\ResourceModel\Config $configResource;

    /**
     * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
     * @param \Magento\Config\Model\ResourceModel\Config $configResource
     */
    public function __construct(
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Config\Model\ResourceModel\Config $configResource
    ) {
        $this->scopeConfig = $scopeConfig;
        $this->configResource = $configResource;
    }

    /**
     * After save plugin
     */
    public function afterSave(
        \Magento\Cms\Model\PageRepository $subject,
        \Magento\Cms\Api\Data\PageInterface $result,
        \Magento\Cms\Api\Data\PageInterface $page
    ): \Magento\Cms\Api\Data\PageInterface {

        $pageId = $page->getId();

        $storeIds = $page->getStoreId();

        foreach ($storeIds as $storeId) {
            $configPageId = $this->scopeConfig->getValue(
                \IuriiS\Blog\Helper\Configs::CONFIG_BLOG_SETTINGS_VIEW_PAGE_ID,
                \Magento\Store\Model\ScopeInterface::SCOPE_STORES,
                $storeId
            );

            if ($pageId === $configPageId) {
                $this->configResource->saveConfig(
                    \IuriiS\Blog\Helper\Configs::CONFIG_BLOG_SETTINGS_VIEW_LINK_TITLE,
                    $page->getTitle(),
                    \Magento\Store\Model\ScopeInterface::SCOPE_STORES,
                    $storeId
                );

                $this->configResource->saveConfig(
                    \IuriiS\Blog\Helper\Configs::CONFIG_BLOG_SETTINGS_VIEW_LINK_URL_PATH,
                    $pageIdentifier = $page->getIdentifier(),
                    \Magento\Store\Model\ScopeInterface::SCOPE_STORES,
                    $storeId
                );
            }
        }

        return $result;
    }
}
