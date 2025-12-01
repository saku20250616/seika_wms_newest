<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2019/04/30
 * Time: 15:43
 */

namespace App\Controller\Component\Lib\Import\Builder;

class IchibaTanaDataBuilder implements Builder
{
    /**
     * @var array
     */
    protected $staticData;

    public function __construct($staticData)
    {
        $this->staticData = $staticData;
    }

    public function build(array $rawDataArray)
    {
        $resultsArray = [];

        foreach($rawDataArray as $rawData) {
            if ($rawData['quantity'] > 0) {
                $resultsArray[] = array_merge($this->staticData, $rawData);
            }
        }

        return $this->groupRows($resultsArray);
    }

    /**
     * 商品CD、産地、入数が同一の行は数量を合算して一つの行にして返す
     * @param $array
     * @return array
     */
    protected function groupRows($array)
    {
        $result = [];

        foreach($array as $row) {
            $key = $row['product_cd'] . '|' . $row['origin_id'] . '|' . $row['irisuu'] . '|' . $row['nyuka_date'];

            if (!isset($result[$key])) {
                $result[$key] = $row;
            } else {
                $result[$key]['quantity'] += $row['quantity'];
            }
        }

        return array_values($result);
    }
}
