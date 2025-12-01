<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/10/14
 * Time: 11:47
 */

namespace App\Controller\Component\Lib\Import\Parser;


class TanaDataParser implements Parser
{
    public function parse(array $rawData, $index)
    {
        return [
            'center_id' => (int)$rawData[0],
            'souko_cd' => (int)$rawData[1],
            'product_cd' => $rawData[2],
//            'product_name' => $rawData[3],
            'origin_id' => (int)$rawData[4],
//            'origin_name' => $rawData[5],
            'irisuu' => $rawData[6],
            'quantity' => $rawData[7],
            'kubun' => $rawData[8],
            'note' => ''
        ];
    }
}