<?php

namespace MageArray\MatrixRates\Model\ResourceModel\Carrier\Matrixrate;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Filesystem;
use Magento\Framework\Filesystem\File\ReadInterface;
use Magento\Store\Model\StoreManagerInterface;
use MageArray\MatrixRates\Model\ResourceModel\Carrier\Matrixrate\CSV\ColumnResolver;
use MageArray\MatrixRates\Model\ResourceModel\Carrier\Matrixrate\CSV\ColumnResolverFactory;
use MageArray\MatrixRates\Model\ResourceModel\Carrier\Matrixrate\CSV\RowException;

class Import
{
    /**
     * @var array
     */
    protected $regions;

    /**
     * @var array
     */
    protected $isoTwoCountries;

    /**
     * @var array
     */
    protected $isoThreeCountries;

    /**
     * @var array
     */
    private $errors = [];

    /**
     * @var array
     */
    private $uniqueHash = [];

    public function __construct(
        StoreManagerInterface $storeManager,
        Filesystem $filesystem,
        ScopeConfigInterface $coreConfig,
        \Magento\Directory\Model\ResourceModel\Country\CollectionFactory $countryCollectionFactory,
        \Magento\Directory\Model\ResourceModel\Region\CollectionFactory $regionCollectionFactory,
        ColumnResolverFactory $columnResolverFactory
    ) {
        $this->storeManager = $storeManager;
        $this->filesystem = $filesystem;
        $this->coreConfig = $coreConfig;
        $this->_countryCollectionFactory = $countryCollectionFactory;
        $this->_regionCollectionFactory = $regionCollectionFactory;
        $this->columnResolverFactory = $columnResolverFactory;
    }

    /**
     * @param string $countryCode
     * @return null|string
     */
    public function getCountryId($countryCode)
    {
        $this->loadCountries();
        $countryId = null;
        if (isset($this->isoTwoCountries[$countryCode])) {
            $countryId = $this->isoTwoCountries[$countryCode];
        } elseif (isset($this->isoThreeCountries[$countryCode])) {
            $countryId = $this->isoThreeCountries[$countryCode];
        }

        return $countryId;
    }

    protected function loadCountries()
    {
        if ($this->isoTwoCountries !== null &&
            $this->isoThreeCountries !== null) {
            return $this;
        }

        $this->isoTwoCountries = [];
        $this->isoThreeCountries = [];

        $collection = $this->_countryCollectionFactory->create();
        foreach ($collection->getData() as $row) {
            $this->isoTwoCountries[$row['iso2_code']] = $row['country_id'];
            $this->isoThreeCountries[$row['iso3_code']] = $row['country_id'];
        }

        return $this;
    }

    /**
     * @param string $countryCode
     * @return bool
     */
    public function hasCountryId($countryCode)
    {
        $this->loadCountries();
        return isset($this->isoTwoCountries[$countryCode]) ||
        isset($this->isoThreeCountries[$countryCode]);
    }

    /**
     * @param string $countryId
     * @param string $regionCode
     * @return bool
     */
    public function hasRegionId($countryId, $regionCode)
    {
        $this->loadRegions();
        return isset($this->regions[$countryId][$regionCode]);
    }

    protected function loadRegions()
    {
        if ($this->regions !== null) {
            return $this;
        }

        $this->regions = [];

        $collection = $this->_regionCollectionFactory->create();
        foreach ($collection->getData() as $row) {
            $this->regions[$row['country_id']][$row['code']] = (int)$row['region_id'];
        }

        return $this;
    }

    /**
     * @param int $countryId
     * @param string $regionCode
     * @return string
     */
    public function getRegionId($countryId, $regionCode)
    {
        $this->loadRegions();
        return $this->regions[$countryId][$regionCode];
    }

    public function getColumns()
    {
        return [
            'website_id',
            'dest_country_id',
            'dest_region_id',
            'dest_zip',
            'dest_zip_to',
            'condition_name',
            'condition_from_value',
            'condition_to_value',
            'price',
            'delivery_type',
        ];
    }

