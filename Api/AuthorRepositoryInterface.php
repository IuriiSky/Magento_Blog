<?php declare(strict_types=1);

namespace IuriiS\Blog\Api;

use IuriiS\Blog\Api\Data\AuthorInterface;
use IuriiS\Blog\Api\Data\AuthorSearchResultInterface;
use Magento\Framework\Api\SearchCriteriaInterface;

/**
 * Author repository to get requests data
 *
 * @api
 */
interface AuthorRepositoryInterface
{
    /**
     * Save author
     *
     * @param AuthorInterface $author
     * @return AuthorInterface
     */
    public function save(AuthorInterface $author): AuthorInterface;

    /**
     * Get author by ID
     *
     * @param int $authorId
     * @return AuthorInterface|null
     */
    public function getById(int $authorId): ?AuthorInterface;

    /**
     * Get author by email
     *
     * @param string $authorEmail
     * @return AuthorInterface|null
     */
    public function getByEmail(string $authorEmail): ?AuthorInterface;

    /**
     * Get full authors information by search criteria
     *
     * @param SearchCriteriaInterface $searchCriteria
     * @return AuthorSearchResultInterface
     */
    public function getList(SearchCriteriaInterface $searchCriteria): AuthorSearchResultInterface;
}
