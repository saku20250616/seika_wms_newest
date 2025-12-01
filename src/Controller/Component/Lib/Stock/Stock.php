<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/08/15
 * Time: 19:13
 */

namespace App\Controller\Component\Lib\Stock;

use Cake\ORM\Entity;

class Stock implements StockImpl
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
}