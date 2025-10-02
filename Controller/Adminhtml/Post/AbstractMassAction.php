<?php declare(strict_types=1);

namespace IuriiS\Blog\Controller\Adminhtml\Post;

abstract class AbstractMassAction extends \Magento\Backend\App\Action implements
    \Magento\Framework\App\Action\HttpPostActionInterface
{
    /**
     * @var \Magento\Framework\DB\TransactionFactory $transactionFactory
     */
    protected \Magento\Framework\DB\TransactionFactory $transactionFactory;

    /**
     * @var \Magento\Framework\Stdlib\DateTime\DateTime $dateTime
     */
    protected \Magento\Framework\Stdlib\DateTime\DateTime $dateTime;

    /**
     * @var \Magento\Ui\Component\MassAction\Filter $filter
     */
    protected \Magento\Ui\Component\MassAction\Filter $filter;
    /**
     * @var \IuriiS\Blog\Model\ResourceModel\Post\CollectionFactory $postCollectionFactory
     */
    protected \IuriiS\Blog\Model\ResourceModel\Post\CollectionFactory $postCollectionFactory;

    /**
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Framework\DB\TransactionFactory $transactionFactory
     * @param \Magento\Framework\Stdlib\DateTime\DateTime $dateTime
     * @param \Magento\Ui\Component\MassAction\Filter $filter
     * @param \IuriiS\Blog\Model\ResourceModel\Post\CollectionFactory $postCollectionFactory
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\DB\TransactionFactory $transactionFactory,
        \Magento\Framework\Stdlib\DateTime\DateTime $dateTime,
        \Magento\Ui\Component\MassAction\Filter $filter,
        \IuriiS\Blog\Model\ResourceModel\Post\CollectionFactory $postCollectionFactory,
    ) {
        parent::__construct($context);
        $this->transactionFactory = $transactionFactory;
        $this->dateTime = $dateTime;
        $this->filter = $filter;
        $this->postCollectionFactory = $postCollectionFactory;
    }
}
