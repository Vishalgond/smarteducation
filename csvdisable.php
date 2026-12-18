<?php
use Magento\Framework\App\Bootstrap;

require __DIR__ . '/app/bootstrap.php';

$bootstrap = Bootstrap::create(BP, $_SERVER);
$objectManager = $bootstrap->getObjectManager();
$state = $objectManager->get('Magento\Framework\App\State');
$state->setAreaCode('frontend');

$csvFile = 'product.csv';

$csvData = array_map('str_getcsv', file($csvFile));

/** @var \Magento\Catalog\Model\Product\Action $productAction */
$productAction = $objectManager->get('Magento\Catalog\Model\Product\Action');

foreach ($csvData as $row) {
    $sku = $row[0];
    $productId = $objectManager->get('Magento\Catalog\Model\Product')->getIdBySku($sku);

    if ($productId) {
        // Disable the product
        $productAction->updateAttributes([$productId], ['status' => \Magento\Catalog\Model\Product\Attribute\Source\Status::STATUS_DISABLED], 0);
        echo "Product with SKU '{$sku}' disabled.\n";
    } else {
        echo "Product with SKU '{$sku}' not found.\n";
    }
}