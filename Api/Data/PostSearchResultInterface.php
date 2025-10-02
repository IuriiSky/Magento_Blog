<?php declare(strict_types=1);

namespace IuriiS\Blog\Api\Data;

/**
 * Interface PostSearchResultInterface
 *
 * A list of posts and their associated data filtered by SearchCriteria
 *
 * @api
 */
interface PostSearchResultInterface extends \Magento\Framework\Api\SearchResultsInterface
{
    /**
     * Get posts
     *
     * @return \IuriiS\Blog\Api\Data\PostInterface[]
     */
    public function getItems();

    /**
     * Set posts
     *
     * @param \IuriiS\Blog\Api\Data\PostInterface[] $items
     * @return $this
     */
    public function setItems(?array $items = null);
}
