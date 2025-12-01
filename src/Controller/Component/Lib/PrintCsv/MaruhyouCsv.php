<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/10/30
 * Time: 13:39
 */

namespace App\Controller\Component\Lib\PrintCsv;

use App\Model\Entity\SyukkaShiziRow;

/**
 * Class MaruhyouCsv
 * @package App\Controller\Component\Lib\PrintCsv
 */
class MaruhyouCsv
{
    private $syukkasakiLocations;

    private $_locationNoOrNameArrayCache;

    private int $max;

    /**
     * MaruhyouCsv constructor.
     * @param array $locations
     * @param int $max
     */
    public function __construct(array $locations, int $max = 50)
    {
        $this->syukkasakiLocations = $locations;
        $this->max = $max;
    }

    /**
     * CSV出力用の配列を生成して返す
     * 出力行がない場合はfalseを返す
     *
     * @param array $syukkaShiziRows 出荷指示エンティティの配列
     * @return array|bool
     */
    public function csvData($syukkaShiziRows, $options = [])
    {
        $csvData[] = $this->createHeaderRow();

        foreach($syukkaShiziRows as $entity) {
            $csvRowData = $this->makeRow($entity, $options);
            // 合計が0以上の商品のみ対象
            if ($csvRowData[6] > 0) {
                $csvData[] = $csvRowData;
            }
        }

        // ヘッダ行しかない場合はfalse
        if (count($csvData) < 2) {
            return false;
        }

        return $csvData;
    }

    /**
     * @return array
     */
    protected function createHeaderRow()
    {
        $headerColumns= [
            '便名',
            '出荷日',
            '備考',
            '商品名',
            '産地名',
            '入数',
            '合計',
        ];

        for($j = 0; $j < 2; $j++) {
            for ($i = 1; $i <= $this->max; $i++) {
                $headerColumns[] = $i;
            }
        }

        return $headerColumns;
    }

    /**
     * @return array
     */
    protected function locationNoOrNameArray()
    {
        if (empty($this->_locationNoOrNameArrayCache)) {
            $this->_locationNoOrNameArrayCache =
                array_pad(array_map(function($location) {
                    return $location->isStore() ? $location->no : $location->name;
                }, $this->syukkasakiLocations), $this->max, 0);
        }
        return $this->_locationNoOrNameArrayCache;
    }

    /**
     * @param SyukkaShiziRow $entity
     * @param array $options
     * @return array
     */
    protected function makeRow(SyukkaShiziRow $entity, array $options)
    {
        $data = $this->makeBaseRow($entity, $options);

        $quantityArray = [];

        foreach($this->syukkasakiLocations as $location) {
            $value = 0;
            // 出荷先の割当数を検索して取得
            foreach($entity->allocations as $allocation) {
                if ($allocation->location->cd == $location->cd) {
                    $value = $allocation->quantity;
                    break;
                }
            }
            // 配列にプッシュ
            $quantityArray[] = $value;
        }

        $quantityArray = array_pad($quantityArray, $this->max, 0);

        $data = array_merge($data, $this->locationNoOrNameArray(), $quantityArray);

        return $data;
    }

    /**
     * @param SyukkaShiziRow $entity
     * @param array $options
     * @return array
     */
    protected function makeBaseRow(SyukkaShiziRow $entity, array $options)
    {
        if ($entity->delivery) {
            $bin = preg_replace('/便$/u', '', $entity->delivery->name);
        } else {
            $bin = "";
        }
        return [
            $bin,
            $entity->syukka_date->i18nFormat('yyyyMMdd'),
            $this->bikou($entity),
            $entity->product ? $entity->product->name : '',
            $entity->origin ? preg_replace('/産$/u', '', $entity->origin->name) : '',
            $entity->irisuu,
            array_reduce($entity->allocations, function($carry, $allocation) {
                return $carry + $allocation->quantity;
            }, 0)   // 店舗出荷の総数
        ];
    }

    /**
     * @param SyukkaShiziRow $entity
     * @return string
     */
    protected function bikou(SyukkaShiziRow $entity)
    {
        if ($entity->print_row_no) {
            return sprintf("No.%d　%s　%s",
                $entity->print_row_no,
                $entity->zaikoKubunName(),
                $entity->has('vendor') ? $entity->vendor->name : ''
            );
        }
        return "";
    }
}
