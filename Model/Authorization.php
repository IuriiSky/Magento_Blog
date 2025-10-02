<?php declare(strict_types=1);

namespace IuriiS\Blog\Model;

class Authorization
{
    public const ACTION_BLOG_POST_SAVE = 'IuriiS_Blog::save';

    public const ACTION_BLOG_POST_EDIT = 'IuriiS_Blog::edit';

    /**
     * @var \Magento\Framework\AuthorizationInterface $authorization
     */
    private \Magento\Framework\AuthorizationInterface $authorization;

    /**
     * @param \Magento\Framework\AuthorizationInterface $authorization
     */
    public function __construct(
        \Magento\Framework\AuthorizationInterface $authorization
    ) {
        $this->authorization = $authorization;
    }

    /**
     * Check if resource is available for admin user
     *
     * @param string $alcResource
     * @return bool
     */
    public function isAllowed(string $alcResource): bool
    {
        return $this->authorization->isAllowed($alcResource);
    }
}
