<?php declare(strict_types=1);

namespace IuriiS\Blog\Ui\Component\Post\Form\Button;

class Save implements \Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface
{
    /**
     * Get button configuration
     *
     * @return array
     */
    public function getButtonData(): array
    {
        return [
            'label' => __('Save'),
            'class' => 'save primary',
            'data_attribute' => [
                'mage_init' => [
                    'button' => [
                        'event' => 'save'
                    ],
                ],
                'form-role' => 'save'
            ],
            'aclResource' => \IuriiS\Blog\Model\Authorization::ACTION_BLOG_POST_SAVE,
            'sort_order' => 20
        ];
    }
}
