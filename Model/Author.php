<?php declare(strict_types=1);

namespace IuriiS\Blog\Model;

use IuriiS\Blog\Api\Data\AuthorInterface;

/**
 * @api
 */
class Author extends \Magento\Framework\Model\AbstractModel implements AuthorInterface
{
    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        parent::_construct();
        $this->_init(\IuriiS\Blog\Model\ResourceModel\Author::class);
    }

    /**
     * Get author ID
     *
     * @return int
     */
    public function getAuthorId(): int
    {
        return (int)$this->getData(AuthorInterface::AUTHOR_ID);
    }

    /**
     * Set author ID
     *
     * @param int $authorId
     * @return AuthorInterface
     */
    public function setAuthorId(int $authorId): AuthorInterface
    {
        return $this->setData(AuthorInterface::AUTHOR_ID, $authorId);
    }

    /**
     * Get first author name
     *
     * @return string|null
     */
    public function getFirstName(): ?string
    {
        return (string)$this->getData(AuthorInterface::FIRST_NAME);
    }

    /**
     * Set first author name
     *
     * @param string|null $firstName
     * @return AuthorInterface
     */
    public function setFirstName(?string $firstName): AuthorInterface
    {
        return $this->setData(AuthorInterface::FIRST_NAME, $firstName);
    }

    /**
     * Get last author name
     *
     * @return string|null
     */
    public function getLastName(): ?string
    {
        return (string)$this->getData(AuthorInterface::LAST_NAME);
    }

    /**
     * Set last author name
     *
     * @param string|null $lastName
     * @return AuthorInterface
     */
    public function setLastName(?string $lastName): AuthorInterface
    {
        return $this->setData(AuthorInterface::LAST_NAME, $lastName);
    }

    /**
     * Get author nickname
     *
     * @return string|null
     */
    public function getNickname(): ?string
    {
        return (string)$this->getData(AuthorInterface::NICKNAME);
    }

    /**
     * Set author nickname
     *
     * @param string|null $nickName
     * @return AuthorInterface
     */
    public function setNickname(?string $nickName): AuthorInterface
    {
        return $this->setData(AuthorInterface::NICKNAME, $nickName);
    }

    /**
     * Get author email
     *
     * @return string
     */
    public function getEmail(): string
    {
        return (string)$this->getData(AuthorInterface::EMAIL);
    }

    /**
     * Set author email
     *
     * @param string $email
     * @return AuthorInterface
     */
    public function setEmail(string $email): AuthorInterface
    {
        return $this->setData(AuthorInterface::EMAIL, $email);
    }

    /**
     * Get author role
     *
     * @return string
     */
    public function getAuthorRole(): string
    {
        return (string)$this->getData(AuthorInterface::AUTHOR_ROLE);
    }

    /**
     * Set author role
     *
     * @param string $role
     * @return AuthorInterface
     */
    public function setAuthorRole(string $role): AuthorInterface
    {
        return $this->setData(AuthorInterface::AUTHOR_ROLE, $role);
    }

    /**
     * Get total posts written by author
     *
     * @return int
     */
    public function getTotalPosts(): int
    {
        return (int)$this->getData(AuthorInterface::TOTAL_POSTS);
    }

    /**
     * Set total posts written by author
     *
     * @param int $totalPosts
     * @return AuthorInterface
     */
    public function setTotalPosts(int $totalPosts = 0): AuthorInterface
    {
        return $this->setData(AuthorInterface::TOTAL_POSTS, $totalPosts);
    }

    /**
     * Get total views of all author posts
     *
     * @return int
     */
    public function getTotalPostsViews(): int
    {
        return (int)$this->getData(AuthorInterface::TOTAL_POSTS_VIEWS);
    }

    /**
     * Set total views of all author posts
     *
     * @param int $totalPostsViews
     * @return AuthorInterface
     */
    public function setTotalPostsViews(int $totalPostsViews = 0): AuthorInterface
    {
        return $this->setData(AuthorInterface::TOTAL_POSTS_VIEWS, $totalPostsViews);
    }

    /**
     * Get total user likes of all author posts
     *
     * @return int
     */
    public function getTotalPostsLikes(): int
    {
        return (int)$this->getData(AuthorInterface::TOTAL_POSTS_LIKES);
    }

    /**
     * Set total user likes of all author posts
     *
     * @param int $totalPostsLikes
     * @return AuthorInterface
     */
    public function setTotalPostsLikes(int $totalPostsLikes = 0): AuthorInterface
    {
        return $this->setData(AuthorInterface::TOTAL_POSTS_LIKES, $totalPostsLikes);
    }
}
