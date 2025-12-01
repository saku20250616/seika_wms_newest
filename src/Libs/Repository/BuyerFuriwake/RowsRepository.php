<?php

namespace App\Libs\Repository\BuyerFuriwake;

use App\Libs\Repository\BuyerFuriwake\Query\NyukaYoteiRowsQuery;
use App\Libs\Repository\BuyerFuriwake\Query\RowsQueryInterface;
use App\Libs\Repository\BuyerFuriwake\Query\TanaRowsQuery;
use Cake\ORM\Entity;
use Cake\ORM\TableRegistry;

class RowsRepository
{
    /**
     * @var RowsQueryInterface
     */
    private $rowsQuery;

    /**
     * @var \Cake\ORM\Table
     */
    private $syukkaShiziRowsTable;

    public static function createInstance(RowsQueryInterface $rowsQuery): RowsRepository
    {
        return new self($rowsQuery);
    }

    public function __construct(RowsQueryInterface $rowsQuery)
    {
        $this->rowsQuery = $rowsQuery;
        $this->syukkaShiziRowsTable = TableRegistry::getTableLocator()->get('SyukkaShiziRows');
    }

    /**
     * @param array $options
     * @return array
     */
    public function getRows(array $options): array
    {
        $retArray = [];
        foreach($this->rowsQuery->getRows($options) as $entity) {
            if (!$entity->has('syukka_shizi_rows') || count($entity->syukka_shizi_rows) === 0) {
                $this->setEmptySyukkaShiziEntityIfNotExists($entity, $options['syukka_date']);
            }
            $retArray[] = $entity;
        }
        return $retArray;
    }

    /**
     * @param Entity $entity
     * @param $syukkaDate
     * @return void
     */
    private function setEmptySyukkaShiziEntityIfNotExists(Entity $entity, $syukkaDate)
    {
        if (!$entity->has('syukka_shizi_rows')
            || count($entity->syukka_shizi_rows) === 0) {
            $data = [
                'center_id' => $entity->center_id,
                'vendor_cd' => $entity->vendor_cd,
                'product_cd' => $entity->product_cd,
                'irisuu' => $entity->irisuu,
                'origin_id' => $entity->origin_id,
                'from_location_cd' => $entity->location_cd,
                'nyuka_date' => $entity->nyuka_date,
                'syukka_date' => $syukkaDate,
                'hacchu_no' => $entity->hacchu_no,
                'delivery_id' => '',
                'stock' => $entity->stock,
                'total' => 0,
                'print_flg' => 0,
                'collect_flg' => 0,
                'tana_row_id' => $entity->id,
                'allocations' => [],
            ];

            $classType = get_class($this->rowsQuery);
            if ($classType === NyukaYoteiRowsQuery::class) {
                $data['nyuka_yotei_row_id'] = $entity->id;
            } elseif ($classType === TanaRowsQuery::class) {
                $data['tana_row_id'] = $entity->id;
            }
            $entity->syukka_shizi_rows[] = $this->syukkaShiziRowsTable->newEntity($data, ['associated' => ['Allocations']]);
        }
    }
}