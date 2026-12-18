<?php

namespace MageArray\MatrixRates\Block\Adminhtml\Carrier\Matrixrate;

class Grid extends \Magento\Backend\Block\Widget\Grid\Extended
{
    /**
     * Website filter
     *
     * @var int
     */
    protected $_websiteId;

    /**
     * Condition filter
     *
     * @var string
     */
    protected $_conditionName;

    /**
     * @var \MageArray\MatrixRates\Model\Carrier\Matrixrate
     */
    protected $matrixrate;

    /**
     * @var \MageArray\MatrixRates\Model\ResourceModel\Carrier\Matrixrate\CollectionFactory
     */
    protected $_collectionFactory;

    /**
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Backend\Helper\Data $backendHelper
     * @param \MageArray\MatrixRates\Model\ResourceModel\Carrier\Matrixrate\CollectionFactory $collectionFactory
     * @param \MageArray\MatrixRates\Model\Carrier\Matrixrate $matrixrate
     * @param array $data
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Backend\Helper\Data $backendHelper,
        \MageArray\MatrixRates\Model\ResourceModel\Carrier\Matrixrate\CollectionFactory $collectionFactory,
        \MageArray\MatrixRates\Model\Carrier\Matrixrate $matrixrate,
        array $data = []
    ) {
        $this->_collectionFactory = $collectionFactory;
        $this->_matrixrate = $matrixrate;
        parent::__construct($context, $backendHelper, $data);
    }

    /**
     * Define grid properties
     *
     * @return void
     */
    protected function _construct()
    {
        parent::_construct();
        $this->setId('shippingMatrixrateGrid');
        $this->_exportPageSize = 10000;
    }

    /**
     * Set current website
     *
     * @param int $websiteId
     * @return $this
     */
    public function setWebsiteId($websiteId)
    {
        $this->_websiteId = $this->_storeManager->getWebsite($websiteId)->getId();
        return $this;
    }

    /**
     * Retrieve current website id
     *
     * @return int
     */
    public function getWebsiteId()
    {
        if ($this->_websiteId === null) {
            $this->_websiteId = $this->_storeManager->getWebsite()->getId();
        }
        return $this->_websiteId;
    }

    /**
     * Set current website
     *
     * @param string $name
     * @return $this
     */
    public function setConditionName($name)
    {
        $this->_conditionName = $name;
        return $this;
    }

    /**
     * Retrieve current website id
     *
     * @return int
     */
    public function getConditionName()
    {
        return $this->_conditionName;
    }

    protected function _prepareCollection()
    {
        $collection = $this->_collectionFactory->create();
        $collection->addFieldToFilter('condition_name', $this->getConditionName());
        $collection->addFieldToFilter('website_id', $this->getWebsiteId());

        $this->setCollection($collection);

        return parent::_prepareCollection();
    }

    /**
     * Prepare table columns
     *
     * @return \Magento\Backend\Block\Widget\Grid\Extended
     */
    protected function _prepareColumns()
    {
        $this->addColumn(
            'dest_country_id',
            [
                'header' => __('Country'),
                'index' => 'dest_country_id',
                'default' => '*'
            ]
        );

        $this->addColumn(
            'dest_region_id',
            [
                'header' => __('Region/State'),
                'index' => 'dest_region_id',
                'default' => '*'
            ]
        );

        $this->addColumn(
            'dest_zip',
            [
                'header' => __('Zip/Postal Code From'),
                'index' => 'dest_zip',
                'default' => '*'
            ]
        );

        $this->addColumn(
            'dest_zip_to',
            [
                'header' => __('Zip/Postal Code To'),
                'index' => 'dest_zip_to',
                'default' => '*'
            ]
        );

        $label = $this->_matrixrate
            ->getCode('condition_name_short', $this->getConditionName());
        $this->addColumn(
            'condition_from_value',
            [
                'header' => $label." From",
                'index' => 'condition_from_value'
            ]
        );
        $this->addColumn(
            'condition_to_value',
            [
                'header' => $label." To",
                'index' => 'condition_to_value'
            ]
        );

        $this->addColumn(
            'price',
            [
                'header' => __('Shipping Price'),
                'index' => 'price']
        );
        $this->addColumn(
            'delivery_type',
            [
                'header' => __('Delivery Type'),
                'index' => 'delivery_type'
            ]
        );

        return parent::_prepareColumns();
    }
}
