<?php declare(strict_types=1);

namespace IuriiS\Blog\Controller\Adminhtml\Post;

class InlineEdit extends \Magento\Backend\App\Action implements \Magento\Framework\App\Action\HttpPostActionInterface
{
    public const ADMIN_RESOURCE = \IuriiS\Blog\Model\Authorization::ACTION_BLOG_POST_EDIT;

    /**
     * @var \Magento\Framework\Controller\Result\JsonFactory $jsonFactory
     */
    private \Magento\Framework\Controller\Result\JsonFactory $jsonFactory;

    /**
     * @var \Magento\Framework\DB\TransactionFactory $transactionFactory
     */
    private \Magento\Framework\DB\TransactionFactory $transactionFactory;

    /**
     * @var \Magento\Framework\Stdlib\DateTime\DateTime $dateTime
     */
    private \Magento\Framework\Stdlib\DateTime\DateTime $dateTime;

    /**
     * @var \IuriiS\Blog\Model\ResourceModel\Post\CollectionFactory $postCollectionFactory
     */
    private \IuriiS\Blog\Model\ResourceModel\Post\CollectionFactory $postCollectionFactory;

    /**
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Framework\Controller\Result\JsonFactory $jsonFactory
     * @param \Magento\Framework\DB\TransactionFactory $transactionFactory
     * @param \Magento\Framework\Stdlib\DateTime\DateTime $dateTime
     * @param \IuriiS\Blog\Model\ResourceModel\Post\CollectionFactory $postCollectionFactory
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\Controller\Result\JsonFactory $jsonFactory,
        \Magento\Framework\DB\TransactionFactory $transactionFactory,
        \Magento\Framework\Stdlib\DateTime\DateTime $dateTime,
        \IuriiS\Blog\Model\ResourceModel\Post\CollectionFactory $postCollectionFactory
    ) {
        parent::__construct($context);
        $this->jsonFactory = $jsonFactory;
        $this->transactionFactory = $transactionFactory;
        $this->dateTime = $dateTime;
        $this->postCollectionFactory = $postCollectionFactory;
    }

    /**
     * Inline edit action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute(): \Magento\Framework\Controller\ResultInterface
    {
        /** @var \Magento\Framework\Controller\Result\Json $resultJson */
        $resultJson = $this->jsonFactory->create();
        $error = true;
        $messages = [];

        try {
            if (!$this->getRequest()->getParam('isAjax')) {
                throw new \InvalidArgumentException(__('Invalid request'));
            }

            $items = $this->getRequest()->getParam('items', []);

            if (!count($items)) {
                throw new \InvalidArgumentException(__('Please correct the data sent.'));
            }

            /** @var \IuriiS\Blog\Model\ResourceModel\Post\Collection $postCollection */
            $postCollection = $this->postCollectionFactory->create();
            $postCollection->addFieldToFilter(
                $postCollection->getResource()->getIdFieldName(),
                array_keys($items)
            );

            /** @var \Magento\Framework\DB\Transaction $transaction */
            $transaction = $this->transactionFactory->create();

            foreach ($items as $postId => $itemData) {
                /** @var \IuriiS\Blog\Model\Post $post */
                if (!($post = $postCollection->getItemById($postId))) {
                    $messages[] = __('Post with ID %1 does not exist', $postId);

                    continue;
                }

                $origStatus = (int)$post->getStatus();
                $newStatus = (int)$itemData['status'];

                if ($newStatus === $origStatus) {
                    continue;
                }

                if ($newStatus === 2 && ($post->getPublicationDate() === '')) {
                    $post->setPublicationDate($this->dateTime->gmtDate());
                }

                $post->setStatus($newStatus)
                    ->setUpdateDate($this->dateTime->gmtDate());

                $transaction->addObject($post);
            }

            $transaction->save();
            $messages[] = __('%1 post(s) have been updated.', count($items));
            $error = false;
        } catch (\Exception $e) {
            $messages[] = $e->getMessage();
        }

        return $resultJson->setData([
            'messages' => $messages,
            'error' => $error
        ]);
    }
}
