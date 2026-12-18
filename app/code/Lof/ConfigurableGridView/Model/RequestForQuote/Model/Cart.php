<?php

namespace Lof\ConfigurableGridView\Model\RequestForQuote\Model;

/**
 * Class Cart
 */
class Cart extends \Lof\ConfigurableGridView\Model\DependencyInjection\Expected
{
	/**
	 * RFQ Cart constructor.
	 *
	 * @param \Magento\Framework\ObjectManagerInterface $objectManagerInterface
	 * @param string                                    $name
	 */
    public function __construct(
        \Magento\Framework\ObjectManagerInterface $objectManagerInterface,
        $name = ''
    ) {
        parent::__construct($objectManagerInterface, \Lof\RequestForQuote\Model\Cart::class);
    }
}
