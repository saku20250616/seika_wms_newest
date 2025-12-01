<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/08/15
 * Time: 21:52
 */

namespace App\Controller\Component\Lib\Stock;


use Cake\ORM\Entity;

class NyukaYoteiStock extends Stock
{
    public function __construct(Entity $entity)
    {
        parent::__construct($entity);
        $this->nyuka_yotei_row_id = $entity->id;
        $this->nyuka_date = $entity->nyuka_yotei_date;
        $this->hacchu_no = $entity->has('hacchu_no') ? $entity->hacchu_no : '';
        $this->binshitei_flg = $entity->binshitei_flg;
    }
}