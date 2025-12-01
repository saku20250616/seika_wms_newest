<?php

namespace App\Controller\Component\Lib\Import\Parser;

//use App\Controller\Component\LocationsServiceComponent;

class StoreOrderDataParser implements Parser
{
    public function parse(array $rawData, $index)
    {
        return [
            'hacchu_date' => $rawData[14],
            'store_no' => $rawData[0],
            'product_cd' => $rawData[4],
            'irisuu' => $rawData[7],
            'quantity' => $rawData[9] ?: 0,
        ];
    }
}