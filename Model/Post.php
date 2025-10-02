<?php declare(strict_types=1);

namespace IuriiS\Blog\Model;

use IuriiS\Blog\Api\Data\PostInterface;

/**
 * @api
 */
class Post extends \Magento\Framework\Model\AbstractModel implements PostInterface
{
    public const STATUS_DEACTIVATED = 0;

    public const STATUS_PENDING = 1;

    public const STATUS_APPROVED = 2;

    public const STATUS_DECLINED = 3;

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        parent::_construct();
        $this->_init(\IuriiS\Blog\Model\ResourceModel\Post::class);
    }

    /**
     * Get post ID
     *
     * @return int
     */
    public function getPostId(): int
    {
        return (int)$this->getData(PostInterface::POST_ID);
    }

    /**
     * Set post ID
     *
     * @param int $postId
     * @return PostInterface
     */
    public function setPostId(int $postId): PostInterface
    {
        return $this->setData(PostInterface::POST_ID, $postId);
    }

    /**
     * Get author ID
     *
     * @return int
     */
    public function getAuthorId(): int
    {
        return (int)$this->getData(PostInterface::AUTHOR_ID);
    }

    /**
     * Set author ID
     *
     * @param int $authorId
     * @return PostInterface
     */
    public function setAuthorId(int $authorId): PostInterface
    {
        return $this->setData(PostInterface::AUTHOR_ID, $authorId);
    }

    /**
     * Get post title
     *
     * @return string
     */
    public function getTitle(): string
    {
        return (string)$this->getData(PostInterface::TITLE);
    }

    /**
     * Set post title
     *
     * @param string $title
     * @return PostInterface
     */
    public function setTitle(string $title): PostInterface
    {
        return $this->setData(PostInterface::TITLE, $title);
    }

    /**
     * Get post content
     *
     * @return string|null
     */
    public function getContent(): ?string
    {
        return (string)$this->getData(PostInterface::CONTENT);
    }

    /**
     * Set post content
     *
     * @param string|null $content
     * @return PostInterface
     */
    public function setContent(?string $content): PostInterface
    {
        return $this->setData(PostInterface::CONTENT, $content);
    }

    /**
     * Get post created day
     *
     * @return string
     */
    public function getCreateDate(): string
    {
        return (string)$this->getData(PostInterface::CREATE_DATE);
    }

    /**
     * Set post created day
     *
     * @param string $createDate
     * @return PostInterface
     */
    public function setCreateDate(string $createDate): PostInterface
    {
        return $this->setData(PostInterface::CREATE_DATE, $createDate);
    }

    /**
     * Get date where post was updated
     *
     * @return string
     */
    public function getUpdateDate(): string
    {
        return (string)$this->getData(PostInterface::UPDATE_DATE);
    }

    /**
     * Set date where post was updated
     *
     * @param string $updateDate
     * @return PostInterface
     */
    public function setUpdateDate(string $updateDate): PostInterface
    {
        return $this->setData(PostInterface::UPDATE_DATE, $updateDate);
    }

    /**
     * Get post publication day
     *
     * @return string|null
     */
    public function getPublicationDate(): ?string
    {
        return (string)$this->getData(PostInterface::PUBLICATION_DATE);
    }

    /**
     * Set post publication day
     *
     * @param string|null $publicationDate
     * @return PostInterface
     */
    public function setPublicationDate(?string $publicationDate): PostInterface
    {
        return $this->setData(PostInterface::PUBLICATION_DATE, $publicationDate);
    }

    /**
     * Get post status
     *
     * @return int
     */
    public function getStatus(): int
    {
        return (int)$this->getData(PostInterface::STATUS);
    }

    /**
     * Set post status
     *
     * @param int $status
     * @return PostInterface
     */
    public function setStatus(int $status): PostInterface
    {
        return $this->setData(PostInterface::STATUS, $status);
    }

    /**
     * Get total views of post
     *
     * @return int
     */
    public function getTotaViews(): int
    {
        return (int)$this->getData(PostInterface::TOTAL_VIEWS);
    }

    /**
     * Set total views of post
     *
     * @param int $totalViews
     * @return PostInterface
     */
    public function setTotalViews(int $totalViews): PostInterface
    {
        return $this->setData(PostInterface::TOTAL_VIEWS, $totalViews);
    }

    /**
     * Get total user likes of post
     *
     * @return int
     */
    public function getTotalLikes(): int
    {
        return (int)$this->getData(PostInterface::TOTAL_LIKES);
    }

    /**
     * Set total user likes of post
     *
     * @param int $totalLikes
     * @return PostInterface
     */
    public function setTotalLikes(int $totalLikes): PostInterface
    {
        return $this->setData(PostInterface::TOTAL_LIKES, $totalLikes);
    }

    /**
     * Get post tags
     *
     * @return string|null
     */
    public function getTags(): ?string
    {
        return (string)$this->getData(PostInterface::TAGS);
    }

    /**
     * Set post tags
     *
     * @param string|null $tags
     * @return PostInterface
     */
    public function setTags(?string $tags): PostInterface
    {
        return $this->setData(PostInterface::TAGS, $tags);
    }

    /**
     * Get post url
     *
     * @return string
     */
    public function getUrl(): string
    {
        return (string)$this->getData(PostInterface::URL);
    }

    /**
     * Set post url
     *
     * @param string $url
     * @return PostInterface
     */
    public function setUrl(string $url): PostInterface
    {
        return $this->setData(PostInterface::URL, $url);
    }
}
