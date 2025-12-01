<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/08/05
 * Time: 15:43
 */

namespace App\Controller\Component\Lib\Import\Parser;


use App\Controller\Component\LocationsServiceComponent;
use Cake\Error\FatalErrorException;

abstract class FuriwakeDataParser implements Parser
{
    private $centerId;
    private $keppinFlg;
    private $LocationsService;

    public function __construct($centerId, $keppinFlg, LocationsServiceComponent $locationsService)
    {
        $this->centerId = $centerId;
        $this->keppinFlg = $keppinFlg;
        $this->LocationsService = $locationsService;
    }

    public function parse(array $rawData, $index)
    {
        // 注意　PHPSpreadsheetで読み込んだデータでは数値がfloat型になっている可能性あり
        // そのままではモデルのvalidationで引っかかるためint型にキャストしている
        $data = [
            'center_id' => $this->centerId,
            'delivery_id' => (int)$rawData[0],
            'product_cd' => $rawData[1],
            'staff_cd' => (int)$rawData[2],
            'kakou_kbn' => (int)$rawData[3],
//            'shipping_cd' => '',
            'syukka_cd' => (int)$rawData[4],
            'syukka_date' => $this->convertDate($rawData[5]),   //日付データは先に変換済み
            'irisuu' => (int)$rawData[6],
            'irisuu_unit' => (string)$rawData[7],
            'stock_quantiy' => (int)$rawData[8],
            'order_quantity' => !empty($rawData[9]) ? (int)$rawData[9] : 0,
            'origin_id' => !empty($rawData[110]) ? (int)$rawData[110] : 0,
            'origin_name' => isset($rawData[111]) ? $rawData[111] : '',
            'from_location_cd' => $this->LocationsService->getHonbuLocationCd($this->centerId),
            'keppin_flg' => $this->keppinFlg ? 1 : 0,
            'furiwake_allocations' => $this->parseFuriwakeAllocations($rawData),
        ];

        return $data;
    }

    private function parseFuriwakeAllocations($rawData)
    {
        $retArray = [];

        for ($j = 0; $j < 50; $j++) {
            $index = 10 + $j;

            if (isset($rawData[$index]) && !empty($rawData[$index])) {
                $quantity = $rawData[$index];   // 数量取得
                $no = $rawData[$index + 50];    // 店舗番号取得

                if ($quantity) {
                    if ($no === '') {
                        throw new FatalErrorException('無効なCSVデータです。店舗番号と数量の組み合わせが一致しません');
                    }

                    $allocation = [
                        'store_no' => (int)$no,
                        'location_cd' => $this->LocationsService->getStoreLocationCd($this->centerId, $no),
                        'quantity' => (int)$quantity,
                    ];

                    $retArray[] = $allocation;
                }
            }
        }

        return $retArray;
    }

    abstract protected function convertDate($dateStr);
}
