<?php declare(strict_types=1);

namespace IuriiS\Blog\Helper;

class Configs
{
    public const DEFAULT_LINK_URL_PATH = 'blog';

    public const DEFAULT_LINK_TITLE = 'Blog';

    public const CONFIG_BLOG_SETTINGS_GENERAL_ENABLE_BLOG = 'blog_settings/general/enable_blog';

    public const CONFIG_BLOG_SETTINGS_VIEW_LINK_TITLE = 'blog_settings/view/link_title';

    public const CONFIG_BLOG_SETTINGS_VIEW_LINK_URL_PATH = 'blog_settings/view/link_url_path';

    public const CONFIG_BLOG_SETTINGS_VIEW_LINK_SHOW_PLACE = 'blog_settings/view/link_show_place';

    public const CONFIG_BLOG_SETTINGS_VIEW_PAGE_ID = 'blog_settings/view/page_id';

    /**
     * @var \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
     */
    protected \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig;

    /**
     * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
     */
    public function __construct(
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
    ) {
        $this->scopeConfig = $scopeConfig;
    }

    /**
     * Check if blog is enabled
     *
     * @return mixed
     */
    public function getEnableBlog(): mixed
    {
        return $this->scopeConfig->getValue(
            self::CONFIG_BLOG_SETTINGS_GENERAL_ENABLE_BLOG,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get link title
     *
     * @return string
     */
    public function getLinkTitle(): string
    {
        $path = (string)$this->scopeConfig->getValue(
            self::CONFIG_BLOG_SETTINGS_VIEW_LINK_TITLE,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );

        return $path ?: self::DEFAULT_LINK_TITLE;
    }

    /**
     * Get link url path
     *
     * @return string
     */
    public function getLinkUrlPath(): string
    {
        $path = (string)$this->scopeConfig->getValue(
            self::CONFIG_BLOG_SETTINGS_VIEW_LINK_URL_PATH,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );

        return $path ?: self::DEFAULT_LINK_URL_PATH;
    }

    /**
     * Get places where should be show blog link
     *
     * @return string
     */
    public function getShowPlaces(): string
    {
        return (string)$this->scopeConfig->getValue(
            self::CONFIG_BLOG_SETTINGS_VIEW_LINK_SHOW_PLACE,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get CMS page ID
     *
     * @return int
     */
    public function getPageId(): int
    {
        return (int)$this->scopeConfig->getValue(
            self::CONFIG_BLOG_SETTINGS_VIEW_PAGE_ID,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }
}
