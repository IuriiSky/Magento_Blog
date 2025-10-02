<?php declare(strict_types=1);

namespace IuriiS\Blog\Api\Data;

/**
 * Interface AuthorInterface
 *
 * @api
 */
interface AuthorInterface
{
    public const AUTHOR_ID = 'author_id';

    public const FIRST_NAME = 'first_name';

    public const LAST_NAME = 'last_name';

    public const NICKNAME = 'nickname';

    public const EMAIL = 'email';

    public const AUTHOR_ROLE = 'author_role';

    public const TOTAL_POSTS = 'total_posts';

    public const TOTAL_POSTS_VIEWS = 'total_posts_views';

    public const TOTAL_POSTS_LIKES = 'total_posts_likes';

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
     * @return AuthorInterface
     */
    public function setAuthorId(int $authorId): AuthorInterface;

    /**
     * Get author first name
     *
     * @return string|null
     */
    public function getFirstName(): ?string;

    /**
     * Set author first name
     *
     * @param string|null $firstName
     * @return AuthorInterface
     */
    public function setFirstName(?string $firstName): AuthorInterface;

    /**
     * Get author last name
     *
     * @return string|null
     */
    public function getLastName(): ?string;

    /**
     * Set author last name
     *
     * @param string|null $lastName
     * @return AuthorInterface
     */
    public function setLastName(?string $lastName): AuthorInterface;

    /**
     * Get author nickname
     *
     * @return string|null
     */
    public function getNickname(): ?string;

    /**
     * Set author nickname
     *
     * @param string|null $nickName
     * @return AuthorInterface
     */
    public function setNickname(?string $nickName): AuthorInterface;

    /**
     * Get author email
     *
     * @return string
     */
    public function getEmail(): string;

    /**
     * Set author email
     *
     * @param string $email
     * @return AuthorInterface
     */
    public function setEmail(string $email): AuthorInterface;

    /**
     * Get author roel
     *
     * @return string
     */
    public function getAuthorRole(): string;

    /**
     * Set author role
     *
     * @param string $role
     * @return AuthorInterface
     */
    public function setAuthorRole(string $role): AuthorInterface;

    /**
     * Get total posts written by author
     *
     * @return int
     */
    public function getTotalPosts(): int;

    /**
     * Set total posts written by author
     *
     * @param int $totalPosts
     * @return AuthorInterface
     */
    public function setTotalPosts(int $totalPosts): AuthorInterface;

    /**
     * Get total views of all author posts
     *
     * @return int
     */
    public function getTotalPostsViews(): int;

    /**
     * Set total views of all author posts
     *
     * @param int $totalPostsViews
     * @return AuthorInterface
     */
    public function setTotalPostsViews(int $totalPostsViews): AuthorInterface;

    /**
     * Get total user likes of all author posts
     *
     * @return int
     */
    public function getTotalPostsLikes(): int;

    /**
     * Set total user likes of all author posts
     *
     * @param int $totalPostsLikes
     * @return AuthorInterface
     */
    public function setTotalPostsLikes(int $totalPostsLikes): AuthorInterface;
}
