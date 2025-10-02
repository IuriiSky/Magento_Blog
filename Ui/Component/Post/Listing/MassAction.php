<?php declare(strict_types=1);

namespace IuriiS\Blog\Ui\Component\Post\Listing;

class MassAction extends \Magento\Ui\Component\Action
{
    /**
     * @var \IuriiS\Blog\Model\Authorization $authorization
     */
    private \IuriiS\Blog\Model\Authorization $authorization;

    /**
     * @param \IuriiS\Blog\Model\Authorization $authorization
     * @param \Magento\Framework\View\Element\UiComponent\ContextInterface $context
     * @param \Magento\Framework\View\Element\UiComponentInterface[] $components
     * @param array $data
     */
    public function __construct(
        \IuriiS\Blog\Model\Authorization $authorization,
        \Magento\Framework\View\Element\UiComponent\ContextInterface $context,
        array $components = [],
        array $data = []
    ) {
        $this->authorization = $authorization;
        parent::__construct($context, $components, $data);
    }

    /**
     * @inheritdoc
     */
    public function prepare(): void
    {
        $config = $this->getConfiguration();

        foreach ($this->getChildComponents() as $actionComponent) {
            $actionType = $actionComponent->getConfiguration()['type'];

            $alcResource = match ($actionType) {
                'edit' => \IuriiS\Blog\Model\Authorization::ACTION_BLOG_POST_EDIT,
                default => throw new \InvalidArgumentException("Unknown action type: $actionType"),
            };

            if ($this->authorization->isAllowed($alcResource)) {
                // phpcs:ignore Magento2.Performance.ForeachArrayMerge
                $config['actions'][] = array_merge($actionComponent->getConfiguration());
            }
        }

        $origConfig = $this->getConfiguration();

        // If configs are equal this means no mass actions were added
        if ($origConfig === $config) {
            $config['componentDisabled'] = true;
        } else {
            $config = array_replace_recursive($config, $origConfig);
        }

        $this->setData('config', $config);
        $this->components = [];

        parent::prepare();
    }
}
