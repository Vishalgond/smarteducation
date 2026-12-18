<?php
namespace Magento\Sales\Api\Data;

/**
 * Extension class for @see \Magento\Sales\Api\Data\OrderInterface
 */
class OrderExtension extends \Magento\Framework\Api\AbstractSimpleObject implements OrderExtensionInterface
{
    /**
     * @return \Magento\Sales\Api\Data\ShippingAssignmentInterface[]|null
     */
    public function getShippingAssignments()
    {
        return $this->_get('shipping_assignments');
    }

    /**
     * @param \Magento\Sales\Api\Data\ShippingAssignmentInterface[] $shippingAssignments
     * @return $this
     */
    public function setShippingAssignments($shippingAssignments)
    {
        $this->setData('shipping_assignments', $shippingAssignments);
        return $this;
    }

    /**
     * @return \Magento\Payment\Api\Data\PaymentAdditionalInfoInterface[]|null
     */
    public function getPaymentAdditionalInfo()
    {
        return $this->_get('payment_additional_info');
    }

    /**
     * @param \Magento\Payment\Api\Data\PaymentAdditionalInfoInterface[] $paymentAdditionalInfo
     * @return $this
     */
    public function setPaymentAdditionalInfo($paymentAdditionalInfo)
    {
        $this->setData('payment_additional_info', $paymentAdditionalInfo);
        return $this;
    }

    /**
     * @return \Magento\Tax\Api\Data\OrderTaxDetailsAppliedTaxInterface[]|null
     */
    public function getAppliedTaxes()
    {
        return $this->_get('applied_taxes');
    }

    /**
     * @param \Magento\Tax\Api\Data\OrderTaxDetailsAppliedTaxInterface[] $appliedTaxes
     * @return $this
     */
    public function setAppliedTaxes($appliedTaxes)
    {
        $this->setData('applied_taxes', $appliedTaxes);
        return $this;
    }

    /**
     * @return \Magento\Tax\Api\Data\OrderTaxDetailsItemInterface[]|null
     */
    public function getItemAppliedTaxes()
    {
        return $this->_get('item_applied_taxes');
    }

    /**
     * @param \Magento\Tax\Api\Data\OrderTaxDetailsItemInterface[] $itemAppliedTaxes
     * @return $this
     */
    public function setItemAppliedTaxes($itemAppliedTaxes)
    {
        $this->setData('item_applied_taxes', $itemAppliedTaxes);
        return $this;
    }

    /**
     * @return boolean|null
     */
    public function getConvertingFromQuote()
    {
        return $this->_get('converting_from_quote');
    }

    /**
     * @param boolean $convertingFromQuote
     * @return $this
     */
    public function setConvertingFromQuote($convertingFromQuote)
    {
        $this->setData('converting_from_quote', $convertingFromQuote);
        return $this;
    }

    /**
     * @return \Magento\GiftMessage\Api\Data\MessageInterface|null
     */
    public function getGiftMessage()
    {
        return $this->_get('gift_message');
    }

    /**
     * @param \Magento\GiftMessage\Api\Data\MessageInterface $giftMessage
     * @return $this
     */
    public function setGiftMessage(\Magento\GiftMessage\Api\Data\MessageInterface $giftMessage)
    {
        $this->setData('gift_message', $giftMessage);
        return $this;
    }

    /**
     * @return string|null
     */
    public function getPickupLocationCode()
    {
        return $this->_get('pickup_location_code');
    }

    /**
     * @param string $pickupLocationCode
     * @return $this
     */
    public function setPickupLocationCode($pickupLocationCode)
    {
        $this->setData('pickup_location_code', $pickupLocationCode);
        return $this;
    }

    /**
     * @return int|null
     */
    public function getNotificationSent()
    {
        return $this->_get('notification_sent');
    }

    /**
     * @param int $notificationSent
     * @return $this
     */
    public function setNotificationSent($notificationSent)
    {
        $this->setData('notification_sent', $notificationSent);
        return $this;
    }

    /**
     * @return int|null
     */
    public function getSendNotification()
    {
        return $this->_get('send_notification');
    }

    /**
     * @param int $sendNotification
     * @return $this
     */
    public function setSendNotification($sendNotification)
    {
        $this->setData('send_notification', $sendNotification);
        return $this;
    }

    /**
     * @return string|null
     */
    public function getShippingArrivalDate()
    {
        return $this->_get('shipping_arrival_date');
    }

    /**
     * @param string $shippingArrivalDate
     * @return $this
     */
    public function setShippingArrivalDate($shippingArrivalDate)
    {
        $this->setData('shipping_arrival_date', $shippingArrivalDate);
        return $this;
    }

    /**
     * @return string|null
     */
    public function getShippingArrivalComments()
    {
        return $this->_get('shipping_arrival_comments');
    }

    /**
     * @param string $shippingArrivalComments
     * @return $this
     */
    public function setShippingArrivalComments($shippingArrivalComments)
    {
        $this->setData('shipping_arrival_comments', $shippingArrivalComments);
        return $this;
    }

    /**
     * @return float|null
     */
    public function getBaseOscGiftWrap()
    {
        return $this->_get('base_osc_gift_wrap');
    }

    /**
     * @param float $baseOscGiftWrap
     * @return $this
     */
    public function setBaseOscGiftWrap($baseOscGiftWrap)
    {
        $this->setData('base_osc_gift_wrap', $baseOscGiftWrap);
        return $this;
    }

    /**
     * @return float|null
     */
    public function getOscGiftWrap()
    {
        return $this->_get('osc_gift_wrap');
    }

    /**
     * @param float $oscGiftWrap
     * @return $this
     */
    public function setOscGiftWrap($oscGiftWrap)
    {
        $this->setData('osc_gift_wrap', $oscGiftWrap);
        return $this;
    }

    /**
     * @return string|null
     */
    public function getOscGiftWrapType()
    {
        return $this->_get('osc_gift_wrap_type');
    }

    /**
     * @param string $oscGiftWrapType
     * @return $this
     */
    public function setOscGiftWrapType($oscGiftWrapType)
    {
        $this->setData('osc_gift_wrap_type', $oscGiftWrapType);
        return $this;
    }

    /**
     * @return float|null
     */
    public function getBaseOscGiftWrapConfig()
    {
        return $this->_get('base_osc_gift_wrap_config');
    }

    /**
     * @param float $baseOscGiftWrapConfig
     * @return $this
     */
    public function setBaseOscGiftWrapConfig($baseOscGiftWrapConfig)
    {
        $this->setData('base_osc_gift_wrap_config', $baseOscGiftWrapConfig);
        return $this;
    }

    /**
     * @return float|null
     */
    public function getOscGiftWrapConfig()
    {
        return $this->_get('osc_gift_wrap_config');
    }

    /**
     * @param float $oscGiftWrapConfig
     * @return $this
     */
    public function setOscGiftWrapConfig($oscGiftWrapConfig)
    {
        $this->setData('osc_gift_wrap_config', $oscGiftWrapConfig);
        return $this;
    }
}
