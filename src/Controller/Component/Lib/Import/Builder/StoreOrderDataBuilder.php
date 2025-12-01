<?php

namespace App\Controller\Component\Lib\Import\Builder;

use App\Controller\Component\LocationsServiceComponent;
use Cake\I18n\FrozenDate;

class StoreOrderDataBuilder implements Builder
{
    /**
     * @var LocationsServiceComponent
     */
    private $locationsService;

    /** @var array */
    private $options = [];

    public function __construct(LocationsServiceComponent $locationsService)
    {
        $this->locationsService = $locationsService;
    }

    /**
     * @param array $options
     * @return void
     */
    public function setOptions(array $options)
    {
        $this->options = $options;
    }

    /**
     * @param array $rawDataArray
     * @return array
     */
    public function build(array $rawDataArray)
    {
        $resultsArray = [];

        foreach($rawDataArray as $data) {
            $productCd = &$data['product_cd'];
            if (!isset($resultsArray[$productCd])) {
                $resultsArray[$productCd] = $this->makeParent($data);
            }
            $resultsArray[$productCd]['store_order_allocations'][] = $this->makeAllocation($data);
        }
        return $resultsArray;
    }

    /**
     * @param array $data
     * @return array
     */
    private function makeParent(array $data): array
    {
        return [
            'center_id' => $this->options['center_id'],
            'hacchu_date' => $this->toDate($data['hacchu_date'])->format('Y-m-d'),
            'syukka_date' => $this->options['syukka_date'],
            'product_cd' => $data['product_cd'],
            'irisuu' => $data['irisuu'],
            'store_order_allocations' => []
        ];
    }

    /**
     * @param array $data
     * @return array
     */
    private function makeAllocation(array $data): array
    {
        return [
            'store_no' => $data['store_no'],
            'location_cd' => $this->locationsService->getStoreLocationCd($this->options['center_id'], $data['store_no']),
            'quantity' => $data['quantity']
        ];
    }

    /**
     * @param $str
     * @return FrozenDate
     * @throws \Exception
     */
    private function toDate($str) {
        $dt = date_parse_from_format('ymd', $str);
        if ($dt['errors']) {
            throw new \Exception($str.'を日付に変換できません。');
        }
        return FrozenDate::create($dt['year'], $dt['month'], $dt['day']);
    }
}