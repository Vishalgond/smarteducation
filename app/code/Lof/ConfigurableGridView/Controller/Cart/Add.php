<?php
/**
 * Add
 *
 * @copyright Copyright © 2020 Landofcoder. All rights reserved.
 * @author    landofcoder@gmail.com
 */
namespace Lof\ConfigurableGridView\Controller\Cart;

/**
 * Class Add
 * @package Lof\ConfigurableGridView\Controller\Cart
 */
class Add extends \Magento\Framework\App\Action\Action {

    /**
     * @var \Magento\Framework\Controller\Result\JsonFactory
     */
    protected $resultJsonFactory;

    /**
     * @var \Magento\Framework\Data\Form\FormKey
     */
    protected $formKey;

    /**
     * @var \Magento\Checkout\Model\Cart
     */
    protected $cart;

    /**
     * @var \Magento\Catalog\Model\ProductFactory
     */
    protected $_productFactory;

    /**
     * Add constructor.
     *
     * @param \Magento\Framework\App\Action\Context            $context
     * @param \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory
     * @param \Magento\Framework\Data\Form\FormKey             $formKey
     * @param \Magento\Checkout\Model\Cart                     $cart
     * @param \Magento\Catalog\Model\ProductFactory            $productFactory
     */
    public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory,
        \Magento\Framework\Data\Form\FormKey $formKey,
        \Magento\Checkout\Model\Cart $cart,
        \Magento\Catalog\Model\ProductFactory $productFactory
    )
    {
        $this->resultJsonFactory = $resultJsonFactory;
        $this->formKey           = $formKey;
        $this->cart              = $cart;
        $this->_productFactory   = $productFactory;

        parent::__construct($context);
    }

    /**
     * @return \Magento\Framework\App\ResponseInterface|\Magento\Framework\Controller\Result\Json|\Magento\Framework\Controller\ResultInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function execute()
    {
        $result = $this->resultJsonFactory->create();
        $items  = $this->getRequest()->getParam('items');

        if ($items) {
            try {
                $ids = array_column($items, 'id');
                foreach ($items as $item) {
                    $productId = intval($item['id']);
                    $params    = [
                        'form_key' => $this->formKey->getFormKey(),
                        'product'  => $productId,
                        'qty'      => intval($item['qty']),
                    ];
                    $product   = $this->_productFactory->create()->load($item['id']);
                    $this->cart->addProduct($product, $params);
                }

                $this->cart->save();

                $this->messageManager->addSuccessMessage(sprintf(__('%s product(s) added to cart!'), count($items)));
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('Some products are out of stock or does not allow add to cart. Please try again!'));
                $this->messageManager->addErrorMessage($e->getMessage());
            }
            return $result->setData($ids);
        } else {
            $this->messageManager->addErrorMessage(__('No product added to cart!'));
        }

        return $result;
    }
}
