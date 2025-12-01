<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/08/16
 * Time: 15:01
 */

namespace App\Controller\Component\Lib\Stock\Object;


use Cake\ORM\Entity;

/**
 * Class TanaStock
 * @package App\Controller\Component\Lib\Stock\Object
 */
class TanaStock extends Stock
{
    /**
     * TanaStock constructor.
     * @param Entity $entity
     */
    public function __construct(Entity $entity)
    {
        parent::__construct($entity);
        $this->nyuka_date = $entity->nyuka_date;
        $this->tana_row_id = $entity->id;
    }

    /**
     * @param $syukkaDate
     * @param $deliveryId
     * @return array
     */
    function toSyukkaShiziData($syukkaDate, $deliveryId)
    {
        $syukkaShiziData = parent::toSyukkaShiziData($syukkaDate, $deliveryId);

        $syukkaShiziData['tana_row_id'] = $this->tana_row_id;

        return $syukkaShiziData;
    }
}