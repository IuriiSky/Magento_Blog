<?php declare(strict_types=1);

namespace IuriiS\Blog\Ui\DataProvider\Post\Form;

class PostDataProvider extends \Magento\Ui\DataProvider\AbstractDataProvider
{
    /**
     * @var \IuriiS\Blog\Api\AuthorRepositoryInterface $authorRepository
     */
    private \IuriiS\Blog\Api\AuthorRepositoryInterface $authorRepository;

    /**
     * @var \Magento\Backend\Model\Auth\Session $adminSession
     */
    private \Magento\Backend\Model\Auth\Session $adminSession;

    /**
     * @param \IuriiS\Blog\Model\ResourceModel\Post\CollectionFactory $postCollectionFactory
     * @param \IuriiS\Blog\Api\AuthorRepositoryInterface $authorRepository
     * @param \Magento\Backend\Model\Auth\Session $adminSession
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        \IuriiS\Blog\Model\ResourceModel\Post\CollectionFactory $postCollectionFactory,
        \IuriiS\Blog\Api\AuthorRepositoryInterface $authorRepository,
        \Magento\Backend\Model\Auth\Session $adminSession,
        string $name,
        string $primaryFieldName,
        string $requestFieldName,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $postCollectionFactory->create();
        $this->authorRepository = $authorRepository;
        $this->adminSession = $adminSession;
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    /**
     * Get data
     *
     * @return array
     */
    public function getData(): array
    {
        $data = [];

        foreach (parent::getData()['items'] as $item) {
            $author = $this->authorRepository->getById((int)$item['author_id']);

            if ($author) {
                $item['first_name'] = $author->getFirstName();
                $item['last_name'] = $author->getLastName();
                $item['nickname'] = $author->getNickName();
                $item['email'] = $author->getEmail();
            }

            $data[$item['post_id']] = $item;
        }

        if (empty($data)) {
            $adminEmail = $this->getLoggedInAdminEmail();
            $author = $this->authorRepository->getByEmail($adminEmail);

            $data[null] = ['email' => $adminEmail];

            if ($author) {
                $data[null] = [
                    'first_name' => $author->getFirstName(),
                    'last_name' => $author->getLastName(),
                    'nickname' => $author->getNickName(),
                    'email' => $adminEmail
                ];
            }
        }

        return $data;
    }

    /**
     * Get email of current login admin
     *
     * @return string
     */
    private function getLoggedInAdminEmail(): string
    {
        return $this->adminSession->getUser()?->getEmail();
    }
}
