<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/10/10
 * Time: 9:26
 */

namespace App\Controller\Component\Lib\Import\Builder;

use App\Controller\Component\LocationsServiceComponent;
//use Cake\Log\Log;

/**
 * Class FuriwakeDataBuilder
 * @package App\Controller\Component\Lib\KaitsukeData
 * @property LocationsServiceComponent $LocationsService
 */
class FuriwakeDataBuilder implements Builder
{
    /**
     * @var \App\Controller\Component\LocationsServiceComponent
     */
    protected LocationsServiceComponent $LocationsService;

    public function __construct($locationsService)
    {
        $this->LocationsService = $locationsService;
    }

    /**
     * CSVから取得した生データから買付データ配列生成
     * @param array $rawDataRows
     * @return array
     */
    public function build(array $rawDataRows)
    {
        $furiwakeDataRows = [];

        foreach ($rawDataRows as $row) {
            // 2019-05-22 広島では出荷CDが1の商品も省かずに登録するように修正
//            // 数量がゼロか、出荷CDが1の商品は省く
//            if (! $row['quantity'] || (isset($row['syukka_cd']) && $row['syukka_cd'] == 1)) continue;
            if (! $row['quantity']) continue;

            $index = $this->findSameDataRowIndex($furiwakeDataRows, $row);

            if ($index === -1) {
                $furiwakeDataRows[] = $this->makeFuriwakeDataRow($row);
                $index = count($furiwakeDataRows) - 1;
            }
            $furiwakeDataRows[$index]['furiwake_allocations'][] = $this->makeAllocationRow($row);
        }

        $furiwakeDataRows =
            array_map(
                function ($row) {
                    $row['syukka_date'] = $this->parseDate($row['syukka_date']);
                    $row['order_quantity'] = array_reduce(
                        $row['furiwake_allocations'],
                        function ($carry, $item) {
                            return $carry + $item['quantity'];
                        }, 0);
                    unset($row['souko_cd']);

                    return $row;
                },
                $furiwakeDataRows);

        return $furiwakeDataRows;
    }

    private function findSameDataRowIndex(&$array, $row)
    {
        foreach ($array as $index => $kaitsukeDataRow) {
            if ($this->isSameFuriwakeDataRow($row, $kaitsukeDataRow)) {
                return $index;
            }
        }
        return -1;
    }

    protected function makeFuriwakeDataRow(array $row)
    {
        return [
            'center_id' => $row['center_id'],
            'delivery_id' => $row['delivery_id'],
            'from_location_cd' => $this->LocationsService->getSoukoLocationCd($row['center_id'], $row['souko_cd']),
            'souko_cd' => $row['souko_cd'],
            'product_cd' => $row['product_cd'],
            'origin_id' => $row['origin_id'],
            'irisuu' => $row['irisuu'],
            'stock' => $row['stock'],
            'staff_cd' => $row['staff_cd'],
            'syukka_date' => $row['syukka_date'],
            'furiwake_allocations' => [],
            'keppin_flg' => 0,
            'kakou_kbn' => $row['kakou_kbn'],
            'syukka_cd' => $row['syukka_cd']
        ];
    }

    private function makeAllocationRow(array $row)
    {
        return [
            'location_cd' => $this->LocationsService->getStoreLocationCd($row['center_id'], $row['store_no']),
            'store_no' => $row['store_no'],
            'quantity' => $row['quantity']
        ];
    }

    protected function isSameFuriwakeDataRow($a, $b)
    {
        return $a['center_id'] === $b['center_id']
            && $a['delivery_id'] === $b['delivery_id']
            && $a['souko_cd'] === $b['souko_cd']
            && $a['product_cd'] === $b['product_cd']
            && $a['origin_id'] === $b['origin_id']
            && $a['irisuu'] === $b['irisuu']
//            && $a['stock'] === $b['stock']
            && $a['syukka_date'] === $b['syukka_date']
            && $a['syukka_cd'] === $b['syukka_cd'];
    }

    private function parseDate($yyyymmdd)
    {
        return substr($yyyymmdd, 0, 4) .
            '-' . substr($yyyymmdd, 4, 2) .
            '-' . substr($yyyymmdd, 6, 2);
    }
}
