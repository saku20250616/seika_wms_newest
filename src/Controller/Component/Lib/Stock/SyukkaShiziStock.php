<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/08/16
 * Time: 9:48
 */

namespace App\Controller\Component\Lib\Stock;

class SyukkaShiziStock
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
    public $syukka_shizi_rows = [];

    public function __construct(Entity $entity)
    {
        $this->center_id = $entity->center_id;
        $this->location_cd = $entity->location_cd;
        $this->product_cd = $entity->product_cd;
        $this->product_name = $entity->has('product') ? $entity->product->name : '';
        $this->origin_id = $entity->origin_id;
        $this->origin_name = $entity->has('origin') ? $entity->origin->name : '';
        $this->irisuu = $entity->irisuu;
        $this->nyuka_date = $entity->nyuka_date;
        $this->vendor_cd = $entity->vendor_cd;
        $this->vendor_name = $entity->has('vendor') ? $entity->vendor->name : '';
        $this->quantity = $entity->quantity;
        $this->hacchu_no = $entity->has('hacchu_no') ? $entity->hacchu_no : '';
    }
}