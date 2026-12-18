<?php
/**
 * EnableCustomerGroup
 *
 * @copyright Copyright © 2020 Landofcoder. All rights reserved.
 * @author    landofcoder@gmail.com
 */

namespace Lof\ConfigurableGridView\Model\Config\Source;

class EnableCustomerGroup implements \Magento\Framework\Option\ArrayInterface
{

    /**
     * @var \Magento\Framework\Module\Manager
     */
    protected $moduleManager;

    /**
     * @var \Magento\Customer\Model\ResourceModel\Group\Collection
     */
    protected $customerGroup;


    /**
     * Customer Group constructor.
     * @param ModuleManager $moduleManager
     * @param \Magento\Customer\Model\ResourceModel\Group\Collection $customerGroup
     */
    public function __construct(
        \Magento\Framework\Module\Manager $moduleManager,
        \Magento\Customer\Model\ResourceModel\Group\Collection $customerGroup
    ) {
        $this->moduleManager = $moduleManager;
        $this->customerGroup = $customerGroup;
    }

    /**
     * @return array
     */
    public function toOptionArray()
    {
        if (!$this->moduleManager->isEnabled('Magento_Customer')) {
            return [];
        }
        $customerGroups = $this->customerGroup->toOptionArray();
        array_unshift($customerGroups, [
            'label' => __('ALL GROUPS'),
            'value' => \Magento\Customer\Api\Data\GroupInterface::CUST_GROUP_ALL,
        ]);

        return $customerGroups;
    }
}
