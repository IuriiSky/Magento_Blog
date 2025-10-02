<?php declare(strict_types=1);

namespace IuriiS\Blog\Controller\Adminhtml\Author;

use Magento\Backend\Model\View\Result\Forward;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\ResultInterface;

class NewAuthor extends \Magento\Backend\App\Action implements \Magento\Framework\App\Action\HttpGetActionInterface
{
    public const ADMIN_RESOURCE = \IuriiS\Blog\Model\Authorization::ACTION_BLOG_POST_SAVE;

    private const AUTHOR_ROLE = 'Admin';

    /**
     * @var \Magento\Backend\Model\View\Result\ForwardFactory $forwardFactory
     */
    private \Magento\Backend\Model\View\Result\ForwardFactory $forwardFactory;

    /**
     * @var \IuriiS\Blog\Api\AuthorRepositoryInterface $authorRepository
     */
    private \IuriiS\Blog\Api\AuthorRepositoryInterface $authorRepository;

    /**
     * @var \IuriiS\Blog\Model\AuthorFactory $authorFactory
     */
    private \IuriiS\Blog\Model\AuthorFactory $authorFactory;

    /**
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Backend\Model\View\Result\ForwardFactory $forwardFactory
     * @param \IuriiS\Blog\Api\AuthorRepositoryInterface $authorRepository
     * @param \IuriiS\Blog\Model\AuthorFactory $authorFactory
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Backend\Model\View\Result\ForwardFactory $forwardFactory,
        \IuriiS\Blog\Api\AuthorRepositoryInterface $authorRepository,
        \IuriiS\Blog\Model\AuthorFactory $authorFactory
    ) {
        parent::__construct($context);
        $this->forwardFactory = $forwardFactory;
        $this->authorRepository = $authorRepository;
        $this->authorFactory = $authorFactory;
    }

    /**
     * @return Forward|ResponseInterface|ResultInterface|void
     */
    public function execute()
    {
        $request = $this->getRequest();
        $params = $request->getParams();

        $author = $this->authorFactory->create();

        $author->setFirstName($params['first_name'])
            ->setLastName($params['last_name'])
            ->setNickname($params['nickname'])
            ->setEmail($params['email'])
            ->setAuthorRole(self::AUTHOR_ROLE);

        try {
            $this->authorRepository->save($author);
            $this->messageManager->addSuccessMessage(
                __(
                    'A new author %1 %2 with ID #%3 was created successfully.',
                    $params['first_name'],
                    $params['last_name'],
                    $author->getAuthorId()
                ),
            );
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(__('Error saving new author : %1', $e->getMessage()));
        }

        if ($params['back_to_post']) {
            $resultForward = $this->forwardFactory->create();

            return $resultForward->setController('post')->forward('save');
        }
    }
}
