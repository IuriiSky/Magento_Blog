<?php declare(strict_types=1);

namespace IuriiS\Blog\Model\ResourceModel;

class Author extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * @var string $_idFieldName
     */
    protected $_idFieldName = 'author_id';

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init('iuriis_blog_author', 'author_id');
    }
}
