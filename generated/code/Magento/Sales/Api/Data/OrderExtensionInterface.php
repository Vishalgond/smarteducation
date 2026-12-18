<?php
namespace Magento\Sales\Api\Data;

/**
 * ExtensionInterface class for @see \Magento\Sales\Api\Data\OrderInterface
 */
interface OrderExtensionInterface extends \Magento\Framework\Api\ExtensionAttributesInterface
{
    /**
     * @return \Magento\Sales\Api\Data\ShippingAssignmentInterface[]|null
     */
    public function getShippingAssignments();

    /**
     * @param \Magento\Sales\Api\Data\ShippingAssignmentInterface[] $shippingAssignments
     * @return $this
     */
    public function setShippingAssignments($shippingAssignments);

    /**
     * @return \Magento\Payment\Api\Data\PaymentAdditionalInfoInterface[]|null
     */
    public function getPaymentAdditionalInfo();

    /**
     * @param \Magento\Payment\Api\Data\PaymentAdditionalInfoInterface[] $paymentAdditionalInfo
     * @return $this
     */
    public function setPaymentAdditionalInfo($paymentAdditionalInfo);

    /**
     * @return \Magento\Tax\Api\Data\OrderTaxDetailsAppliedTaxInterface[]|null
     */
    public function getAppliedTaxes();

    /**
     * @param \Magento\Tax\Api\Data\OrderTaxDetailsAppliedTaxInterface[] $appliedTaxes
     * @return $this
     */
    public function setAppliedTaxes($appliedTaxes);

    /**
     * @return \Magento\Tax\Api\Data\OrderTaxDetailsItemInterface[]|null
     */
    public function getItemAppliedTaxes();

    /**
     * @param \Magento\Tax\Api\Data\OrderTaxDetailsItemInterface[] $itemAppliedTaxes
     * @return $this
     */
    public function setItemAppliedTaxes($itemAppliedTaxes);

    /**
     * @return boolean|null
     */
    public function getConvertingFromQuote();

    /**
     * @param boolean $convertingFromQuote
     * @return $this
     */
    public function setConvertingFromQuote($convertingFromQuote);

    /**
     * @return \Magento\GiftMessage\Api\Data\MessageInterface|null
     */
    public function getGiftMessage();

    /**
     * @param \Magento\GiftMessage\Api\Data\MessageInterface $giftMessage
     * @return $this
     */
    public function setGiftMessage(\Magento\GiftMessage\Api\Data\MessageInterface $giftMessage);

    /**
     * @return string|null
     */
    public function getPickupLocationCode();

    /**
     * @param string $pickupLocationCode
     * @return $this
     */
    public function setPickupLocationCode($pickupLocationCode);

    /**
     * @return int|null
     */
    public function getNotificationSent();

    /**
     * @param int $notificationSent
     * @return $this
     */
    public function setNotificationSent($notificationSent);

    /**
     * @return int|null
     */
    public function getSendNotification();

    /**
     * @param int $sendNotification
     * @return $this
     */
    public function setSendNotification($sendNotification);

    /**
     * @return string|null
     */
    public function getShippingArrivalDate();

    /**
     * @param string $shippingArrivalDate
     * @return $this
     */
    public function setShippingArrivalDate($shippingArrivalDate);

    /**
     * @return string|null
     */
    public function getShippingArrivalComments();

    /**
     * @param string $shippingArrivalComments
     * @return $this
     */
    public function setShippingArrivalComments($shippingArrivalComments);

    /**
     * @return float|null
     */
    public function getBaseOscGiftWrap();

    /**
     * @param float $baseOscGiftWrap
     * @return $this
     */
    public function setBaseOscGiftWrap($baseOscGiftWrap);

    /**
     * @return float|null
     */
    public function getOscGiftWrap();

    /**
     * @param float $oscGiftWrap
     * @return $this
     */
    public function setOscGiftWrap($oscGiftWrap);

    /**
     * @return string|null
     */
    public function getOscGiftWrapType();

    /**
     * @param string $oscGiftWrapType
     * @return $this
     */
    public function setOscGiftWrapType($oscGiftWrapType);

    /**
     * @return float|null
     */
    public function getBaseOscGiftWrapConfig();

    /**
     * @param float $baseOscGiftWrapConfig
     * @return $this
     */
    public function setBaseOscGiftWrapConfig($baseOscGiftWrapConfig);

    /**
     * @return float|null
     */
    public function getOscGiftWrapConfig();

    /**
     * @param float $oscGiftWrapConfig
     * @return $this
     */
    public function setOscGiftWrapConfig($oscGiftWrapConfig);
}
