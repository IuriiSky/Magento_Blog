<?php declare(strict_types=1);

namespace IuriiS\Blog\Ui\Component\Post\Listing\Column;

class BlockActions extends \Magento\Ui\Component\Listing\Columns\Column
{
    private const URL_PATH_EDIT = 'iuriis_blog/post/edit';

    /**
     * @var \IuriiS\Blog\Model\Authorization $authorization
     */
    private \IuriiS\Blog\Model\Authorization $authorization;

    /**
     * @var \Magento\Framework\UrlInterface $urlBuilder
     */
    private \Magento\Framework\UrlInterface $urlBuilder;

    /**
     * @param \IuriiS\Blog\Model\Authorization $authorization
     * @param \Magento\Framework\UrlInterface $urlBuilder
     * @param \Magento\Framework\View\Element\UiComponent\ContextInterface $context
     * @param \Magento\Framework\View\Element\UiComponentFactory $uiComponentFactory
     * @param array $components
     * @param array $data
     */
    public function __construct(
        \IuriiS\Blog\Model\Authorization $authorization,
        \Magento\Framework\UrlInterface $urlBuilder,
        \Magento\Framework\View\Element\UiComponent\ContextInterface $context,
        \Magento\Framework\View\Element\UiComponentFactory $uiComponentFactory,
        array $components = [],
        array $data = []
    ) {
        $this->authorization = $authorization;
        $this->urlBuilder = $urlBuilder;
        parent::__construct($context, $uiComponentFactory, $components, $data);
    }

    /**
     * Remove column is editing request is not allowed
     *
     * @inheridoc
     */
    public function prepare(): void
    {
        parent::prepare();

        $editAllowed = $this->authorization->isAllowed(\IuriiS\Blog\Model\Authorization::ACTION_BLOG_POST_EDIT);

        if (!$editAllowed) {
            $config = $this->getConfiguration();
            $config['componentDisabled'] = true;
            $this->setData('config', $config);
        }
    }

    /**
     * @inheritDoc
     */
    public function prepareDataSource(array $dataSource): array
    {
        if (!isset($dataSource['data']['items'])) {
            return $dataSource;
        }

        $editAllowed = $this->authorization->isAllowed(\IuriiS\Blog\Model\Authorization::ACTION_BLOG_POST_EDIT);

        foreach ($dataSource['data']['items'] as &$item) {
            if (!isset($item['post_id'])) {
                continue;
            }

            if ($editAllowed) {
                $item[$this->getData('name')]['edit'] = [
                    'href' => $this->urlBuilder->getUrl(
                        static::URL_PATH_EDIT,
                        [
                            'post_id' => $item['post_id'],
                        ]
                    ),
                    'label' => __('Edit')
                ];
            }
        }

        return $dataSource;
    }
}
