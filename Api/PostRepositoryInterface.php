<?php declare(strict_types=1);

namespace IuriiS\Blog\Api;

use IuriiS\Blog\Api\Data\PostInterface;
use IuriiS\Blog\Api\Data\PostSearchResultInterface;
use Magento\Framework\Api\SearchCriteriaInterface;

/**
 * Post repository to get requests data
 *
 * @api
 */
interface PostRepositoryInterface
{
    /**
     * Save post
     *
     * @param PostInterface $post
     * @return PostInterface
     */
    public function save(PostInterface $post): PostInterface;

    /**
     * Get post by ID
     *
     * @param int $postId
     * @return PostInterface|null
     */
    public function getById(int $postId): PostInterface|null;

    /**
     * Delete post
     *
     * @param PostInterface $post
     * @return bool
     */
    public function delete(PostInterface $post): bool;

    /**
     * Delete post by ID
     *
     * @param int $postId
     * @return bool
     */
    public function deleteById(int $postId): bool;

    /**
     * Get full post information by search criteria
     *
     * @param SearchCriteriaInterface $searchCriteria
     * @return PostSearchResultInterface
     */
    public function getList(SearchCriteriaInterface $searchCriteria): PostSearchResultInterface;
}
