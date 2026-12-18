<?php
/**
 * Add
 *
 * @copyright Copyright © 2020 Landofcoder. All rights reserved.
 * @author    landofcoder@gmail.com
 */

namespace Lof\ConfigurableGridView\Controller\Quote;

/**
 * Class Add
 *
 * @package Lof\ConfigurableGridView\Controller\Quote
 */
class Add extends \Magento\Framework\App\Action\Action {
    /**
     * @var \Magento\Checkout\Model\Session
     */
    protected $_checkoutSession;

    /**
     * @var \Magento\Catalog\Api\ProductRepositoryInterface
     */
    protected $productRepository;

    /**
     * @var \Lof\ConfigurableGridView\Model\RequestForQuote\Model\Cart
     */
    protected $cart;

    /**
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    protected $_storeManager;

    /**
     * @var \Magento\Framework\Controller\Result\JsonFactory
     */
    protected $resultJsonFactory;

    /**
     * @var \Magento\Framework\Data\Form\FormKey
     */
    protected $formKey;

    /**
     * Add constructor.
     *
     * @param \Magento\Framework\App\Action\Context                      $context
     * @param \Magento\Catalog\Api\ProductRepositoryInterface            $productRepository
     * @param \Magento\Checkout\Model\Session                            $checkoutSession
     * @param \Lof\ConfigurableGridView\Model\RequestForQuote\Model\Cart $cart
     * @param \Magento\Store\Model\StoreManagerInterface                 $_storeManager
     * @param \Magento\Framework\Controller\Result\JsonFactory           $resultJsonFactory
     * @param \Magento\Framework\Data\Form\FormKey                       $formKey
     */
    public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository,
        \Magento\Checkout\Model\Session $checkoutSession,
        \Lof\ConfigurableGridView\Model\RequestForQuote\Model\Cart $cart,
        \Magento\Store\Model\StoreManagerInterface $_storeManager,
        \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory,
        \Magento\Framework\Data\Form\FormKey $formKey
    )
    {
        parent::__construct($context);
        $this->productRepository = $productRepository;
        $this->_checkoutSession  = $checkoutSession;
        $this->cart              = $cart;
        $this->_storeManager     = $_storeManager;
        $this->resultJsonFactory = $resultJsonFactory;
        $this->formKey           = $formKey;
    }

    /**
     * @return \Magento\Framework\App\ResponseInterface|\Magento\Framework\Controller\Result\Redirect|\Magento\Framework\Controller\ResultInterface|void
     */
    public function execute()
    {
        $result = $this->resultJsonFactory->create();
        $items  = $this->getRequest()->getParam('items');

        if ($items) {
            try {
                $ids = array_column($items, 'id');
                foreach ($items as $item) {
                    $attributes      = $item['attributes'];
                    $super_attribute = [];
                    foreach ($attributes as $attribute) {
                        $super_attribute[$attribute['attributeId']] = $attribute['attributeValue'];
                    }

                    $productId = intval($item['configurableProductId']);
                    $params    = [
                        'product'                      => $productId,
                        'selected_configurable_option' => '',
                        'related_product'              => '',
                        'item'                         => $productId,
                        'form_key'                     => $this->formKey->getFormKey(),
                        'super_attribute'              => $super_attribute,
                        'qty'                          => intval($item['qty']),
                    ];

                    $product = $this->_initProduct($productId);
                    $this->cart->addProduct($product, $params);
                    $this->cart->save();

                    $this->_eventManager->dispatch(
                        'lof_rfq_controller_cart_add',
                        ['mage_cart' => $this->cart, 'product' => $product]
                    );
                }

                $this->messageManager->addSuccessMessage(sprintf(__('%s product(s) added to quote!'), count($items)));
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('Some products are out of stock or does not allow add to cart. Please try again!'));
            }
            return $result->setData($ids);
        } else {
            $this->messageManager->addErrorMessage(__('No product added to quote!'));
        }

        return $result;
    }

    /**
     * @return bool|\Magento\Catalog\Api\Data\ProductInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    protected function _initProduct($productId)
    {
        if ($productId) {
            $storeId = $this->_storeManager->getStore()->getId();
            try {
                return $this->productRepository->getById($productId, false, $storeId);
            } catch (\Magento\Framework\Exception\NoSuchEntityException $e) {
                return false;
            }
        }

        return false;
    }
}
