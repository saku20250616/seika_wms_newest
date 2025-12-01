<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/10/10
 * Time: 13:19
 */

namespace App\Controller\Component\Lib\Import\Parser;

/**
 * Class FuriwakeDataPreParser
 * @package App\Controller\Component\Lib\Parser
 */
class FuriwakeDataPreParser implements Parser
{
    public function parse(array $rawData, $index)
    {
        return [
            'delivery_id' => (int)$rawData[0],                  // 便
            'center_id' => (int)$rawData[1],                    // エリアコード
            'souko_cd' => (int)$rawData[2],                     // 倉庫コード
            'product_cd' => $rawData[3],                        // 商品コード
            'store_no' => (int)$rawData[4],                     // 店番
            'staff_cd' => (int)$rawData[5],                     // 担当者コード
            'kakou_kbn' => (int)$rawData[6],                    // 加工区分
            'syukka_cd' => $rawData[7],                         // 値付区分
            'syukka_date' => $rawData[8],                       // 販売日
            'irisuu' => (int)$rawData[9],                       // 入数
//          'irisuu_unit' => $rawData[10],                      // 入数単位
            'stock' => (int)$rawData[11],                       // 在庫軽
            'quantity' => (int)$rawData[12],                    // 発注ケース数
            'origin_id' => (int)$rawData[13],                   // 産地CD
//          'origin' => $rawData[14]                            // 産地名
        ];
    }
}