<?php
namespace Sm\MegaMenu\Block\MegaMenu\View;

/**
 * Interceptor class for @see \Sm\MegaMenu\Block\MegaMenu\View
 */
class Interceptor extends \Sm\MegaMenu\Block\MegaMenu\View implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Framework\View\Element\Template\Context $context, \Sm\MegaMenu\Helper\Defaults $defaults, \Magento\Catalog\Block\Product\AbstractProduct $abstractProduct, \Magento\Framework\ObjectManagerInterface $objectManager, \Magento\Framework\Url\DecoderInterface $urlDecoder, \Magento\Framework\Filter\Email $email, \Magento\Catalog\Helper\Data $catalogData, \Magento\Framework\Image\AdapterFactory $imageFactory, \Magento\Framework\View\Context $viewContext, array $data = [])
    {
        $this->___init();
        parent::__construct($context, $defaults, $abstractProduct, $objectManager, $urlDecoder, $email, $catalogData, $imageFactory, $viewContext, $data);
    }

    /**
     * {@inheritdoc}
     */
    public function getCacheKeyInfo()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getCacheKeyInfo');
        return $pluginInfo ? $this->___callPlugins('getCacheKeyInfo', func_get_args(), $pluginInfo) : parent::getCacheKeyInfo();
    }

    /**
     * {@inheritdoc}
     */
    public function _getConfig($name = null, $value = null)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, '_getConfig');
        return $pluginInfo ? $this->___callPlugins('_getConfig', func_get_args(), $pluginInfo) : parent::_getConfig($name, $value);
    }

    /**
     * {@inheritdoc}
     */
    public function _setConfig($name, $value = null)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, '_setConfig');
        return $pluginInfo ? $this->___callPlugins('_setConfig', func_get_args(), $pluginInfo) : parent::_setConfig($name, $value);
    }

    /**
     * {@inheritdoc}
     */
    public function getFrontController()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getFrontController');
        return $pluginInfo ? $this->___callPlugins('getFrontController', func_get_args(), $pluginInfo) : parent::getFrontController();
    }

    /**
     * {@inheritdoc}
     */
    public function filterRouter()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'filterRouter');
        return $pluginInfo ? $this->___callPlugins('filterRouter', func_get_args(), $pluginInfo) : parent::filterRouter();
    }

    /**
     * {@inheritdoc}
     */
    public function getAllItemsIds($data)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getAllItemsIds');
        return $pluginInfo ? $this->___callPlugins('getAllItemsIds', func_get_args(), $pluginInfo) : parent::getAllItemsIds($data);
    }

    /**
     * {@inheritdoc}
     */
    public function createMenuGroup()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'createMenuGroup');
        return $pluginInfo ? $this->___callPlugins('createMenuGroup', func_get_args(), $pluginInfo) : parent::createMenuGroup();
    }

    /**
     * {@inheritdoc}
     */
    public function createMenuItems()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'createMenuItems');
        return $pluginInfo ? $this->___callPlugins('createMenuItems', func_get_args(), $pluginInfo) : parent::createMenuItems();
    }

    /**
     * {@inheritdoc}
     */
    public function nameTable()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'nameTable');
        return $pluginInfo ? $this->___callPlugins('nameTable', func_get_args(), $pluginInfo) : parent::nameTable();
    }

    /**
     * {@inheritdoc}
     */
    public function _getCacheDir()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, '_getCacheDir');
        return $pluginInfo ? $this->___callPlugins('_getCacheDir', func_get_args(), $pluginInfo) : parent::_getCacheDir();
    }

    /**
     * {@inheritdoc}
     */
    public function getConfigObject()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getConfigObject');
        return $pluginInfo ? $this->___callPlugins('getConfigObject', func_get_args(), $pluginInfo) : parent::getConfigObject();
    }

    /**
     * {@inheritdoc}
     */
    public function getItems()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getItems');
        return $pluginInfo ? $this->___callPlugins('getItems', func_get_args(), $pluginInfo) : parent::getItems();
    }

    /**
     * {@inheritdoc}
     */
    public function isLeaf($item)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'isLeaf');
        return $pluginInfo ? $this->___callPlugins('isLeaf', func_get_args(), $pluginInfo) : parent::isLeaf($item);
    }

    /**
     * {@inheritdoc}
     */
    public function hasConntentType($item)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'hasConntentType');
        return $pluginInfo ? $this->___callPlugins('hasConntentType', func_get_args(), $pluginInfo) : parent::hasConntentType($item);
    }

    /**
     * {@inheritdoc}
     */
    public function hasLinkType($item)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'hasLinkType');
        return $pluginInfo ? $this->___callPlugins('hasLinkType', func_get_args(), $pluginInfo) : parent::hasLinkType($item);
    }

    /**
     * {@inheritdoc}
     */
    public function getLinkOfType($item)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getLinkOfType');
        return $pluginInfo ? $this->___callPlugins('getLinkOfType', func_get_args(), $pluginInfo) : parent::getLinkOfType($item);
    }

    /**
     * {@inheritdoc}
     */
    public function isActived($itemId, $item)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'isActived');
        return $pluginInfo ? $this->___callPlugins('isActived', func_get_args(), $pluginInfo) : parent::isActived($itemId, $item);
    }

    /**
     * {@inheritdoc}
     */
    public function isActivedChildCat($itemId, $item)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'isActivedChildCat');
        return $pluginInfo ? $this->___callPlugins('isActivedChildCat', func_get_args(), $pluginInfo) : parent::isActivedChildCat($itemId, $item);
    }

    /**
     * {@inheritdoc}
     */
    public function getTargetAttr($type = '')
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getTargetAttr');
        return $pluginInfo ? $this->___callPlugins('getTargetAttr', func_get_args(), $pluginInfo) : parent::getTargetAttr($type);
    }

    /**
     * {@inheritdoc}
     */
    public function getConvertTable()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getConvertTable');
        return $pluginInfo ? $this->___callPlugins('getConvertTable', func_get_args(), $pluginInfo) : parent::getConvertTable();
    }

    /**
     * {@inheritdoc}
     */
    public function formatUrl($string)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'formatUrl');
        return $pluginInfo ? $this->___callPlugins('formatUrl', func_get_args(), $pluginInfo) : parent::formatUrl($string);
    }

    /**
     * {@inheritdoc}
     */
    public function filterUrl($item)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'filterUrl');
        return $pluginInfo ? $this->___callPlugins('filterUrl', func_get_args(), $pluginInfo) : parent::filterUrl($item);
    }

    /**
     * {@inheritdoc}
     */
    public function getProductLink($item)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getProductLink');
        return $pluginInfo ? $this->___callPlugins('getProductLink', func_get_args(), $pluginInfo) : parent::getProductLink($item);
    }

    /**
     * {@inheritdoc}
     */
    public function getCategoryLink($item)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getCategoryLink');
        return $pluginInfo ? $this->___callPlugins('getCategoryLink', func_get_args(), $pluginInfo) : parent::getCategoryLink($item);
    }

    /**
     * {@inheritdoc}
     */
    public function getCMSPageLink($item)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getCMSPageLink');
        return $pluginInfo ? $this->___callPlugins('getCMSPageLink', func_get_args(), $pluginInfo) : parent::getCMSPageLink($item);
    }

    /**
     * {@inheritdoc}
     */
    public function isAlignRight($item)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'isAlignRight');
        return $pluginInfo ? $this->___callPlugins('isAlignRight', func_get_args(), $pluginInfo) : parent::isAlignRight($item);
    }

    /**
     * {@inheritdoc}
     */
    public function hasIcon($item)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'hasIcon');
        return $pluginInfo ? $this->___callPlugins('hasIcon', func_get_args(), $pluginInfo) : parent::hasIcon($item);
    }

    /**
     * {@inheritdoc}
     */
    public function filterImage($item)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'filterImage');
        return $pluginInfo ? $this->___callPlugins('filterImage', func_get_args(), $pluginInfo) : parent::filterImage($item);
    }

    /**
     * {@inheritdoc}
     */
    public function getContentType($item)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getContentType');
        return $pluginInfo ? $this->___callPlugins('getContentType', func_get_args(), $pluginInfo) : parent::getContentType($item);
    }

    /**
     * {@inheritdoc}
     */
    public function getBlockPageHtml($item)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getBlockPageHtml');
        return $pluginInfo ? $this->___callPlugins('getBlockPageHtml', func_get_args(), $pluginInfo) : parent::getBlockPageHtml($item);
    }

    /**
     * {@inheritdoc}
     */
    public function getContentHtml($item)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getContentHtml');
        return $pluginInfo ? $this->___callPlugins('getContentHtml', func_get_args(), $pluginInfo) : parent::getContentHtml($item);
    }

    /**
     * {@inheritdoc}
     */
    public function filterContent($content)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'filterContent');
        return $pluginInfo ? $this->___callPlugins('filterContent', func_get_args(), $pluginInfo) : parent::filterContent($content);
    }

    /**
     * {@inheritdoc}
     */
    public function isFirstCol($item)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'isFirstCol');
        return $pluginInfo ? $this->___callPlugins('isFirstCol', func_get_args(), $pluginInfo) : parent::isFirstCol($item);
    }

    /**
     * {@inheritdoc}
     */
    public function isDrop($item)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'isDrop');
        return $pluginInfo ? $this->___callPlugins('isDrop', func_get_args(), $pluginInfo) : parent::isDrop($item);
    }

    /**
     * {@inheritdoc}
     */
    public function isLv($item, $lv)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'isLv');
        return $pluginInfo ? $this->___callPlugins('isLv', func_get_args(), $pluginInfo) : parent::isLv($item, $lv);
    }

    /**
     * {@inheritdoc}
     */
    public function getItemHtml($item, $isFirstColumn = '', $idActive = '')
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getItemHtml');
        return $pluginInfo ? $this->___callPlugins('getItemHtml', func_get_args(), $pluginInfo) : parent::getItemHtml($item, $isFirstColumn, $idActive);
    }

    /**
     * {@inheritdoc}
     */
    public function getProductImage($product)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getProductImage');
        return $pluginInfo ? $this->___callPlugins('getProductImage', func_get_args(), $pluginInfo) : parent::getProductImage($product);
    }

    /**
     * {@inheritdoc}
     */
    public function _resizeImage($image, $config, $type = 'product', $folder = 'resized')
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, '_resizeImage');
        return $pluginInfo ? $this->___callPlugins('_resizeImage', func_get_args(), $pluginInfo) : parent::_resizeImage($image, $config, $type, $folder);
    }

    /**
     * {@inheritdoc}
     */
    public function getProduct($item)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getProduct');
        return $pluginInfo ? $this->___callPlugins('getProduct', func_get_args(), $pluginInfo) : parent::getProduct($item);
    }

    /**
     * {@inheritdoc}
     */
    public function getCategory($item, $itemId)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getCategory');
        return $pluginInfo ? $this->___callPlugins('getCategory', func_get_args(), $pluginInfo) : parent::getCategory($item, $itemId);
    }

    /**
     * {@inheritdoc}
     */
    public function getCategoryChild($item, $id_all_cat_child, $limit, $itemId = '')
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getCategoryChild');
        return $pluginInfo ? $this->___callPlugins('getCategoryChild', func_get_args(), $pluginInfo) : parent::getCategoryChild($item, $id_all_cat_child, $limit, $itemId);
    }

    /**
     * {@inheritdoc}
     */
    public function getCurrentUrl()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getCurrentUrl');
        return $pluginInfo ? $this->___callPlugins('getCurrentUrl', func_get_args(), $pluginInfo) : parent::getCurrentUrl();
    }

    /**
     * {@inheritdoc}
     */
    public function setTemplateContext($templateContext)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'setTemplateContext');
        return $pluginInfo ? $this->___callPlugins('setTemplateContext', func_get_args(), $pluginInfo) : parent::setTemplateContext($templateContext);
    }

    /**
     * {@inheritdoc}
     */
    public function getTemplate()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getTemplate');
        return $pluginInfo ? $this->___callPlugins('getTemplate', func_get_args(), $pluginInfo) : parent::getTemplate();
    }

    /**
     * {@inheritdoc}
     */
    public function setTemplate($template)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'setTemplate');
        return $pluginInfo ? $this->___callPlugins('setTemplate', func_get_args(), $pluginInfo) : parent::setTemplate($template);
    }

    /**
     * {@inheritdoc}
     */
    public function getTemplateFile($template = null)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getTemplateFile');
        return $pluginInfo ? $this->___callPlugins('getTemplateFile', func_get_args(), $pluginInfo) : parent::getTemplateFile($template);
    }

    /**
     * {@inheritdoc}
     */
    public function getArea()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getArea');
        return $pluginInfo ? $this->___callPlugins('getArea', func_get_args(), $pluginInfo) : parent::getArea();
    }

    /**
     * {@inheritdoc}
     */
    public function assign($key, $value = null)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'assign');
        return $pluginInfo ? $this->___callPlugins('assign', func_get_args(), $pluginInfo) : parent::assign($key, $value);
    }

    /**
     * {@inheritdoc}
     */
    public function fetchView($fileName)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'fetchView');
        return $pluginInfo ? $this->___callPlugins('fetchView', func_get_args(), $pluginInfo) : parent::fetchView($fileName);
    }

    /**
     * {@inheritdoc}
     */
    public function getBaseUrl()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getBaseUrl');
        return $pluginInfo ? $this->___callPlugins('getBaseUrl', func_get_args(), $pluginInfo) : parent::getBaseUrl();
    }

    /**
     * {@inheritdoc}
     */
    public function getObjectData(\Magento\Framework\DataObject $object, $key)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getObjectData');
        return $pluginInfo ? $this->___callPlugins('getObjectData', func_get_args(), $pluginInfo) : parent::getObjectData($object, $key);
    }

    /**
     * {@inheritdoc}
     */
    public function getJsLayout()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getJsLayout');
        return $pluginInfo ? $this->___callPlugins('getJsLayout', func_get_args(), $pluginInfo) : parent::getJsLayout();
    }

    /**
     * {@inheritdoc}
     */
    public function getRequest()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getRequest');
        return $pluginInfo ? $this->___callPlugins('getRequest', func_get_args(), $pluginInfo) : parent::getRequest();
    }

    /**
     * {@inheritdoc}
     */
    public function getParentBlock()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getParentBlock');
        return $pluginInfo ? $this->___callPlugins('getParentBlock', func_get_args(), $pluginInfo) : parent::getParentBlock();
    }

    /**
     * {@inheritdoc}
     */
    public function setLayout(\Magento\Framework\View\LayoutInterface $layout)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'setLayout');
        return $pluginInfo ? $this->___callPlugins('setLayout', func_get_args(), $pluginInfo) : parent::setLayout($layout);
    }

    /**
     * {@inheritdoc}
     */
    public function getLayout()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getLayout');
        return $pluginInfo ? $this->___callPlugins('getLayout', func_get_args(), $pluginInfo) : parent::getLayout();
    }

    /**
     * {@inheritdoc}
     */
    public function setNameInLayout($name)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'setNameInLayout');
        return $pluginInfo ? $this->___callPlugins('setNameInLayout', func_get_args(), $pluginInfo) : parent::setNameInLayout($name);
    }

    /**
     * {@inheritdoc}
     */
    public function getChildNames()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getChildNames');
        return $pluginInfo ? $this->___callPlugins('getChildNames', func_get_args(), $pluginInfo) : parent::getChildNames();
    }

    /**
     * {@inheritdoc}
     */
    public function setAttribute($name, $value = null)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'setAttribute');
        return $pluginInfo ? $this->___callPlugins('setAttribute', func_get_args(), $pluginInfo) : parent::setAttribute($name, $value);
    }

    /**
     * {@inheritdoc}
     */
    public function setChild($alias, $block)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'setChild');
        return $pluginInfo ? $this->___callPlugins('setChild', func_get_args(), $pluginInfo) : parent::setChild($alias, $block);
    }

    /**
     * {@inheritdoc}
     */
    public function addChild($alias, $block, $data = [])
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'addChild');
        return $pluginInfo ? $this->___callPlugins('addChild', func_get_args(), $pluginInfo) : parent::addChild($alias, $block, $data);
    }

    /**
     * {@inheritdoc}
     */
    public function unsetChild($alias)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'unsetChild');
        return $pluginInfo ? $this->___callPlugins('unsetChild', func_get_args(), $pluginInfo) : parent::unsetChild($alias);
    }

    /**
     * {@inheritdoc}
     */
    public function unsetCallChild($alias, $callback, $result, $params)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'unsetCallChild');
        return $pluginInfo ? $this->___callPlugins('unsetCallChild', func_get_args(), $pluginInfo) : parent::unsetCallChild($alias, $callback, $result, $params);
    }

    /**
     * {@inheritdoc}
     */
    public function unsetChildren()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'unsetChildren');
        return $pluginInfo ? $this->___callPlugins('unsetChildren', func_get_args(), $pluginInfo) : parent::unsetChildren();
    }

    /**
     * {@inheritdoc}
     */
    public function getChildBlock($alias)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getChildBlock');
        return $pluginInfo ? $this->___callPlugins('getChildBlock', func_get_args(), $pluginInfo) : parent::getChildBlock($alias);
    }

    /**
     * {@inheritdoc}
     */
    public function getChildHtml($alias = '', $useCache = true)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getChildHtml');
        return $pluginInfo ? $this->___callPlugins('getChildHtml', func_get_args(), $pluginInfo) : parent::getChildHtml($alias, $useCache);
    }

    /**
     * {@inheritdoc}
     */
    public function getChildChildHtml($alias, $childChildAlias = '', $useCache = true)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getChildChildHtml');
        return $pluginInfo ? $this->___callPlugins('getChildChildHtml', func_get_args(), $pluginInfo) : parent::getChildChildHtml($alias, $childChildAlias, $useCache);
    }

    /**
     * {@inheritdoc}
     */
    public function getBlockHtml($name)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getBlockHtml');
        return $pluginInfo ? $this->___callPlugins('getBlockHtml', func_get_args(), $pluginInfo) : parent::getBlockHtml($name);
    }

    /**
     * {@inheritdoc}
     */
    public function insert($element, $siblingName = 0, $after = true, $alias = '')
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'insert');
        return $pluginInfo ? $this->___callPlugins('insert', func_get_args(), $pluginInfo) : parent::insert($element, $siblingName, $after, $alias);
    }

    /**
     * {@inheritdoc}
     */
    public function append($element, $alias = '')
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'append');
        return $pluginInfo ? $this->___callPlugins('append', func_get_args(), $pluginInfo) : parent::append($element, $alias);
    }

    /**
     * {@inheritdoc}
     */
    public function getGroupChildNames($groupName)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getGroupChildNames');
        return $pluginInfo ? $this->___callPlugins('getGroupChildNames', func_get_args(), $pluginInfo) : parent::getGroupChildNames($groupName);
    }

    /**
     * {@inheritdoc}
     */
    public function getChildData($alias, $key = '')
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getChildData');
        return $pluginInfo ? $this->___callPlugins('getChildData', func_get_args(), $pluginInfo) : parent::getChildData($alias, $key);
    }

    /**
     * {@inheritdoc}
     */
    public function toHtml()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'toHtml');
        return $pluginInfo ? $this->___callPlugins('toHtml', func_get_args(), $pluginInfo) : parent::toHtml();
    }

    /**
     * {@inheritdoc}
     */
    public function getUiId($arg1 = null, $arg2 = null, $arg3 = null, $arg4 = null, $arg5 = null)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getUiId');
        return $pluginInfo ? $this->___callPlugins('getUiId', func_get_args(), $pluginInfo) : parent::getUiId($arg1, $arg2, $arg3, $arg4, $arg5);
    }

    /**
     * {@inheritdoc}
     */
    public function getJsId($arg1 = null, $arg2 = null, $arg3 = null, $arg4 = null, $arg5 = null)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getJsId');
        return $pluginInfo ? $this->___callPlugins('getJsId', func_get_args(), $pluginInfo) : parent::getJsId($arg1, $arg2, $arg3, $arg4, $arg5);
    }

    /**
     * {@inheritdoc}
     */
    public function getUrl($route = '', $params = [])
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getUrl');
        return $pluginInfo ? $this->___callPlugins('getUrl', func_get_args(), $pluginInfo) : parent::getUrl($route, $params);
    }

    /**
     * {@inheritdoc}
     */
    public function getViewFileUrl($fileId, array $params = [])
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getViewFileUrl');
        return $pluginInfo ? $this->___callPlugins('getViewFileUrl', func_get_args(), $pluginInfo) : parent::getViewFileUrl($fileId, $params);
    }

    /**
     * {@inheritdoc}
     */
    public function formatDate($date = null, $format = 3, $showTime = false, $timezone = null)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'formatDate');
        return $pluginInfo ? $this->___callPlugins('formatDate', func_get_args(), $pluginInfo) : parent::formatDate($date, $format, $showTime, $timezone);
    }

    /**
     * {@inheritdoc}
     */
    public function formatTime($time = null, $format = 3, $showDate = false)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'formatTime');
        return $pluginInfo ? $this->___callPlugins('formatTime', func_get_args(), $pluginInfo) : parent::formatTime($time, $format, $showDate);
    }

    /**
     * {@inheritdoc}
     */
    public function getModuleName()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getModuleName');
        return $pluginInfo ? $this->___callPlugins('getModuleName', func_get_args(), $pluginInfo) : parent::getModuleName();
    }

    /**
     * {@inheritdoc}
     */
    public function escapeHtml($data, $allowedTags = null)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'escapeHtml');
        return $pluginInfo ? $this->___callPlugins('escapeHtml', func_get_args(), $pluginInfo) : parent::escapeHtml($data, $allowedTags);
    }

    /**
     * {@inheritdoc}
     */
    public function escapeJs($string)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'escapeJs');
        return $pluginInfo ? $this->___callPlugins('escapeJs', func_get_args(), $pluginInfo) : parent::escapeJs($string);
    }

    /**
     * {@inheritdoc}
     */
    public function escapeHtmlAttr($string, $escapeSingleQuote = true)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'escapeHtmlAttr');
        return $pluginInfo ? $this->___callPlugins('escapeHtmlAttr', func_get_args(), $pluginInfo) : parent::escapeHtmlAttr($string, $escapeSingleQuote);
    }

    /**
     * {@inheritdoc}
     */
    public function escapeCss($string)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'escapeCss');
        return $pluginInfo ? $this->___callPlugins('escapeCss', func_get_args(), $pluginInfo) : parent::escapeCss($string);
    }

    /**
     * {@inheritdoc}
     */
    public function stripTags($data, $allowableTags = null, $allowHtmlEntities = false)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'stripTags');
        return $pluginInfo ? $this->___callPlugins('stripTags', func_get_args(), $pluginInfo) : parent::stripTags($data, $allowableTags, $allowHtmlEntities);
    }

    /**
     * {@inheritdoc}
     */
    public function escapeUrl($string)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'escapeUrl');
        return $pluginInfo ? $this->___callPlugins('escapeUrl', func_get_args(), $pluginInfo) : parent::escapeUrl($string);
    }

    /**
     * {@inheritdoc}
     */
    public function escapeXssInUrl($data)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'escapeXssInUrl');
        return $pluginInfo ? $this->___callPlugins('escapeXssInUrl', func_get_args(), $pluginInfo) : parent::escapeXssInUrl($data);
    }

    /**
     * {@inheritdoc}
     */
    public function escapeQuote($data, $addSlashes = false)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'escapeQuote');
        return $pluginInfo ? $this->___callPlugins('escapeQuote', func_get_args(), $pluginInfo) : parent::escapeQuote($data, $addSlashes);
    }

    /**
     * {@inheritdoc}
     */
    public function escapeJsQuote($data, $quote = '\'')
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'escapeJsQuote');
        return $pluginInfo ? $this->___callPlugins('escapeJsQuote', func_get_args(), $pluginInfo) : parent::escapeJsQuote($data, $quote);
    }

    /**
     * {@inheritdoc}
     */
    public function getNameInLayout()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getNameInLayout');
        return $pluginInfo ? $this->___callPlugins('getNameInLayout', func_get_args(), $pluginInfo) : parent::getNameInLayout();
    }

    /**
     * {@inheritdoc}
     */
    public function getCacheKey()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getCacheKey');
        return $pluginInfo ? $this->___callPlugins('getCacheKey', func_get_args(), $pluginInfo) : parent::getCacheKey();
    }

    /**
     * {@inheritdoc}
     */
    public function getVar($name, $module = null)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getVar');
        return $pluginInfo ? $this->___callPlugins('getVar', func_get_args(), $pluginInfo) : parent::getVar($name, $module);
    }

    /**
     * {@inheritdoc}
     */
    public function isScopePrivate()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'isScopePrivate');
        return $pluginInfo ? $this->___callPlugins('isScopePrivate', func_get_args(), $pluginInfo) : parent::isScopePrivate();
    }

    /**
     * {@inheritdoc}
     */
    public function addData(array $arr)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'addData');
        return $pluginInfo ? $this->___callPlugins('addData', func_get_args(), $pluginInfo) : parent::addData($arr);
    }

    /**
     * {@inheritdoc}
     */
    public function setData($key, $value = null)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'setData');
        return $pluginInfo ? $this->___callPlugins('setData', func_get_args(), $pluginInfo) : parent::setData($key, $value);
    }

    /**
     * {@inheritdoc}
     */
    public function unsetData($key = null)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'unsetData');
        return $pluginInfo ? $this->___callPlugins('unsetData', func_get_args(), $pluginInfo) : parent::unsetData($key);
    }

    /**
     * {@inheritdoc}
     */
    public function getData($key = '', $index = null)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getData');
        return $pluginInfo ? $this->___callPlugins('getData', func_get_args(), $pluginInfo) : parent::getData($key, $index);
    }

    /**
     * {@inheritdoc}
     */
    public function getDataByPath($path)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getDataByPath');
        return $pluginInfo ? $this->___callPlugins('getDataByPath', func_get_args(), $pluginInfo) : parent::getDataByPath($path);
    }

    /**
     * {@inheritdoc}
     */
    public function getDataByKey($key)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getDataByKey');
        return $pluginInfo ? $this->___callPlugins('getDataByKey', func_get_args(), $pluginInfo) : parent::getDataByKey($key);
    }

    /**
     * {@inheritdoc}
     */
    public function setDataUsingMethod($key, $args = [])
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'setDataUsingMethod');
        return $pluginInfo ? $this->___callPlugins('setDataUsingMethod', func_get_args(), $pluginInfo) : parent::setDataUsingMethod($key, $args);
    }

    /**
     * {@inheritdoc}
     */
    public function getDataUsingMethod($key, $args = null)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'getDataUsingMethod');
        return $pluginInfo ? $this->___callPlugins('getDataUsingMethod', func_get_args(), $pluginInfo) : parent::getDataUsingMethod($key, $args);
    }

    /**
     * {@inheritdoc}
     */
    public function hasData($key = '')
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'hasData');
        return $pluginInfo ? $this->___callPlugins('hasData', func_get_args(), $pluginInfo) : parent::hasData($key);
    }

    /**
     * {@inheritdoc}
     */
    public function toArray(array $keys = [])
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'toArray');
        return $pluginInfo ? $this->___callPlugins('toArray', func_get_args(), $pluginInfo) : parent::toArray($keys);
    }

    /**
     * {@inheritdoc}
     */
    public function convertToArray(array $keys = [])
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'convertToArray');
        return $pluginInfo ? $this->___callPlugins('convertToArray', func_get_args(), $pluginInfo) : parent::convertToArray($keys);
    }

    /**
     * {@inheritdoc}
     */
    public function toXml(array $keys = [], $rootName = 'item', $addOpenTag = false, $addCdata = true)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'toXml');
        return $pluginInfo ? $this->___callPlugins('toXml', func_get_args(), $pluginInfo) : parent::toXml($keys, $rootName, $addOpenTag, $addCdata);
    }

    /**
     * {@inheritdoc}
     */
    public function convertToXml(array $arrAttributes = [], $rootName = 'item', $addOpenTag = false, $addCdata = true)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'convertToXml');
        return $pluginInfo ? $this->___callPlugins('convertToXml', func_get_args(), $pluginInfo) : parent::convertToXml($arrAttributes, $rootName, $addOpenTag, $addCdata);
    }

    /**
     * {@inheritdoc}
     */
    public function toJson(array $keys = [])
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'toJson');
        return $pluginInfo ? $this->___callPlugins('toJson', func_get_args(), $pluginInfo) : parent::toJson($keys);
    }

    /**
     * {@inheritdoc}
     */
    public function convertToJson(array $keys = [])
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'convertToJson');
        return $pluginInfo ? $this->___callPlugins('convertToJson', func_get_args(), $pluginInfo) : parent::convertToJson($keys);
    }

    /**
     * {@inheritdoc}
     */
    public function toString($format = '')
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'toString');
        return $pluginInfo ? $this->___callPlugins('toString', func_get_args(), $pluginInfo) : parent::toString($format);
    }

    /**
     * {@inheritdoc}
     */
    public function __call($method, $args)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, '__call');
        return $pluginInfo ? $this->___callPlugins('__call', func_get_args(), $pluginInfo) : parent::__call($method, $args);
    }

    /**
     * {@inheritdoc}
     */
    public function isEmpty()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'isEmpty');
        return $pluginInfo ? $this->___callPlugins('isEmpty', func_get_args(), $pluginInfo) : parent::isEmpty();
    }

    /**
     * {@inheritdoc}
     */
    public function serialize($keys = [], $valueSeparator = '=', $fieldSeparator = ' ', $quote = '"')
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'serialize');
        return $pluginInfo ? $this->___callPlugins('serialize', func_get_args(), $pluginInfo) : parent::serialize($keys, $valueSeparator, $fieldSeparator, $quote);
    }

    /**
     * {@inheritdoc}
     */
    public function debug($data = null, &$objects = [])
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'debug');
        return $pluginInfo ? $this->___callPlugins('debug', func_get_args(), $pluginInfo) : parent::debug($data, $objects);
    }

    /**
     * {@inheritdoc}
     */
    public function offsetSet($offset, $value)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'offsetSet');
        return $pluginInfo ? $this->___callPlugins('offsetSet', func_get_args(), $pluginInfo) : parent::offsetSet($offset, $value);
    }

    /**
     * {@inheritdoc}
     */
    public function offsetExists($offset)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'offsetExists');
        return $pluginInfo ? $this->___callPlugins('offsetExists', func_get_args(), $pluginInfo) : parent::offsetExists($offset);
    }

    /**
     * {@inheritdoc}
     */
    public function offsetUnset($offset)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'offsetUnset');
        return $pluginInfo ? $this->___callPlugins('offsetUnset', func_get_args(), $pluginInfo) : parent::offsetUnset($offset);
    }

    /**
     * {@inheritdoc}
     */
    public function offsetGet($offset)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'offsetGet');
        return $pluginInfo ? $this->___callPlugins('offsetGet', func_get_args(), $pluginInfo) : parent::offsetGet($offset);
    }
}
