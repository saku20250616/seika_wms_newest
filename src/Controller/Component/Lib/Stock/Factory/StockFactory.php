<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/08/16
 * Time: 15:24
 */

namespace App\Controller\Component\Lib\Stock\Factory;


use App\Controller\Component\Lib\Stock\Object\NyukaYoteiStock;
use App\Controller\Component\Lib\Stock\Object\TanaStock;
use App\Model\Entity\NyukaYoteiRow;
use App\Model\Entity\TanaRow;
use Cake\Collection\Collection;
use Cake\ORM\Entity;

class StockFactory
{
    protected $syukkaShiziRowFactory;

    public function __construct(SyukkaShiziRowFactory $factory)
    {
        $this->syukkaShiziRowFactory = $factory;
    }

    public function create(Entity $entity)
    {
        if (get_class($entity) === TanaRow::class) {
            $stock = new TanaStock($entity);
        } elseif (get_class($entity) === NyukaYoteiRow::class) {
            $stock = new NyukaYoteiStock($entity);
        } else {
            throw new \InvalidArgumentException('TanaRowかNyukaYoteiRow以外のエンティティです');
        }

        if (! $entity->has('syukka_shizi_rows')) {
            throw new \InvalidArgumentException('エンティティにsyukka_shizi_rowsプロパティがありません');
        }

        $stock->syukka_shizi_rows = $this->createSyukkaShiziRows($stock, $entity->syukka_shizi_rows);

        return $stock;
    }

    protected function createSyukkaShiziRows($stock, $alreadySyukkaShiziRows)
    {
        $syukkaShiziRowsArray = [];

        $syukkaShiziRowCollection = new Collection($alreadySyukkaShiziRows);

        // 2便　から 4便
        for ($deliveryId = 2; $deliveryId <= 4; $deliveryId++) {
            $syukkaShiziRow = $syukkaShiziRowCollection->firstMatch(['delivery_id' => $deliveryId]);

            if (!$syukkaShiziRow) {
                $syukkaShiziRow = $this->syukkaShiziRowFactory->createFromStock($stock, $deliveryId);
            }

            $syukkaShiziRowsArray[] = $syukkaShiziRow;
        }

        return $syukkaShiziRowsArray;
    }
}