<?php declare(strict_types=1);

namespace IuriiS\Blog\Controller\Adminhtml\Post;

class MassChangeStatus extends \IuriiS\Blog\Controller\Adminhtml\Post\AbstractMassAction
{
    public const ADMIN_RESOURCE = \IuriiS\Blog\Model\Authorization::ACTION_BLOG_POST_EDIT;

    /**
     * Dispatch request
     *
     * @return \Magento\Framework\Controller\ResultInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     * @throws \Exception
     */
    public function execute(): \Magento\Framework\Controller\ResultInterface
    {
        /** @var \Magento\Framework\DB\Transaction $transaction */
        $transaction = $this->transactionFactory->create();
        $collection = $this->filter->getCollection($this->postCollectionFactory->create());
        $status = (int) $this->getRequest()->getParam('status');
        $collection->addFieldToFilter('status', ['neq' => $status]);
        $collectionSize = $collection->count();

        /** @var \IuriiS\Blog\Model\Post $item */
        foreach ($collection as $item) {
            $item->setStatus($status)
                ->setUpdateDate($this->dateTime->gmtDate());

            if ($item->getStatus() === 2 && ($item->getPublicationDate() === '')) {
                $item->setPublicationDate($this->dateTime->gmtDate());
            }

            $transaction->addObject($item);
        }

        try {
            $transaction->save();
            $this->messageManager->addSuccessMessage(__('%1 post(s) have been updated.', $collectionSize));
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        }

        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultFactory->create(\Magento\Framework\Controller\ResultFactory::TYPE_REDIRECT);

        return $resultRedirect->setPath('*/*/');
    }
}
