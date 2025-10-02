<?php declare(strict_types=1);

namespace IuriiS\Blog\Model\System\Config\Source;

class LinkShowPlace implements \Magento\Framework\Data\OptionSourceInterface
{

    /**
     * Options where should be shows blog link
     *
     * @return array[]
     */
    public function toOptionArray(): array
    {
        return [
            [
                'value' => 'header',
                'label' => 'Header'
            ],
            [
                'value' => 'catalog',
                'label' => 'Catalog'
            ],
            [
                'value' => 'footer',
                'label' => 'Footer'
            ]
        ];
    }
}
