<?php declare(strict_types=1);

namespace IuriiS\Blog\Model\ResourceModel\Author;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{
    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        parent::_construct();
        $this->_init(
            \IuriiS\Blog\Model\Author::class,
            \IuriiS\Blog\Model\ResourceModel\Author::class
        );
    }
}
