<?php
/**
 * Copyright © landofcoder All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Lof\ConfigurableGridView\Helper;

use Magento\CatalogInventory\Api\StockStateInterface;
use Magento\Customer\Model\Group;
use Magento\Customer\Model\SessionFactory;
use Magento\Framework\App\Helper\Context;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;

class Data extends \Magento\Framework\App\Helper\AbstractHelper
{
    /**
     * @var StoreManagerInterface
     */
    protected $storeManager;

    /**
     * @var StockStateInterface
     */
    protected $stockState;

    /**
     * @var \Magento\Customer\Model\SessionFactory
     */
    protected $customerSession;


    /**
     * @param Context $context
     */
    public function __construct(
        Context $context,
        StoreManagerInterface $storeManager,
        StockStateInterface $stockState,
        SessionFactory $customerSession
    ) {
        parent::__construct($context);
        $this->customerSession = $customerSession;
        $this->storeManager = $storeManager;
        $this->stockState = $stockState;
    }


    /**
     * @param $productId
     * @param null $websiteId
     * @return float
     */
    public function getStockQty($productId, $websiteId = null)
    {
        return $this->stockState->getStockQty($productId, $websiteId);
    }

    /**
     * @param $path
     * @param null $storeId
     * @return bool
     */
    public function getFlagConfig($path, $storeId = null)
    {
        return $this->scopeConfig->isSetFlag($path, ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * @param $path
     * @param null $storeId
     * @return mixed
     */
    public function getValueConfig($path, $storeId = null)
    {
        return $this->scopeConfig->getValue($path, ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * @return bool
     */
    public function isActive()
    {
        return $this->getFlagConfig('lofconfigurablegridview/general/enabled');
    }

    /**
     * @return bool
     */
    public function isEnabled()
    {
        $customerGroups = !empty($this->getCustomerGroup()) ? $this->getCustomerGroup() : [];
        if ($this->isActive()) {
            if (in_array(Group::CUST_GROUP_ALL, $customerGroups)
                || in_array($this->getGroupCustomerId(), $customerGroups)) {
                return true;
            }
        }
        return false;
    }

    /**
     * @return int
     */
    public function getGroupCustomerId()
    {
        $customer = $this->customerSession->create();
        $groupId = 0;
        if ($customer->isLoggedIn()) {
            $groupId = $customer->getCustomer()->getGroupId();
        }
        return $groupId;
    }

    /**
     * @return mixed
     */
    public function getCustomerGroup()
    {
        $customerGroup = $this->getValueConfig('lofconfigurablegridview/general/enable_customer_group');
        if ($customerGroup != '') {
            return explode(',', $customerGroup);
        }
    }

    /**
     * @return bool
     */
    public function getShowTotalSummary()
    {
        return $this->getFlagConfig('lofconfigurablegridview/grid_table_settings/total_summary');
    }

    /**
     * @return mixed
     */
    public function getShowColumnMobile()
    {
        return $this->getValueConfig('lofconfigurablegridview/grid_table_settings/hide_column_on_Mobile');
    }

    /**
     * @return mixed
     */
    public function getShowColumnDesktop()
    {
        return $this->getValueConfig('lofconfigurablegridview/grid_table_settings/hide_column_on_desktop');
    }

    /**
     * @return mixed
     */
    public function getShowColumnTablet()
    {
        return $this->getValueConfig('lofconfigurablegridview/grid_table_settings/hide_column_on_tablet');
    }
}
