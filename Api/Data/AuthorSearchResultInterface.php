<?php declare(strict_types=1);

namespace IuriiS\Blog\Api\Data;

/**
 * Interface AuthorSearchResultInterface
 *
 * A list of authors and their associated data filtered by SearchCriteria
 *
 * @api
 */
interface AuthorSearchResultInterface extends \Magento\Framework\Api\SearchResultsInterface
{
    /**
     * Get posts
     *
     * @return \IuriiS\Blog\Api\Data\AuthorInterface[]
     */
    public function getItems();

    /**
     * Set posts
     *
     * @param \IuriiS\Blog\Api\Data\AuthorInterface[] $items
     * @return $this
     */
    public function setItems(?array $items = null);
}