    /**
     * @param array $rowData
     * @param int $rowNumber
     * @param int $websiteId
     * @param string $conditionShortName
     * @param string $conditionFullName
     * @param ColumnResolver $columnResolver
     * @return array
     * @throws ColumnNotFoundException
     * @throws RowException
     */
    public function parse(
        array $rowData,
        $rowNumber,
        $websiteId,
        $conditionShortName,
        $conditionFullName,
        ColumnResolver $columnResolver
    ) {
        // validate row
        if (count($rowData) < 5) {
            throw new RowException(__('Please correct Matrix Rates format in the Row #%1.', $rowNumber));
        }

        $countryId = $this->getCountryIds(
            $rowData,
            $rowNumber,
            $columnResolver
        );
        $regionId = $this->getRegionIds(
            $rowData,
            $rowNumber,
            $columnResolver,
            $countryId
        );
        $zipCode = $this->getZipCode($rowData, $columnResolver);
        $zipCodeTo = $this->getZipCodeTo($rowData, $columnResolver);
        $conditionValue = $this->getConditionValue(
            $rowData,
            $rowNumber,
            $conditionFullName,
            $columnResolver
        );
        $conditionValueTo = $this->getConditionValueTo(
            $rowData,
            $rowNumber,
            $conditionFullName,
            $columnResolver
        );
        $price = $this->getPrice($rowData, $rowNumber, $columnResolver);
        $deliveryType = $this->getDeliveryType($rowData, $columnResolver);

        return [
            'website_id' => $websiteId,
            'dest_country_id' => $countryId,
            'dest_region_id' => $regionId,
            'dest_zip' => $zipCode,
            'dest_zip_to' => $zipCodeTo,
            'condition_name' => $conditionShortName,
            'condition_from_value' => $conditionValue,
            'condition_to_value' => $conditionValueTo,
            'price' => $price,
            'delivery_type' => $deliveryType,
        ];
    }

    private function getCountryIds(
        array $rowData,
        $rowNumber,
        ColumnResolver $columnResolver
    ) {
        $countryCode = $columnResolver
            ->getColumnValue(ColumnResolver::COLUMN_COUNTRY, $rowData);
        // validate country
        if ($this->hasCountryId($countryCode)) {
            $countryId = $this->getCountryId($countryCode);
        } elseif ($countryCode === '*' || $countryCode === '') {
            $countryId = '0';
        } else {
            throw new RowException(__('Please correct Country "%1" in the Row #%2.', $countryCode, $rowNumber));
        }
        return $countryId;
    }

    private function getRegionIds(
        array $rowData,
        $rowNumber,
        ColumnResolver $columnResolver,
        $countryId
    ) {
        $regionCode = $columnResolver
            ->getColumnValue(ColumnResolver::COLUMN_REGION, $rowData);
        if ($countryId !== '0' && $this->hasRegionId($countryId, $regionCode)) {
            $regionId = $this->getRegionId($countryId, $regionCode);
        } elseif ($regionCode === '*' || $regionCode === '') {
            $regionId = 0;
        } else {
            throw new RowException(__('Please correct Region/State "%1" in the Row #%2.', $regionCode, $rowNumber));
        }
        return $regionId;
    }

    private function getZipCode(
        array $rowData,
        ColumnResolver $columnResolver
    ) {
        $zipCode = $columnResolver
            ->getColumnValue(ColumnResolver::COLUMN_ZIP, $rowData);
        if ($zipCode === '') {
            $zipCode = '*';
        }
        return $zipCode;
    }

    private function getZipCodeTo(
        array $rowData,
        ColumnResolver $columnResolver
    ) {
        $zipCode = $columnResolver
            ->getColumnValue(ColumnResolver::COLUMN_ZIP_TO, $rowData);
        if ($zipCode === '') {
            $zipCode = '*';
        }
        return $zipCode;
    }

    private function getDeliveryType(
        array $rowData,
        ColumnResolver $columnResolver
    ) {
        $deliveryType = $columnResolver
            ->getColumnValue(ColumnResolver::COLUMN_DELIVERY_TYPE, $rowData);
        if ($deliveryType === '') {
            $deliveryType = 'Matrix Rate';
        }
        return $deliveryType;
    }

