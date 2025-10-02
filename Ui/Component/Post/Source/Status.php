<?php declare(strict_types=1);

namespace IuriiS\Blog\Ui\Component\Post\Source;

class Status implements \Magento\Framework\Data\OptionSourceInterface
{
    /**
     * Get request status and respective labels
     *
     * @return array
     */
    public function toOptionArray(): array
    {
        return [
            [
                'value' => \IuriiS\Blog\Model\Post::STATUS_DEACTIVATED,
                'label' => __('Deactivated')
            ],
            [
                'value' => \IuriiS\Blog\Model\Post::STATUS_PENDING,
                'label' => __('Pending')
            ],
            [
                'value' => \IuriiS\Blog\Model\Post::STATUS_APPROVED,
                'label' => __('Approved')
            ],
            [
                'value' => \IuriiS\Blog\Model\Post::STATUS_DECLINED,
                'label' => __('Declined')
            ],
        ];
    }

    /**
     * Get array of statuses and corresponding option labels
     *
     * @return array
     */
    public function asArray(): array
    {
        return [
            \IuriiS\Blog\Model\Post::STATUS_DEACTIVATED => __('Deactivated'),
            \IuriiS\Blog\Model\Post::STATUS_PENDING => __('Pending'),
            \IuriiS\Blog\Model\Post::STATUS_APPROVED => __('Approved'),
            \IuriiS\Blog\Model\Post::STATUS_DECLINED => __('Declined')
        ];
    }
}
