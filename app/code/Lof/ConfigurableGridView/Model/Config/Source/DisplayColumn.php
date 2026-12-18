<?php
/**
 * DisplayColumn
 *
 * @copyright Copyright © 2020 Landofcoder. All rights reserved.
 * @author    landofcoder@gmail.com
 */

namespace Lof\ConfigurableGridView\Model\Config\Source;


class DisplayColumn implements \Magento\Framework\Option\ArrayInterface
{

    /**
     * @return array|array[]
     */
    public function toOptionArray()
    {
        return [
            [
                'value' => '0',
                'label' => __('Availability')
            ],
            [
                'value' => '1',
                'label' => __('Sku')
            ],
            [
                'value' => '2',
                'label' => __('Subtotal')
            ],
            [
                'value' => '3',
                'label' => __('Unit Price')
            ]
        ];
    }

    /**
     * @return array
     */
    public function toArray()
    {
        return [
            '0' => __('Availability'),
            '1' => __('Sku'),
            '2' => __('Subtotal'),
            '3' => __('Unit Price')
        ];
    }
}
