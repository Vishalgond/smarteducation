<?php
/**
 * Copyright © 2013-2017 Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */
namespace Magecomp\Gstcharge\Model\Order\Pdf\Items\Invoice;

use Magento\Sales\Model\Order\Pdf\Items\Invoice\DefaultInvoice as InvoiceDefualt;
use Magento\Framework\App\ObjectManager;
use Magento\Sales\Model\RtlTextHandler;
use Magecomp\Gstcharge\Helper\Data as GstHelper;

/**
 * Sales Order Invoice Pdf default items renderer
 */
class DefaultInvoice extends InvoiceDefualt
{

     /**
     * Core string
     *
     * @var \Magento\Framework\Stdlib\StringUtils
     */
    protected $string;

    /**
     * @var RtlTextHandler
     */
    private $rtlTextHandler;
    protected $gsthelper;

    /**
     * @param \Magento\Framework\Model\Context $context
     * @param \Magento\Framework\Registry $registry
     * @param \Magento\Tax\Helper\Data $taxData
     * @param \Magento\Framework\Filesystem $filesystem
     * @param \Magento\Framework\Filter\FilterManager $filterManager
     * @param \Magento\Framework\Stdlib\StringUtils $string
     * @param \Magento\Framework\Model\ResourceModel\AbstractResource $resource
     * @param \Magento\Framework\Data\Collection\AbstractDb $resourceCollection
     * @param GstHelper $gsthelper
     * @param array $data
     * @param RtlTextHandler|null $rtlTextHandler
     * @SuppressWarnings(PHPMD.ExcessiveParameterList)
     */
    public function __construct(
        \Magento\Framework\Model\Context $context,
        
        \Magento\Framework\Registry $registry,
        \Magento\Tax\Helper\Data $taxData,
        \Magento\Framework\Filesystem $filesystem,
        \Magento\Framework\Filter\FilterManager $filterManager,
        \Magento\Framework\Stdlib\StringUtils $string,
        \Magento\Framework\Model\ResourceModel\AbstractResource $resource = null,
        \Magento\Framework\Data\Collection\AbstractDb $resourceCollection = null,
        GstHelper $gsthelper,
        array $data = [],
        ?RtlTextHandler $rtlTextHandler = null
    ) {
        $this->string = $string;
        $this->gsthelper = $gsthelper;
        parent::__construct(
            $context,
            $registry,
            $taxData,
            $filesystem,
            $filterManager,
            $string,
            $resource,
            $resourceCollection,
            $data
        );
        $this->rtlTextHandler = $rtlTextHandler  ?: ObjectManager::getInstance()->get(RtlTextHandler::class);
    }

    public function draw()
    {
        $order = $this->getOrder();
        $item = $this->getItem();
        $pdf = $this->getPdf();
        $page = $this->getPage();
        $lines = [];
        $hsncode = $this->getHsncodeValue($item);
        $taxableAmount=$item->getrow_total() - $item->getdiscount_amount();
        if ($item->getExclPrice()) {
            $subTotal = $item->getrow_total();
            $itemTotal = $subTotal + $item->getcgst_charge() + $item->getsgst_charge() + $item->getigst_charge();
        } else {
            $subTotal = $item->getrow_total() - $item->getcgst_charge() - $item->getsgst_charge() - $item->getigst_charge();
            $taxableAmount=$subTotal - $item->getdiscount_amount();
            $itemTotal = $taxableAmount;
        }
        
        $namearra = $this->string->split($item->getName(), 20);
        $namearra[] = "HSN: ".$hsncode;
        
        $lines[0] = [['text' => $namearra, 'feed' => 30]];
        $lines[0][] = ['text' => $item->getQty() * 1, 'feed' => 180, 'align' => 'right'];
        // draw Price
            $lines[0][] = [
                'text' => '₹'.round($item->getPrice(), 2),
                'feed' => 215,
                'font' => 'bold',
                'align' => 'right',
            ];
        
        // draw Subtotal
            // $lines[0][] = [
            //     'text' => round($subTotal, 2),
            //     'feed' => 235,
            //     'font' => 'bold',
            //     'align' => 'right',
            // ];
        // draw Discount
            $lines[0][] = [
            'text'  => '₹'.round($item->getdiscount_amount(), 2),
            'feed'  => 275,
            'font'  => 'bold',
            'align' => 'right'
            ];
        // draw Tax
            // $lines[0][] = [
            // 'text' => $taxableAmount,
            // 'feed' => 345,
            // 'font' => 'bold',
            // 'align' => 'right',
            // ];
        
        
        // draw Tax
            $cgst = $this->string->split($this->getOrder()->formatPriceTxt($item->getcgst_charge()), 10);
            $cgst[] = "(".floatval($item->getcgst_percent())."%)";
            $lines[0][] = [
            'text' => $cgst,
            'feed' => 350,
            'font' => 'bold',
            'align' => 'right',
            ];
        // draw Tax
            $sgst = $this->string->split($this->getOrder()->formatPriceTxt($item->getsgst_charge()), 10);
            $sgst[] = "(".floatval($item->getsgst_percent())."%)";
            $lines[0][] = [
            'text' => $sgst,
            'feed' => 410,
            'font' => 'bold',
            'align' => 'right',
            ];
        // draw Tax
            $igst = $this->string->split($this->getOrder()->formatPriceTxt($item->getigst_charge()), 10);
            $igst[] = "(".floatval($item->getigst_percent())."%)";
            $lines[0][] = [
            'text' => $igst,
            'feed' => 460,
            'font' => 'bold',
            'align' => 'right',
            ];
        // draw TOTAL AMOUNT
            $lines[0][] = [
            'text'  => $this->getOrder()->formatPriceTxt(number_format($itemTotal, 2)),
            'feed'  => 565,
            'font'  => 'bold',
            'align' => 'right'
            ];
        // custom options
            $options = $this->getItemOptions();
            if ($options) {
                foreach ($options as $option) {
                    // draw options label
                    $lines[][] = [
                    'text' => $this->string->split($this->filterManager->stripTags($option['label']), 40, true, true),
                    'font' => 'italic',
                    'feed' => 35,
                    ];

                    if ($option['value']) {
                        if (isset($option['print_value'])) {
                            $printValue = $option['print_value'];
                        } else {
                            $printValue = $this->filterManager->stripTags($option['value']);
                        }
                        $values = explode(', ', $printValue);
                        foreach ($values as $value) {
                            $lines[][] = ['text' => $this->string->split($value, 30, true, true), 'feed' => 40];
                        }
                    }
                }
            }
         
        
            $lineBlock = ['lines' => $lines, 'height' => 20];

            $page = $pdf->drawLineBlocks($page, [$lineBlock], ['table_header' => true]);
            $this->setPage($page);
    }
    private function getHsncodeValue($item)
    {
        $prod = $this->gsthelper->getProductData($item->getProductId());
        if (!($return_location = $prod->getHsncode())) {
            return 'N/A';
        } else {
            return $return_location;
        }
    }
}
