<?php
/**
 * Configurable
 *
 * @copyright Copyright © 2020 Landofcoder. All rights reserved.
 * @author    landofcoder@gmail.com
 */

namespace Lof\ConfigurableGridView\Block\Product\Renderer;

use Lof\ConfigurableGridView\Helper\Data as GridViewData;
use Magento\Catalog\Block\Product\Context;
use Magento\Catalog\Helper\Product as CatalogProduct;
use Magento\Catalog\Model\Product\Image\UrlBuilder;
use Magento\ConfigurableProduct\Helper\Data;
use Magento\ConfigurableProduct\Model\ConfigurableAttributeData;
use Magento\Customer\Helper\Session\CurrentCustomer;
use Magento\Framework\Json\EncoderInterface;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Framework\Stdlib\ArrayUtils;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Swatches\Helper\Data as SwatchData;
use Magento\Swatches\Helper\Media;
use Magento\Swatches\Model\SwatchAttributesProvider;
use Magento\Catalog\Helper\Image;
use Magento\Catalog\Model\ProductFactory;

class Configurable extends \Magento\Swatches\Block\Product\Renderer\Configurable
{
    const LOF_SWATCH_RENDERER_TEMPLATE = 'Lof_ConfigurableGridView::product/view/renderer.phtml';

    const LOF_CONFIGURABLE_RENDERER_TEMPLATE = 'Lof_ConfigurableGridView::product/view/type/options/configurable.phtml';

    /**
     * @var GridViewData
     */
    protected $_helperData;

    /**
     * @var StoreManagerInterface
     */
    protected $storeManager;

    protected $_productAttributes = [];

    protected $imageHelper;

    protected $productFactory;

    /**
     * Configurable constructor.
     * @param Context $context
     * @param ArrayUtils $arrayUtils
     * @param EncoderInterface $jsonEncoder
     * @param Data $helper
     * @param CatalogProduct $catalogProduct
     * @param CurrentCustomer $currentCustomer
     * @param PriceCurrencyInterface $priceCurrency
     * @param ConfigurableAttributeData $configurableAttributeData
     * @param SwatchData $swatchHelper
     * @param Media $swatchMediaHelper
     * @param GridViewData $helperData
     * @param StoreManagerInterface $storeManager
     * @param Image $imageHelper
     * @param ProductFactory $productFactory
     * @param SwatchAttributesProvider|null $swatchAttributesProvider
     * @param UrlBuilder|null $imageUrlBuilder
     * @param array $data
     */
    public function __construct(
        Context $context,
        ArrayUtils $arrayUtils,
        EncoderInterface $jsonEncoder,
        Data $helper,
        CatalogProduct $catalogProduct,
        CurrentCustomer $currentCustomer,
        PriceCurrencyInterface $priceCurrency,
        ConfigurableAttributeData $configurableAttributeData,
        SwatchData $swatchHelper,
        Media $swatchMediaHelper,
        GridViewData $helperData,
        StoreManagerInterface $storeManager,
        Image $imageHelper,
        ProductFactory $productFactory,
        SwatchAttributesProvider $swatchAttributesProvider = null,
        UrlBuilder $imageUrlBuilder = null,
        array $data = []
    ) {
        parent::__construct(
            $context,
            $arrayUtils,
            $jsonEncoder,
            $helper,
            $catalogProduct,
            $currentCustomer,
            $priceCurrency,
            $configurableAttributeData,
            $swatchHelper,
            $swatchMediaHelper,
            $data,
            $swatchAttributesProvider,
            $imageUrlBuilder
        );
        $this->storeManager = $storeManager;
        $this->_helperData = $helperData;
        $this->imageHelper = $imageHelper;
        $this->productFactory = $productFactory;
    }

    /**
     * get product attributes with label
     * @return array|mixed
     */
    public function getProductAttributeLabel ()
    {
        return $this->_productAttributes;
    }

    /**
     * @return string
     */
    protected function getRendererTemplate()
    {
        if ($this->_helperData->isEnabled()) {
            return $this->isProductHasSwatchAttribute() ?
                self::LOF_SWATCH_RENDERER_TEMPLATE : self::LOF_CONFIGURABLE_RENDERER_TEMPLATE;
        }
        return parent::getRendererTemplate();
    }

    /**
     * Get product image
     * @param Object $product
     * @return string
     */
    protected function getProductImage($product)
    {
        $url = $this->imageHelper->init($product, 'product_thumbnail_image')->getUrl();
        return '<img src="'.$url.'" class="img product-image" alt="'.$this->escapeHtmlAttr($product->getName()).'"/>';
    }

    /**
     * @return string
     */
    public function getSwatchData()
    {
        $configurableData = [];
        $configurableData['childProducts'] = $this->getChildProducts();
        $configurableData['outProduct'] = 0;
        $configurableData['all'] = $this->getChangeDetails();
        $configurableData['config']['storeId'] = $this->getStoreId();
        $configurableData['config']['url'] = $this->getAddCartUrl();
        $configurableData['config']['quoteUrl'] = $this->getAddQuoteUrl();
        $configurableData['config']['isShowTotalSummary'] = $this->_helperData->getShowTotalSummary();
        $configurableData['config']['columnMobile'] = explode(',', $this->_helperData->getShowColumnMobile());
        $configurableData['config']['columnTablet'] = explode(',', $this->_helperData->getShowColumnTablet());
        $configurableData['config']['columnDesktop'] = explode(',', $this->_helperData->getShowColumnDesktop());
        return $this->jsonEncoder->encode($configurableData);
    }

