<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/08/16
 * Time: 14:28
 */

namespace App\Controller\Component\Lib\Stock\Factory;


use App\Controller\Component\Lib\Stock\Object\Stock;
use App\Model\Table\SyukkaShiziRowsTable;
use Cake\I18n\Date;
use Cake\ORM\TableRegistry;

class SyukkaShiziRowFactory
{
    /** @var SyukkaShiziRowsTable */
    protected $SyukkaShiziRows;

    protected $syukkaDate;

    public function __construct($syukkaDate)
    {
        $this->SyukkaShiziRows = TableRegistry::getTableLocator()->get('SyukkaShiziRows');

        $this->syukkaDate = $syukkaDate;
    }

    public function createFromStock(Stock $stock, int $deliveryId)
    {
        $syukkaShiziData = $stock->toSyukkaShiziData($this->syukkaDate, $deliveryId);

        return $this->SyukkaShiziRows->newEntity($syukkaShiziData);
    }
}