<?php declare(strict_types=1);

namespace IuriiS\Blog\Model\Api;

/**
 * @api
 */
class AuthorRepository implements \IuriiS\Blog\Api\AuthorRepositoryInterface
{
    /**
     * @var \Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface $collectionProcessor
     */
    private \Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface $collectionProcessor;

    /**
     * @var \IuriiS\Blog\Model\Api\Data\AuthorSearchResult $authorSearchResultFactory
     */
    private \IuriiS\Blog\Model\Api\Data\AuthorSearchResult $authorSearchResultFactory;

    /**
     * @var \IuriiS\Blog\Model\AuthorFactory $authorFactory
     */
    private \IuriiS\Blog\Model\AuthorFactory $authorFactory;

    /**
     * @var \IuriiS\Blog\Model\ResourceModel\Author $authorResource
     */
    private \IuriiS\Blog\Model\ResourceModel\Author $authorResource;

    /**
     * @var \IuriiS\Blog\Model\ResourceModel\Author\CollectionFactory $authorCollectionFactory
     */
    private \IuriiS\Blog\Model\ResourceModel\Author\CollectionFactory $authorCollectionFactory;

    /**
     * @var \Psr\Log\LoggerInterface $logger
     */
    private \Psr\Log\LoggerInterface $logger;

    /**
     * @param \Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface $collectionProcessor
     * @param \IuriiS\Blog\Model\Api\Data\AuthorSearchResult $authorSearchResultFactory
     * @param \IuriiS\Blog\Model\AuthorFactory $authorFactory
     * @param \IuriiS\Blog\Model\ResourceModel\Author $authorResource
     * @param \IuriiS\Blog\Model\ResourceModel\Author\CollectionFactory $authorCollectionFactory
     */
    public function __construct(
        \Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface $collectionProcessor,
        \IuriiS\Blog\Model\Api\Data\AuthorSearchResult $authorSearchResultFactory,
        \IuriiS\Blog\Model\AuthorFactory $authorFactory,
        \IuriiS\Blog\Model\ResourceModel\Author $authorResource,
        \IuriiS\Blog\Model\ResourceModel\Author\CollectionFactory $authorCollectionFactory,
        \Psr\Log\LoggerInterface $logger
    ) {
        $this->collectionProcessor = $collectionProcessor;
        $this->authorSearchResultFactory = $authorSearchResultFactory;
        $this->authorFactory = $authorFactory;
        $this->authorResource = $authorResource;
        $this->authorCollectionFactory = $authorCollectionFactory;
        $this->logger = $logger;
    }

    /**
     * Save author
     *
     * @param \IuriiS\Blog\Api\Data\AuthorInterface $author
     * @return \IuriiS\Blog\Api\Data\AuthorInterface
     * @throws \Magento\Framework\Exception\CouldNotSaveException
     */
    public function save(\IuriiS\Blog\Api\Data\AuthorInterface $author): \IuriiS\Blog\Api\Data\AuthorInterface
    {
        try {
            $this->authorResource->save($author);
        } catch (\Exception $e) {
            throw new \Magento\Framework\Exception\CouldNotSaveException(
                __('Could not save the author: %1', $e->getMessage()),
                $e
            );
        }

        return $author;
    }

    /**
     * Get author by id
     *
     * @param int $authorId
     * @return \IuriiS\Blog\Api\Data\AuthorInterface|null
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getById(int $authorId): \IuriiS\Blog\Api\Data\AuthorInterface|null
    {
        $author = $this->authorFactory->create();
        $this->authorResource->load($author, $authorId);

        if (!$author->getAuthorId()) {
            $this->logger->error(__('Author with id "%1" does not exist.', $authorId));

            return null;
        }

        return $author;
    }

    /**
     * Get author by email
     *
     * @param string $authorEmail
     * @return \IuriiS\Blog\Api\Data\AuthorInterface|null
     */
    public function getByEmail(string $authorEmail): ?\IuriiS\Blog\Api\Data\AuthorInterface
    {
        $author = $this->authorFactory->create();
        $this->authorResource->load($author, $authorEmail, 'email');

        return $author->getId() ? $author : null;
    }

    /**
     * A list of authors and their associated data filtered by SearchCriteria
     *
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @return \IuriiS\Blog\Api\Data\AuthorSearchResultInterface
     */
    public function getList(
        \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
    ): \IuriiS\Blog\Api\Data\AuthorSearchResultInterface {
        $authorCollection = $this->authorCollectionFactory->create();
        $this->collectionProcessor->process($searchCriteria, $authorCollection);

        return $this->authorSearchResultFactory->create()
            ->setItems($authorCollection->getItems())
            ->setSearchCriteria($searchCriteria)
            ->setTotalCount($authorCollection->getSize());
    }
}
