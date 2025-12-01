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
 * Class KaitsukeDataBuilder
 * @package App\Controller\Component\Lib\KaitsukeData
 * @property LocationsServiceComponent $LocationsService
 */
class KaitsukeDataBuilder extends FuriwakeDataBuilder
{
    protected function makeFuriwakeDataRow(array $row): array
    {
        return [
            'center_id' => $row['center_id'],
            'delivery_id' => $row['delivery_id'],
            'from_location_cd' => $this->LocationsService->getSoukoLocationCd($row['center_id'], $row['souko_cd']),
            'souko_cd' => $row['souko_cd'],
            'product_cd' => $row['product_cd'],
            'origin_id' => 0,
            'irisuu' => $row['irisuu'],
            'stock' => $row['stock'],
            'staff_cd' => $row['staff_cd'],
            'syukka_date' => $row['syukka_date'],
            'furiwake_allocations' => [],
            'keppin_flg' => 1,
            'kakou_kbn' => $row['kakou_kbn'],
        ];
    }

    protected function isSameFuriwakeDataRow($a, $b): bool
    {
        return $a['center_id'] === $b['center_id']
            && $a['delivery_id'] === $b['delivery_id']
            && $a['souko_cd'] === $b['souko_cd']
            && $a['product_cd'] === $b['product_cd']
//            && $a['origin_id'] === $b['origin_id']
            && $a['irisuu'] === $b['irisuu']
//            && $a['stock'] === $b['stock']
            && $a['syukka_date'] === $b['syukka_date'];
    }
}
