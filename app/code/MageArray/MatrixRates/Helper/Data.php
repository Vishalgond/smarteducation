<?php
namespace MageArray\MatrixRates\Helper;

class Data extends \Magento\Framework\App\Helper\AbstractHelper
{

    const XML_PATH_ZIPCODE_RANGE = 'carriers/matrixrates/zipcode_range';
    
    public function __construct(
        \Magento\Framework\App\Helper\Context $context
    ) {
        $this->_scopeConfig = $context->getScopeConfig();
        parent::__construct($context);
    }
    
    public function useZipcodeRange($store = null)
    {
        return $this->_scopeConfig->getValue(
            self::XML_PATH_ZIPCODE_RANGE,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE,
            $store
        );
    }
}
