<?php declare(strict_types=1);

namespace IuriiS\Blog\Block\Link;

class BlogLink extends \Magento\Framework\View\Element\Html\Link\Current
{
    /**
     * @var \IuriiS\Blog\Helper\Configs $helperConfigs
     */
    protected \IuriiS\Blog\Helper\Configs $helperConfigs;

    /**
     * @param \IuriiS\Blog\Helper\Configs $helperConfigs
     * @param \Magento\Framework\View\Element\Template\Context $context
     * @param \Magento\Framework\App\DefaultPathInterface $defaultPath
     * @param array $data
     */
    public function __construct(
        \IuriiS\Blog\Helper\Configs $helperConfigs,
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Framework\App\DefaultPathInterface $defaultPath,
        array $data = []
    ) {
        $this->helperConfigs = $helperConfigs;
        parent::__construct($context, $defaultPath, $data);
    }

    /**
     * @return string
     */
    public function toHtml(): string
    {
        $configValues = explode(',', $this->helperConfigs->getShowPlaces());

        $blockArgument = $this->getData('display');

        if (in_array($blockArgument, $configValues, true)) {
            return parent::toHtml();
        }

        return '';
    }

    /**
     * @return string|null
     */
    public function getPath(): ?string
    {
        return $this->helperConfigs->getLinkUrlPath();
    }

    /**
     * @return \Magento\Framework\Phrase|string
     */
    public function getLabel(): \Magento\Framework\Phrase|string
    {
        return __($this->helperConfigs->getLinkTitle());
    }
}
