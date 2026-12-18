<?php

namespace MageArray\MatrixRates\Model\ResourceModel\Carrier\Matrixrate;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

/**
 * Class Collection
 * @package MageArray\MatrixRates\Model\ResourceModel\Matrixrate
 */
class Collection extends AbstractCollection
{
    /**
     *
     */
    protected function _construct()
    {
        $this->_init(
            'MageArray\MatrixRates\Model\Carrier\Matrixrate',
            'MageArray\MatrixRates\Model\ResourceModel\Carrier\Matrixrate'
        );
    }
}
