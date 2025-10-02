<?php declare(strict_types=1);

namespace IuriiS\Blog\Model\Api;

/**
 * @api
 */
class PostRepository implements \IuriiS\Blog\Api\PostRepositoryInterface
{
    /**
     * @var \Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface $collectionProcessor
     */
    private \Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface $collectionProcessor;

    /**
     * @var \IuriiS\Blog\Model\Api\Data\PostSearchResult $postSearchResultFactory
     */
    private \IuriiS\Blog\Model\Api\Data\PostSearchResult $postSearchResultFactory;

    /**
     * @var \IuriiS\Blog\Model\PostFactory $postFactory
     */
    private \IuriiS\Blog\Model\PostFactory $postFactory;

    /**
     * @var \IuriiS\Blog\Model\ResourceModel\Post $postResource
     */
    private \IuriiS\Blog\Model\ResourceModel\Post $postResource;

    /**
     * @var \IuriiS\Blog\Model\ResourceModel\Post\CollectionFactory $postCollectionFactory
     */
    private \IuriiS\Blog\Model\ResourceModel\Post\CollectionFactory $postCollectionFactory;

    /**
     * @var \Psr\Log\LoggerInterface $logger
     */
    private \Psr\Log\LoggerInterface $logger;

    /**
     * @param \Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface $collectionProcessor
     * @param Data\PostSearchResult $postSearchResultFactory
     * @param \IuriiS\Blog\Model\PostFactory $postFactory
     * @param \IuriiS\Blog\Model\ResourceModel\Post $postResource
     * @param \IuriiS\Blog\Model\ResourceModel\Post\CollectionFactory $postCollectionFactory
     * @param \Psr\Log\LoggerInterface $logger
     */
    public function __construct(
        \Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface $collectionProcessor,
        \IuriiS\Blog\Model\Api\Data\PostSearchResult $postSearchResultFactory,
        \IuriiS\Blog\Model\PostFactory $postFactory,
        \IuriiS\Blog\Model\ResourceModel\Post $postResource,
        \IuriiS\Blog\Model\ResourceModel\Post\CollectionFactory $postCollectionFactory,
        \Psr\Log\LoggerInterface $logger
    ) {
        $this->collectionProcessor = $collectionProcessor;
        $this->postSearchResultFactory = $postSearchResultFactory;
        $this->postFactory = $postFactory;
        $this->postResource = $postResource;
        $this->postCollectionFactory = $postCollectionFactory;
        $this->logger = $logger;
    }

    /**
     * Save post
     *
     * @param \IuriiS\Blog\Api\Data\PostInterface $post
     * @return \IuriiS\Blog\Api\Data\PostInterface
     * @throws \Magento\Framework\Exception\CouldNotSaveException
     */
    public function save(\IuriiS\Blog\Api\Data\PostInterface $post): \IuriiS\Blog\Api\Data\PostInterface
    {
        try {
            $this->postResource->save($post);
        } catch (\Exception $e) {
            throw new \Magento\Framework\Exception\CouldNotSaveException(
                __('Could not save the post: %1', $e->getMessage()),
                $e
            );
        }

        return $post;
    }

    /**
     * Get post by ID
     *
     * @param int $postId
     * @return \IuriiS\Blog\Api\Data\PostInterface|null
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getById(int $postId): \IuriiS\Blog\Api\Data\PostInterface|null
    {
        $post = $this->postFactory->create();
        $this->postResource->load($post, $postId);

        if (!$post->getPostId()) {
            $this->logger->error(__('Post with id "%1" does not exist.', $postId));

            return null;
        }

        return $post;
    }

    /**
     * Delete post
     *
     * @param \IuriiS\Blog\Api\Data\PostInterface $post
     * @return bool
     * @throws \Magento\Framework\Exception\CouldNotDeleteException
     */
    public function delete(\IuriiS\Blog\Api\Data\PostInterface $post): bool
    {
        try {
            $this->postResource->delete($post);
        } catch (\Exception $e) {
            throw new \Magento\Framework\Exception\CouldNotDeleteException(
                __('Could not delete the post: %1', $e->getMessage()),
                $e
            );
        }

        return true;
    }

    /**
     * Delete post by ID
     *
     * @param int $postId
     * @return bool
     * @throws \Magento\Framework\Exception\CouldNotDeleteException
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function deleteById(int $postId): bool
    {
        $post = $this->getById($postId);

        return $this->delete($post);
    }

    /**
     * A list of posts and their associated data filtered by SearchCriteria
     *
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @return \IuriiS\Blog\Api\Data\PostSearchResultInterface
     */
    public function getList(
        \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
    ): \IuriiS\Blog\Api\Data\PostSearchResultInterface {
        $postCollection = $this->postCollectionFactory->create();
        $this->collectionProcessor->process($searchCriteria, $postCollection);

        return $this->postSearchResultFactory->create()
            ->setItems($postCollection->getItems())
            ->setSearchCriteria($searchCriteria)
            ->setTotalCount($postCollection->getSize());
    }
}
