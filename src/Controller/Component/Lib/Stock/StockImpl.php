<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/08/15
 * Time: 20:32
 */

namespace App\Controller\Component\Lib\Stock;


use Cake\ORM\Entity;

interface StockImpl
{
    public function __construct(Entity $entity);
}