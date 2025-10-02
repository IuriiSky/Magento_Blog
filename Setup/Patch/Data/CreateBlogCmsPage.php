<?php declare(strict_types=1);

namespace IuriiS\Blog\Setup\Patch\Data;

class CreateBlogCmsPage implements \Magento\Framework\Setup\Patch\DataPatchInterface
{
    private const PAGE_TITTLE = 'Blog';

    private const PAGE_IDENTIFIER = 'blog';

    /**
     * @var \Magento\Framework\Setup\ModuleDataSetupInterface $moduleDataSetup
     */
    private \Magento\Framework\Setup\ModuleDataSetupInterface $moduleDataSetup;

    /**
     * @var \Magento\Cms\Model\PageFactory $pageFactory
     */
    protected \Magento\Cms\Model\PageFactory $pageFactory;

    /**
     * @var \Magento\Cms\Model\ResourceModel\Page $pageResource
     */
    protected \Magento\Cms\Model\ResourceModel\Page $pageResource;

    /**
     * @var \Magento\Config\Model\ResourceModel\Config $configResource
     */
    private \Magento\Config\Model\ResourceModel\Config $configResource;

    /**
     * @param \Magento\Framework\Setup\ModuleDataSetupInterface $moduleDataSetup
     * @param \Magento\Cms\Model\PageFactory $pageFactory
     * @param \Magento\Cms\Model\ResourceModel\Page $pageResource
     * @param \Magento\Config\Model\ResourceModel\Config $configResource
     */
    public function __construct(
        \Magento\Framework\Setup\ModuleDataSetupInterface $moduleDataSetup,
        \Magento\Cms\Model\PageFactory $pageFactory,
        \Magento\Cms\Model\ResourceModel\Page $pageResource,
        \Magento\Config\Model\ResourceModel\Config $configResource
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->pageFactory = $pageFactory;
        $this->pageResource = $pageResource;
        $this->configResource = $configResource;
    }

    /**
     * @return \Magento\Framework\Setup\Patch\DataPatchInterface
     * @throws \Magento\Framework\Exception\AlreadyExistsException
     */
    public function apply(): \Magento\Framework\Setup\Patch\DataPatchInterface
    {
        $this->moduleDataSetup->getConnection()->startSetup();

        /** @var \Magento\Cms\Model\Page $page */
        $page = $this->pageFactory->create();

        $this->pageResource->load($page, self::PAGE_IDENTIFIER, 'identifier');

        // Always (re)apply settings
        $page->setTitle(self::PAGE_TITTLE)
            ->setIdentifier(self::PAGE_IDENTIFIER)
            ->setIsActive(1)
            ->setStores([0])
            ->setPageLayout('1column')
            ->setContent('<h1>This is Blog CMS Page.</h1>');

        $this->pageResource->save($page);

        $pageId = $page->getId();
        $this->configResource->saveConfig(
            \IuriiS\Blog\Helper\Configs::CONFIG_BLOG_SETTINGS_VIEW_PAGE_ID,
            $pageId
        );

        $this->moduleDataSetup->getConnection()->endSetup();

        return $this;
    }

    /**
     * @return array|string[]
     */
    public static function getDependencies(): array
    {
        return [];
    }

    /**
     * @return array|string[]
     */
    public function getAliases(): array
    {
        return [];
    }
}

