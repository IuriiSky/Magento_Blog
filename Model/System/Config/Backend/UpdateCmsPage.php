<?php declare(strict_types=1);

namespace IuriiS\Blog\Model\System\Config\Backend;

class UpdateCmsPage extends \Magento\Framework\App\Config\Value
{
    /**
     * @var \Magento\Cms\Api\PageRepositoryInterface $cmsPageRepositoryInterface
     */
    private \Magento\Cms\Api\PageRepositoryInterface $cmsPageRepositoryInterface;

    /**
     * @param \Magento\Cms\Api\PageRepositoryInterface $cmsPageRepositoryInterface
     * @param \Magento\Framework\Model\Context $context
     * @param \Magento\Framework\Registry $registry
     * @param \Magento\Framework\App\Config\ScopeConfigInterface $config
     * @param \Magento\Framework\App\Cache\TypeListInterface $cacheTypeList
     * @param \Magento\Framework\Model\ResourceModel\AbstractResource $resource
     * @param \Magento\Framework\Data\Collection\AbstractDb $resourceCollection
     * @param array $data
     */
    public function __construct(
        \Magento\Cms\Api\PageRepositoryInterface $cmsPageRepositoryInterface,
        \Magento\Framework\Model\Context $context,
        \Magento\Framework\Registry $registry,
        \Magento\Framework\App\Config\ScopeConfigInterface $config,
        \Magento\Framework\App\Cache\TypeListInterface $cacheTypeList,
        \Magento\Framework\Model\ResourceModel\AbstractResource $resource,
        \Magento\Framework\Data\Collection\AbstractDb $resourceCollection,
        array $data = []
    ) {
        $this->cmsPageRepositoryInterface = $cmsPageRepositoryInterface;
        parent::__construct($context, $registry, $config, $cacheTypeList, $resource, $resourceCollection, $data);
    }

    /**
     * @return $this
     * @throws \Exception
     */
    public function afterSave()
    {
        if ($this->isValueChanged()) {
            $configPath = $this->getPath();
            $pageIdentifier = $this->_config->getValue(
                \IuriiS\Blog\Helper\Configs::CONFIG_BLOG_SETTINGS_VIEW_PAGE_ID,
                \Magento\Store\Model\ScopeInterface::SCOPE_STORE,
                $this->getScopeId()
            );

            try {
                $cmsBlogPage = $this->cmsPageRepositoryInterface->getById((int)$pageIdentifier);

                if ($configPath === \IuriiS\Blog\Helper\Configs::CONFIG_BLOG_SETTINGS_VIEW_LINK_TITLE) {
                    $cmsBlogPage->setTitle($this->getValue());
                }

                if ($configPath === \IuriiS\Blog\Helper\Configs::CONFIG_BLOG_SETTINGS_VIEW_LINK_URL_PATH) {
                    $cmsBlogPage->setIdentifier($this->getValue());
                }

                $this->cmsPageRepositoryInterface->save($cmsBlogPage);

            } catch (\Magento\Framework\Exception\NoSuchEntityException $e) {
                __('The CMS page with the "%1" ID doesn\'t exist.', $pageIdentifier);
            }
        }

        return parent::afterSave();
    }
}
