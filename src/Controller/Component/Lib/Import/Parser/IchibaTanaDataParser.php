<?php
namespace App\Controller\Component\Lib\Import\Parser;

class IchibaTanaDataParser implements Parser
{
    public function parse(array $rawData, $index)
    {
        if ($this->hasEmpty($rawData, [0, 2, 6, 7, 11])) {
            return false;
        }

        return [
            'product_cd' => $rawData[0],
            'origin_id' => (int)$rawData[2],
            'irisuu' => (int)$rawData[6],
            'quantity' => (int)$rawData[7],
            'nyuka_date' => $this->serialToDate($rawData[11])
        ];
    }

    /**
     * エクセルのシリアル値を日付YYYY-MM-DDに変換
     *
     * @param int $serial
     * @return string
     */
    protected function serialToDate($serial)
    {
        return date('Y-m-d', ($serial - 25569) * 60 * 60 * 24);
    }

    /**
     * 必須項目に空欄があるか
     * @param array $array 検査する配列
     * @param array $indexes 検査する配列要素番号の配列
     * @return bool 空値があればtrueなければfalse
     */
    protected function hasEmpty(array $array, array $indexes) {
        foreach($indexes as $index) {
            if (!isset($array[$index]) || empty($array[$index])) {
                return true;
            }
        }
        return false;
    }
}
