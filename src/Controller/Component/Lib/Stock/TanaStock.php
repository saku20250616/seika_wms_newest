<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/08/15
 * Time: 20:26
 */

namespace App\Controller\Component\Lib\Stock;


use Cake\ORM\Entity;

class TanaStock extends Stock
{
    public function __construct(Entity $entity)
    {
        parent::__construct($entity);
        $this->nyuka_date = $entity->nyuka_date;
        $this->tana_row_id = $entity->id;
    }
}