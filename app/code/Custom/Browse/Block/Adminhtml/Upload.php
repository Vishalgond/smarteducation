<?php

namespace Custom\Browse\Block\Adminhtml;

use Magento\Backend\Block\Template;

class Upload extends Template
{
    protected $_formKey;

    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Framework\Data\Form\FormKey $formKey,
        array $data = []
    ) {
        $this->_formKey = $formKey;
        parent::__construct($context, $data);
    }

    public function getFormAction()
    {
        return $this->getUrl('custom_browse/index/upload', ['_secure' => true]);
    }

    public function getFormKey()
    {
        return $this->_formKey->getFormKey();
    }
}
