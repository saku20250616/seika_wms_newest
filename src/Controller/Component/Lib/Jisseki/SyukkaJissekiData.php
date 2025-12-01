<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/10/07
 * Time: 11:49
 */

namespace App\Controller\Component\Lib\Jisseki;

use App\Controller\Component\ExportInterface;
use App\Controller\Component\Lib\UploadPath\UploadPath;
use App\Model\Table\LocationsTable;
use App\Model\Table\SyukkaShiziRowsTable;
use Cake\ORM\Query;
use Cake\ORM\TableRegistry;

/**
 * Class SyukkaJissekiData
 * @package App\Controller\Component\Lib\Jisseki
 * @property SyukkaShiziRowsTable $SyukkaShiziRows
 * @property ExportInterface $exporter
 */
class SyukkaJissekiData implements JissekiOutput
{
    protected array $headerColumns = [
        '商品コード',
        '店番',
        '出荷日',
        '入数',
        '出荷ケース数'
    ];

    protected $SyukkaShiziRows;

    protected $exporter;

    public function __construct(ExportInterface $exporter)
    {
        $this->exporter = $exporter;

        $this->SyukkaShiziRows = TableRegistry::getTableLocator()->get('SyukkaShiziRows');
    }

    /**
     * @param string $centerId
     * @param string $outputDate
     * @return void
     * @throws \Exception
     */
    public function output(string $centerId, string $outputDate): void
    {
        $this->exporter->output(
            $this->getData($centerId, $outputDate),
            $this->getOutputPath($centerId)
        );
    }

    /**
     * @param $centerId
     * @param $syukkaDate
     * @return array
     */
    public function getData($centerId, $syukkaDate): array
    {
//        return array_merge(
//            [ $this->headerColumns ],
//            $this->getBody($centerId, $syukkaDate)
//        );
        return $this->getBody($centerId, $syukkaDate);
    }

    /**
     * @param string $centerId
     * @param string $syukkaDate
     * @return array
     */
    public function getBody(string $centerId, string $syukkaDate): array
    {
        $query = $this->getQuery($centerId, $syukkaDate);

        return $query
            ->map(function($entity) {
                return [
                    $entity->product_cd,
                    $entity->store_no,
                    $entity->syukka_date->i18nFormat('yyyyMMdd'),
                    $entity->irisuu,
                    $entity->quantity
                ];
            })
            ->toArray();
    }

    /**
     * @param string $centerId
     * @param string $syukkaDate
     * @return \Cake\ORM\Query
     */
    public function getQuery(string $centerId, string $syukkaDate): Query
    {
        $subQuery = $this
            ->SyukkaShiziRows
            ->find()
            ->select([
                'id' => 'SyukkaShiziRows.id',
                'product_cd' => 'SyukkaShiziRows.product_cd',
                'irisuu' => 'SyukkaShiziRows.irisuu',
                'syukka_date' => 'SyukkaShiziRows.syukka_date'
            ])
            ->contain(false)
            ->where([
                'SyukkaShiziRows.center_id' => $centerId,
                'SyukkaShiziRows.syukka_date' => $syukkaDate,
                'SyukkaShiziRows.delivery_id <>' => 0   // 配送便の中止は除外
            ]);

        $syukkaShiziAllocationsTable = TableRegistry::getTableLocator()->get('SyukkaShiziAllocations');
        $locationsTable = TableRegistry::getTableLocator()->get('Locations');
        return $this->SyukkaShiziRows
            ->find()
            ->select([
                'product_cd' => 'SyukkaShiziRows.product_cd',
                'irisuu' => 'SyukkaShiziRows.irisuu',
                'store_no' => 'Locations.no',
                'syukka_date' => 'SyukkaShiziRows.syukka_date',
                'quantity' => $subQuery->func()->sum('Allocations.quantity')
            ])
            ->from([
                'SyukkaShiziRows' => $subQuery
            ])
            ->join([
//                'table' => $this->SyukkaShiziRows->Allocations->getTable(),
                'table' => $syukkaShiziAllocationsTable->getTable(),
                'alias' => 'Allocations',
                'type' => 'INNER',
                'conditions' => 'Allocations.syukka_shizi_row_id=SyukkaShiziRows.id'
            ])
            ->join([
//                'table' => $this->SyukkaShiziRows->Allocations->Locations->getTable(),
                'table' => $locationsTable->getTable(),
                'alias' => 'Locations',
                'type' => 'INNER',
                'conditions' => 'Locations.cd=Allocations.location_cd',
            ])
            ->where([
                'Locations.type' => LocationsTable::LOCATION_TYPE_TENPO,
                ['Locations.no <' => '99'],
            ])
            ->order([
                'SyukkaShiziRows.product_cd',
                'SyukkaShiziRows.irisuu'
            ])
            ->group([
                'SyukkaShiziRows.product_cd',
                'SyukkaShiziRows.irisuu',
                'Locations.no',
                'SyukkaShiziRows.syukka_date'
            ]);
    }

    /**
     * @param string $centerId
     * @return string
     * @throws \Exception
     */
    public function getOutputPath(string $centerId): string
    {
        $uploadPath = new UploadPath($centerId);
        return $uploadPath->getSyukkaJissekiDataFilePath();
    }
}