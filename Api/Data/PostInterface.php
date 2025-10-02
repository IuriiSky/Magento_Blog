<?php declare(strict_types=1);

namespace IuriiS\Blog\Api\Data;

/**
 * Interface PostInterface
 *
 * @api
 */
interface PostInterface
{
    public const POST_ID = 'post_id';

    public const AUTHOR_ID = 'author_id';

    public const TITLE = 'title';

    public const CONTENT = 'content';

    public const CREATE_DATE = 'create_date';

    public const UPDATE_DATE = 'update_date';

    public const PUBLICATION_DATE = 'publication_date';

    public const STATUS = 'status';

    public const TOTAL_VIEWS = 'total_views';

    public const TOTAL_LIKES = 'total_likes';

    public const TAGS = 'tags';

    public const URL = 'url';

    /**
     * Get post ID
     *
     * @return int
     */
    public function getPostId(): int;

    /**
     * Set post ID
     *
     * @param int $postId
     * @return PostInterface
     */
    public function setPostId(int $postId): PostInterface;

    /**
     * Get author ID
     *
     * @return int
     */
    public function getAuthorId(): int;

    /**
     * Set author ID
     *
     * @param int $authorId
     * @return PostInterface
     */
    public function setAuthorId(int $authorId): PostInterface;

    /**
     * Get post title
     *
     * @return string
     */
    public function getTitle(): string;

    /**
     * Set post title
     *
     * @param string $title
     * @return PostInterface
     */
    public function setTitle(string $title): PostInterface;

    /**
     * Get post content
     *
     * @return string|null
     */
    public function getContent(): ?string;

    /**
     * Set post content
     *
     * @param string|null $content
     * @return PostInterface
     */
    public function setContent(?string $content): PostInterface;

    /**
     * Get post created day
     *
     * @return string
     */
    public function getCreateDate(): string;

    /**
     * Set post created day
     *
     * @param string $createDate
     * @return PostInterface
     */
    public function setCreateDate(string $createDate): PostInterface;

    /**
     * Get date where post was updated
     *
     * @return string
     */
    public function getUpdateDate(): string;

    /**
     * Set date where post was updated
     *
     * @param string $updateDate
     * @return PostInterface
     */
    public function setUpdateDate(string $updateDate): PostInterface;

    /**
     * Get post publication day
     *
     * @return string|null
     */
    public function getPublicationDate(): ?string;

    /**
     * Set post publication day
     *
     * @param string|null $publicationDate
     * @return PostInterface
     */
    public function setPublicationDate(?string $publicationDate): PostInterface;

    /**
     * Get post status
     *
     * @return int
     */
    public function getStatus(): int;

    /**
     * Set post status
     *
     * @param int $status
     * @return PostInterface
     */
    public function setStatus(int $status): PostInterface;

    /**
     * Get total views of post
     *
     * @return int
     */
    public function getTotaViews(): int;

    /**
     * Set total views of post
     *
     * @param int $totalViews
     * @return PostInterface
     */
    public function setTotalViews(int $totalViews): PostInterface;

    /**
     * Get total user likes of post
     *
     * @return int
     */
    public function getTotalLikes(): int;

    /**
     * Set total user likes of post
     *
     * @param int $totalLikes
     * @return PostInterface
     */
    public function setTotalLikes(int $totalLikes): PostInterface;

    /**
     * Get post tags
     *
     * @return string|null
     */
    public function getTags(): ?string;

    /**
     * Set post tags
     *
     * @param string|null $tags
     * @return PostInterface
     */
    public function setTags(?string $tags): PostInterface;

    /**
     * Get post url
     *
     * @return string
     */
    public function getUrl(): string;

    /**
     * Set post url
     *
     * @param string $url
     * @return PostInterface
     */
    public function setUrl(string $url): PostInterface;
}
