<?php declare(strict_types=1);

namespace IuriiS\Blog\Controller\Adminhtml\Post;

class Edit extends \Magento\Backend\App\Action implements \Magento\Framework\App\Action\HttpGetActionInterface
{
    public const ADMIN_RESOURCE = \IuriiS\Blog\Model\Authorization::ACTION_BLOG_POST_EDIT;

    /**
     * @var \IuriiS\Blog\Api\PostRepositoryInterface $postRepository
     */
    private \IuriiS\Blog\Api\PostRepositoryInterface $postRepository;

    /**
     * @param \Magento\Backend\App\Action\Context $context
     * @param \IuriiS\Blog\Api\PostRepositoryInterface $postRepository
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \IuriiS\Blog\Api\PostRepositoryInterface $postRepository
    ) {
        parent::__construct($context);
        $this->postRepository = $postRepository;
    }

    /**
     * Edit post action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute(): \Magento\Framework\Controller\ResultInterface
    {
        $request = $this->getRequest();
        $params = $request->getParams();
        $postId = $params['post_id'] ?? null;

        if ($postId) {
            $post = $this->postRepository->getById((int)$postId);

            if (!$post || !$post->getPostId()) {
                $this->messageManager->addErrorMessage(__('This post with ID #%1 not exists.', $postId));

                /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
                $resultRedirect = $this->resultRedirectFactory->create();

                return $resultRedirect->setPath('*/*/');
            }
        }

        /** @var \Magento\Backend\Model\View\Result\Page $resultPage */
        $resultPage = $this->resultFactory->create(\Magento\Framework\Controller\ResultFactory::TYPE_PAGE);
        $resultPage->getConfig()->getTitle()->prepend(
            $postId ? __('Edit Post ID #%1', $postId) : __('New Post')
        );

        return $resultPage;
    }
}
