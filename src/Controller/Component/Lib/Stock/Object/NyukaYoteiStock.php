<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/08/16
 * Time: 15:09
 */

namespace App\Controller\Component\Lib\Stock\Object;

use Cake\ORM\Entity;

/**
 * Class NyukaYoteiStock
 * @package App\Controller\Component\Lib\Stock\Object
 */
class NyukaYoteiStock extends Stock
{
    /**
     * NyukaYoteiStock constructor.
     * @param Entity $entity
     */
    public function __construct(Entity $entity)
    {
        parent::__construct($entity);
        $this->nyuka_yotei_row_id = $entity->id;
        $this->nyuka_date = $entity->nyuka_yotei_date;
        $this->hacchu_no = $entity->hacchu_no;
        $this->binshitei_flg = $entity->binshitei_flg;
    }

    /**
     * @param $syukkaDate
     * @param $deliveryId
     * @return array
     */
    public function toSyukkaShiziData($syukkaDate, $deliveryId)
    {
        $syukkaShiziData =  parent::toSyukkaShiziData($syukkaDate, $deliveryId);

        $syukkaShiziData['nyuka_yotei_row_id'] = $this->nyuka_yotei_row_id;
        $syukkaShiziData['hacchu_no'] = $this->hacchu_no;

        return $syukkaShiziData;
    }
}