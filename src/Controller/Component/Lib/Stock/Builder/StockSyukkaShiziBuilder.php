<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/08/16
 * Time: 9:56
 */

namespace App\Controller\Component\Lib\Stock\Builder;


use Cake\I18n\Date;
use Cake\ORM\Entity;

interface StockSyukkaShiziBuilder
{
    public function create(Date $syukkaDate, Entity $entity);
}
