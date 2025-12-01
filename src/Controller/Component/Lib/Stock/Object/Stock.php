<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/08/16
 * Time: 14:57
 */

namespace App\Controller\Component\Lib\Stock\Object;


use Cake\ORM\Entity;

abstract class Stock
{
    public $center_id;
    public $location_cd;
    public $stock_date;
    public $nyuka_date;
    public $product_cd;
    public $product_name;
    public $origin_id;
    public $origin_name;
    public $irisuu;
    public $vendor_cd;
    public $vendor_name;
    public $quantity;
    public $hacchu_no;
    public $tana_row_id = null;
    public $nyuka_yotei_row_id = null;
    public $binshitei_flg;
    public $syukka_shizi_rows;

    public function __construct(Entity $entity)
    {
        $this->center_id = $entity->center_id;
        $this->location_cd = $entity->location_cd;
        $this->product_cd = $entity->product_cd;
        $this->product_name = $entity->has('product') ? $entity->product->name : '';
        $this->origin_id = $entity->origin_id;
        $this->origin_name = $entity->has('origin') ? $entity->origin->name : '';
        $this->irisuu = $entity->irisuu;
        $this->vendor_cd = $entity->vendor_cd;
        $this->vendor_name = $entity->has('vendor') ? $entity->vendor->name : '';
        $this->quantity = $entity->quantity;
    }

    /**
     * create SyukkaShiziRow Entity raw data
     *
     * @param $syukkaDate
     * @param $deliveryId
     * @return array
     */
    public function toSyukkaShiziData($syukkaDate, $deliveryId)
    {
        return [
            'center_id' => $this->center_id,
            'vendor_cd' => $this->vendor_cd,
            'product_cd' => $this->product_cd,
            'irisuu' => $this->irisuu,
            'origin_id' => $this->origin_id,
            'from_location_cd' => $this->location_cd,
            'nyuka_date' => $this->nyuka_date,
            'syukka_date' => $syukkaDate,
            'delivery_id' => $deliveryId,
            'total' => 0,
            'print_flg' => 0,
            'collect_flg' => 0,
            'allocations' => []
        ];
    }
}