<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/08/05
 * Time: 17:14
 */

namespace App\Controller\Component\Lib\Import\Parser;


use App\Controller\Component\LocationsServiceComponent;

class KeppinFuriwakeDataParser implements Parser
{
    private $allocationsMap = [];

    private $centerId;
    private $syukkaDate;
    private $LocationsService;
    private $keppinFlg;

    public function __construct($centerId, $syukkaDate, LocationsServiceComponent $locationsService, $keppinFlg)
    {
        $this->centerId = $centerId;
        $this->syukkaDate = $syukkaDate;
        $this->LocationsService = $locationsService;
        $this->keppinFlg = $keppinFlg;
    }

    /**
     * 配列データ生成
     *
     * @param array $rawData
     * @param $index
     * @return array|bool
     */
    public function parse(array $rawData, $index)
    {
        // ヘッダ行の場合
        if ($index === 0) {
            $this->allocationsMap = $this->_getAllocationsMap($rawData);
            return false;
        }

        $data = [
            'center_id' => (int)$this->centerId,
            'syukka_date' => $this->syukkaDate,
            'product_cd' => $rawData[0],
            'origin_id' => (int)$rawData[2],
            'irisuu' => (int)$rawData[4],
            'vendor_cd' => $rawData[5],
            'delivery_id' => (int)$rawData[7],
            'staff_cd' => '0',
            'order_quantity' => (int)$rawData[8],
            'keppin_flg' => $this->keppinFlg,
        ];

        $data['furiwake_allocations'] = $this->_getAllocations($rawData);

        return $data;
    }


    /**
     * インポートファイルのヘッダ行から発送先店舗(本部、加工所含む)のロケーションデータを
     * 配列にして取得
     *
     * @param array $headerRawData
     * @return array
     */
    private function _getAllocationsMap(array $headerRawData)
    {
        $allocations = [];

        $storeNoArray = array_slice($headerRawData, 9);

        foreach($storeNoArray as $no) {
            if ($no === '本部') {
                $no = 1;
                $locationCd = $this->LocationsService->getHonbuLocationCd($this->centerId);
            } elseif ($no === '加工所') {
                $no = 3;
                $locationCd = $this->LocationsService->getKakoujoLocationCd($this->centerId);
            } else {
                $locationCd = $this->LocationsService->getStoreLocationCd($this->centerId, $no);
            }

            $allocations[] = [
                'no' => (int)$no,
                'location_cd' => $locationCd
            ];
        }

        return $allocations;
    }

    /**
     * インポートデータの行よりFuriwakeAllocation または KeppinFuriwakeAllocationsの
     * 配列データを生成
     *
     * @param array $rawData
     * @return array
     */
    private function _getAllocations(array $rawData)
    {
        $allocations = [];

        foreach(array_slice($rawData, 9) as $j => $quantity) {
            if ($quantity) {
                $allocations[] = [
                    'store_no' => $this->allocationsMap[$j]['no'],
                    'location_cd' => $this->allocationsMap[$j]['location_cd'],
                    'quantity' => (int)$quantity
                ];
            }
        }

        return $allocations;
    }
}