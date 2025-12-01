<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/08/15
 * Time: 20:17
 */

namespace App\Controller\Component\Lib\Stock;


use App\Model\Entity\NyukaYoteiRow;
use App\Model\Entity\TanaRow;
use App\Model\Table\SyukkaShiziRowsTable;
use Cake\Collection\Collection;
use Cake\Error\FatalErrorException;
use Cake\I18n\Date;
use Cake\ORM\Entity;

class StockBuilder
{
    public function __construct(SyukkaShiziRowsTable $table) {
        $this->SyukkaShiziRows = $table;
    }

    public function createObject(Entity $entity)
    {
        if (get_class($entity) === TanaRow::class) {
            return new TanaStock($entity);
        } elseif (get_class($entity) === NyukaYoteiRow::class) {
            return new NyukaYoteiStock($entity);
        }

        throw new FatalErrorException('無効なエンティティです');
    }

    public function create(Entity $entity, $syukkaDate)
    {
        $stock = $this->createObject($entity);

        $syukkaDate = Date::parse($syukkaDate);
        $this->setSyukkaShiziRowsDelivery2To4($stock, $entity, $syukkaDate);

        return $stock;
    }

    public function createNewSyukkaShiziRowFromStock(StockImpl $stock, $deliveryId, $syukkaDate)
    {
        return $this->SyukkaShiziRows->newEntity([
            'center_id' => $stock->center_id,
            'vendor_cd' => $stock->vendor_cd,
            'product_cd' => $stock->product_cd,
            'irisuu' => $stock->irisuu,
            'origin_id' => $stock->origin_id,
            'from_location_cd' => $stock->location_cd,
            'nyuka_date' => $stock->nyuka_date,
            'syukka_date' => $syukkaDate,
            'delivery_id' => $deliveryId,
            'tana_row_id' => $stock->tana_row_id,
            'nyuka_yotei_row_id' => $stock->nyuka_yotei_row_id,
            'hacchu_no' => isset($stock->hacchu_no) ? $stock->hacchu_no : null,
            'total' => 0,
            'print_flg' => 0,
            'collect_flg' => 0,
            'allocations' => []
        ], ['associated' => ['allocations']]);
    }

    public function setSyukkaShiziRowsDelivery2To4(StockImpl $stock, Entity $entity, $syukkaDate)
    {
        $syukkaShiziRowEntityArray = [];

        for($deliveryId = 2; $deliveryId <= 4; $deliveryId++) {

            $syukkaShiziRowEntity = $this->findDeliveryIdMatch($entity->syukka_shizi_rows, $deliveryId);

            if (! $syukkaShiziRowEntity) {
                $syukkaShiziRowEntity = $this->createNewSyukkaShiziRowFromStock($stock, $deliveryId, $syukkaDate);
            }

            $syukkaShiziRowEntityArray[] = $syukkaShiziRowEntity;
        }

        $stock->syukka_shizi_rows =  $syukkaShiziRowEntityArray;
    }

    private function findDeliveryIdMatch(array $syukkaShiziRows, $deliveryId)
    {
        foreach($syukkaShiziRows as $syukkaShiziRow) {
            if ((int)$syukkaShiziRow->delivery_id === (int)$deliveryId) {
                return $syukkaShiziRow;
            }
        }
        return null;
    }

}