    private function getConditionValue(
        array $rowData,
        $rowNumber,
        $conditionFullName,
        ColumnResolver $columnResolver
    ) {
        // validate condition value
        $conditionValue = $columnResolver
            ->getColumnValue($conditionFullName." From", $rowData);
        $value = $this->_parseDecimalValue($conditionValue);
        if ($value === false) {
            throw new RowException(
                __(
                    'Please correct %1 "%2" in the Row #%3.',
                    $conditionFullName,
                    $conditionValue,
                    $rowNumber
                )
            );
        }
        return $value;
    }

    private function getConditionValueTo(
        array $rowData,
        $rowNumber,
        $conditionFullName,
        ColumnResolver $columnResolver
    ) {
        // validate condition value
        $conditionValue = $columnResolver
            ->getColumnValue($conditionFullName." To", $rowData);
        $value = $this->_parseDecimalValue($conditionValue);
        if ($value === false) {
            throw new RowException(
                __(
                    'Please correct %1 "%2" in the Row #%3.',
                    $conditionFullName,
                    $conditionValue,
                    $rowNumber
                )
            );
        }
        return $value;
    }

    private function getPrice(
        array $rowData,
        $rowNumber,
        ColumnResolver $columnResolver
    ) {
        $priceValue = $columnResolver
            ->getColumnValue(ColumnResolver::COLUMN_PRICE, $rowData);
        $price = $this->_parseDecimalValue($priceValue);
        if ($price === false) {
            throw new RowException(__('Please correct Shipping Price "%1" in the Row #%2.', $priceValue, $rowNumber));
        }
        return $price;
    }

    private function _parseDecimalValue($value)
    {
        $result = false;
        if (is_numeric($value)) {
            $value = (double)sprintf('%.4F', $value);
            if ($value >= 0.0000) {
                $result = $value;
            }
        }
        return $result;
    }

    /**
     * @return bool
     */
    public function hasErrors()
    {
        return (bool)count($this->getErrors());
    }

    /**
     * @return array
     */
    public function getErrors()
    {
        return $this->errors;
    }

    public function getData(
        ReadInterface $file,
        $websiteId,
        $conditionShortName,
        $conditionFullName,
        $bunchSize = 5000
    ) {
        $this->errors = [];

        $headers = $this->getHeaders($file);
        /** @var ColumnResolver $columnResolver */
        $columnResolver = $this->columnResolverFactory
            ->create(['headers' => $headers]);

        $rowNumber = 1;
        $items = [];
        while (false !== ($csvLine = $file->readCsv())) {
            try {
                $rowNumber++;
                if (empty($csvLine)) {
                    continue;
                }
                $rowData = $this->parse(
                    $csvLine,
                    $rowNumber,
                    $websiteId,
                    $conditionShortName,
                    $conditionFullName,
                    $columnResolver
                );

                // protect from duplicate
                $hash = $this->getHash($rowData);
                if (array_key_exists($hash, $this->uniqueHash)) {
                    throw new RowException(
                        __(
                            'Duplicate Row #%1 (duplicates row #%2)',
                            $rowNumber,
                            $this->uniqueHash[$hash]
                        )
                    );
                }
                $this->uniqueHash[$hash] = $rowNumber;

                $items[] = $rowData;
                if (count($items) === $bunchSize) {
                    yield $items;
                    $items = [];
                }
            } catch (RowException $e) {
                $this->errors[] = $e->getMessage();
            }
        }
        if (count($items)) {
            yield $items;
        }
    }
    
    private function getHeaders(ReadInterface $file)
    {
        // check and skip headers
        $headers = $file->readCsv();
        if ($headers === false || count($headers) < 8) {
            throw new \Magento\Framework\Exception\LocalizedException(__('Please correct Matrix Rates File Format.'));
        }
        return $headers;
    }
    
    public function getHash(array $data)
    {
        $countryId = $data['dest_country_id'];
        $regionId = $data['dest_region_id'];
        $zipCode = $data['dest_zip'];
        $zipCodeTo = $data['dest_zip_to'];
        $conditionValue = $data['condition_from_value'];
        $conditionValueTo = $data['condition_to_value'];

        return sprintf("%s-%d-%s-%s-%F-%F", $countryId, $regionId, $zipCode, $zipCodeTo, $conditionValue, $conditionValueTo);
    }
}
