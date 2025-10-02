<?php declare(strict_types=1);

namespace IuriiS\Blog\Controller\Adminhtml\Post;

use Magento\Backend\Model\View\Result\Forward;
use Magento\Framework\Controller\Result\Redirect;

class Save extends \Magento\Backend\App\Action implements \Magento\Framework\App\Action\HttpPostActionInterface
{
    public const ADMIN_RESOURCE = \IuriiS\Blog\Model\Authorization::ACTION_BLOG_POST_SAVE;

    /**
     * @var \Magento\Backend\Model\View\Result\ForwardFactory $forwardFactory
     */
    private \Magento\Backend\Model\View\Result\ForwardFactory $forwardFactory;

    /**
     * @var \Magento\Framework\Stdlib\DateTime\DateTime
     */
    private \Magento\Framework\Stdlib\DateTime\DateTime $dateTime;

    /**
     * @var \IuriiS\Blog\Model\PostFactory $postFactory
     */
    private \IuriiS\Blog\Model\PostFactory $postFactory;

    /**
     * @var \IuriiS\Blog\Api\PostRepositoryInterface $postRepository
     */
    private \IuriiS\Blog\Api\PostRepositoryInterface $postRepository;

    /**
     * @var \IuriiS\Blog\Api\AuthorRepositoryInterface $authorRepository
     */
    private \IuriiS\Blog\Api\AuthorRepositoryInterface $authorRepository;

    /**
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Backend\Model\View\Result\ForwardFactory $forwardFactory
     * @param \Magento\Framework\Stdlib\DateTime\DateTime $dateTime
     * @param \IuriiS\Blog\Model\PostFactory $postFactory
     * @param \IuriiS\Blog\Api\PostRepositoryInterface $postRepository
     * @param \IuriiS\Blog\Api\AuthorRepositoryInterface $authorRepository
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Backend\Model\View\Result\ForwardFactory $forwardFactory,
        \Magento\Framework\Stdlib\DateTime\DateTime $dateTime,
        \IuriiS\Blog\Model\PostFactory $postFactory,
        \IuriiS\Blog\Api\PostRepositoryInterface $postRepository,
        \IuriiS\Blog\Api\AuthorRepositoryInterface $authorRepository
    ) {
        parent::__construct($context);
        $this->forwardFactory = $forwardFactory;
        $this->dateTime = $dateTime;
        $this->postFactory = $postFactory;
        $this->postRepository = $postRepository;
        $this->authorRepository = $authorRepository;
    }

    /**
     * Validate request data and save it
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute(): \Magento\Framework\Controller\ResultInterface
    {
        $request = $this->getRequest();
        $params = $request->getParams();
        $postId = $params['post_id'];

        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();

        if ($postId) {
            $this->editExistPost($params);

            return $resultRedirect->setPath('*/*/index');
        }

        return $this->createNewPost($params);
    }

    /**
     * Edit exist post
     *
     * @param array $postParams
     * @return void
     */
    private function editExistPost(array $postParams): void
    {
        $post = $this->postRepository->getById((int)$postParams['post_id']);

        if (!$post || !$post->getPostId()) {
            $this->messageManager->addErrorMessage(
                __('This post with ID #%1 not exists.', $postParams['post_id'])
            );

            /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
            $resultRedirect = $this->resultRedirectFactory->create();
            $resultRedirect->setPath('*/*/');

            return;
        }

        $post->setTitle($postParams['title'])
            ->setContent($postParams['content'])
            ->setTags($postParams['tags'])
            ->setStatus((int)$postParams['status']);

        if ($post->getStatus() === 2 && ($post->getPublicationDate() === '')) {
            $post->setPublicationDate($this->dateTime->gmtDate());
        }

        $this->savePost($post);
    }

    /**
     * Create a new post
     *
     * @param array $postParams
     * @return Forward|Redirect
     */
    private function createNewPost(array $postParams): Forward|Redirect
    {
        $authorEmail = $postParams['email'];
        $author = $this->authorRepository->getByEmail($authorEmail);

        if (!$author) {
            /** @var Forward $resultForward */
            $resultForward = $this->forwardFactory->create();

            return $resultForward->setController('author')
                ->setParams(['back_to_post' => true])
                ->forward('newAuthor');
        }

        $authorId = $author->getAuthorId();
        $post = $this->postFactory->create();

        $post->setAuthorId($authorId)
            ->setTitle($postParams['title'])
            ->setContent($postParams['content'])
            ->setTags($postParams['tags'])
            ->setStatus((int)$postParams['status']);


        if ((int)$postParams['status'] === 2) {
            $post->setPublicationDate($this->dateTime->gmtDate());
        }

        $this->savePost($post);

        return $this->resultRedirectFactory->create()->setPath('*/*/index');
    }

    /**
     * Save post
     *
     * @param \IuriiS\Blog\Model\Post $post
     * @return void
     */
    private function savePost(\IuriiS\Blog\Model\Post $post): void
    {
        try {
            $this->postRepository->save($post);
            $this->messageManager->addSuccessMessage(__('Post ID #%1 saved successfully.', $post->getPostId()));
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(__('Error saving post: %1', $e->getMessage()));
        }
    }
}
