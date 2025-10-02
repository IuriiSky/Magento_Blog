<?php declare(strict_types=1);

namespace IuriiS\Blog\Model\ResourceModel;

class Post extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * @var string $_idFieldName
     */
    protected $_idFieldName = 'post_id';

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init('iuriis_blog_post', 'post_id');
    }
}
