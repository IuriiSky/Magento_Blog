<?php declare(strict_types=1);

namespace IuriiS\Blog\Ui\Component\Post\Listing;

class Columns extends \Magento\Ui\Component\Listing\Columns
{
    /**
     * @var \IuriiS\Blog\Model\Authorization $authorization
     */
    private \IuriiS\Blog\Model\Authorization $authorization;

    /**
     * @param \IuriiS\Blog\Model\Authorization $authorization
     * @param \Magento\Framework\View\Element\UiComponent\ContextInterface $context
     * @param array $components
     * @param array $data
     */
    public function __construct(
        \IuriiS\Blog\Model\Authorization $authorization,
        \Magento\Framework\View\Element\UiComponent\ContextInterface $context,
        array $components = [],
        array $data = []
    ) {
        parent::__construct($context, $components, $data);
        $this->authorization = $authorization;
    }

    /**
     * @inheritdoc
     */
    public function prepare(): void
    {
        parent::prepare();

        $configuration = $this->getConfiguration();

        if (!$this->authorization->isAllowed(\IuriiS\Blog\Model\Authorization::ACTION_BLOG_POST_EDIT)) {
            $configuration['editorConfig']['enabled'] = false;
        }

        $this->setData('config', $configuration);
    }
}