    /**
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getDropDownData()
    {
        $configurableData = [];
        $configurableData['childProducts'] = $this->getChildProducts();
        // We try disabling dropdown feature.
        // $configurableData['configurableDropDown'] = $this->getConfigurableDropDown();
        $configurableData['outProduct'] = 0;
        $configurableData['all'] = $this->getChangeDetails();
        $configurableData['config']['storeId'] = $this->getStoreId();
        $configurableData['config']['url'] = $this->getAddCartUrl();
        $configurableData['config']['quoteUrl'] = $this->getAddQuoteUrl();
        $configurableData['config']['isShowTotalSummary'] = $this->_helperData->getShowTotalSummary();
        $configurableData['config']['columnMobile'] = explode(',', $this->_helperData->getShowColumnMobile());
        $configurableData['config']['columnTablet'] = explode(',', $this->_helperData->getShowColumnTablet());
        $configurableData['config']['columnDesktop'] = explode(',', $this->_helperData->getShowColumnDesktop());
        return $this->jsonEncoder->encode($configurableData);
    }

    /**
     * @return array|mixed
     */
    public function getConfigurableDropDown()
    {
        $currentProduct = $this->getProduct();
        $options = $this->helper->getOptions($currentProduct, $this->getAllowProducts());
        $attributesData = $this->configurableAttributeData->getAttributesData($currentProduct, $options);
        return $attributesData['attributes'];
    }

    /**
     * @return string
     */
    protected function getAddCartUrl()
    {
        return $this->getUrl('lof_configurablegridview/cart/add');
    }

    /**
     * @return string
     */
    protected function getAddQuoteUrl()
    {
        return $this->getUrl('lof_configurablegridview/quote/add');
    }

    /**
     * Get store identifier
     *
     * @return int
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getStoreId()
    {
        return $this->storeManager->getStore()->getId();
    }

    /**
     * @return mixed
     */
    public function getChangeDetails()
    {
        $allProducts = $this->getChildProducts();
        foreach ($allProducts as $key => $childProduct) {
            unset($childProduct['price']);
            unset($childProduct['stock']);
            unset($childProduct['qty']);
            unset($childProduct['subtotal']);
            unset($childProduct['isBackorders']);
            $allProducts[$key] = $childProduct;
        }
        return $allProducts;
    }

    /**
     * @return mixed
     */
    public function getChildProducts()
    {
        $productAll = $this->getAllowProducts();
        $currentProduct = $this->getProduct();
        $options = $this->helper->getOptions($currentProduct, $this->getAllowProducts());
        $attributesData = $this->configurableAttributeData->getAttributesData($currentProduct, $options);
        foreach ($productAll as $childProduct) {
            $childProductId = $childProduct->getId();
            $childProducts [$childProductId] = [];
            $childProductAttribute = $this->getAllowAttributes();
            foreach ($childProductAttribute as $attribute) {
                $productAttribute = $attribute->getProductAttribute();
                $attributeValue = $childProduct->getData($productAttribute->getAttributeCode());
                $childProducts[$childProductId][$attribute->getLabel()] = $attributesData['attributes'][$attribute->getAttributeId()];
                unset($childProducts[$childProductId][$attribute->getLabel()]['options']);
                foreach ($attributesData['attributes'][$attribute->getAttributeId()]['options'] as $optionValue) {
                    if ($optionValue['id'] == $attributeValue) {
                        $childProducts[$childProductId][$attribute->getLabel()]['options'][] = $optionValue;
                    }
                }
                if (!isset($this->_productAttributes[$attribute->getAttributeId()])) {
                    $this->_productAttributes[$attribute->getAttributeId()] = $attribute->getLabel();
                }
            }
            $childProducts [$childProductId]['sku'] = $childProduct->getSku();
            $childProducts [$childProductId]['price'] = $childProduct->getPrice();
            $childProducts [$childProductId]['stock'] = $this->_helperData->getStockQty($childProductId);
            $childProducts [$childProductId]['qty'] = $this->getQtyToHtml($childProductId);
            $childProducts [$childProductId]['subtotal'] = $this->getSubtotalToHtml($childProductId);
            $childProducts [$childProductId]['isBackorders'] = 0;
        }
        return $childProducts;
    }

    /**
     * @param $childProductId
     * @return string
     */
    public function getQtyToHtml($childProductId)
    {
        $html = '<input type="number" data-value="0" value="0" min="0"
         max="' . $this->_helperData->getStockQty($childProductId) . '"
          class="lofcgv-number-input" product-id="' . $childProductId . '" data-validate="' . $this->escapeHtml(json_encode($this->getQuantityValidators())) . '" />' . '
       <div id="lofcgv-number-box"><div class="lofcgv-number-min"></div><div class="lofcgv-number-max"></div></div>';
        return $html;
    }

    /**
     * Get Validation Rules for Quantity field
     *
     * @return array
     */
    public function getQuantityValidators()
    {
        $validators = [];
        $validators['required-number'] = true;
        return $validators;
    }

    /**
     * @param $childProductId
     * @return string
     */
    public function getSubtotalToHtml($childProductId)
    {
        $html = '<span id="subtotal-' . $childProductId . '"></span>';
        return $html;
    }

    /**
     * @return string
     */
    public function toHtml()
    {
        $this->setTemplate(
            $this->getRendererTemplate()
        );

        return parent::toHtml();
    }

}
