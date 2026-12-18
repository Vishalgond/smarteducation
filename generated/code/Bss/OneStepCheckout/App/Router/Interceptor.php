<?php
namespace Bss\OneStepCheckout\App\Router;

/**
 * Interceptor class for @see \Bss\OneStepCheckout\App\Router
 */
class Interceptor extends \Bss\OneStepCheckout\App\Router implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Bss\OneStepCheckout\Helper\Config $configHelper)
    {
        $this->___init();
        parent::__construct($configHelper);
    }

    /**
     * {@inheritdoc}
     */
    public function match(\Magento\Framework\App\RequestInterface $request)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'match');
        return $pluginInfo ? $this->___callPlugins('match', func_get_args(), $pluginInfo) : parent::match($request);
    }
}
