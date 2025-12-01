<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/10/30
 * Time: 15:36
 */

namespace App\Controller\Component\Lib\PrintCsv;


use App\Model\Entity\SyukkaShiziRow;

class MaruhyouKenpinCsv extends MaruhyouCsv
{
    protected function makeBaseRow(SyukkaShiziRow $entity, array $options)
    {
        return [
            preg_replace('/便$/u', '', $entity->delivery->name),
            $entity->syukka_date->i18nFormat('yyyyMMdd'),
            $this->bikou($entity),
            $entity->product ? $entity->product->name : '',
            $options['origin'],
            $options['irisuu'],
            array_reduce($entity->allocations, function($carry, $allocation) {
                return $carry + $allocation->quantity;
            }, 0)   // 店舗出荷の総数
        ];
    }
}