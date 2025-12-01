<?php

namespace App\Libs\Repository\BuyerFuriwake\Query;

use App\Model\Table\SyukkaShiziRowsTable;
use App\Model\Table\TanaRowsTable;
use Cake\I18n\FrozenDate;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\Query;

class TanaRowsQuery implements RowsQueryInterface
{
    use LocatorAwareTrait;

    /**
     * @var TanaRowsTable
     */
    private $tanaRowsTable;

    /**
     * @var SyukkaShiziRowsTable
     */
    private $syukkaShiziRowsTable;

    public function __construct()
    {
        $this->tanaRowsTable = $this->fetchTable('TanaRows');
        $this->syukkaShiziRowsTable = $this->fetchTable('SyukkaShiziRows');
    }

    /**
     * @param array $options
     * @return Query
     */
    public function getRows(array $options): Query
    {

        $this->associateSyukkaShiziRows($options['syukka_date']);

        $params = [
            'center_id' => $options['center_id'],
            'date' => FrozenDate::parse($options['syukka_date'])->addDays(-1),
        ];

        if (!empty($options['product_cd'])) {
            $params['product_cd'] = $options['product_cd'];
        }

        $query = $this->tanaRowsTable->find();

        return $query
            ->where($params)
            ->select([
                'id',
                'center_id',
                'location_cd',
                'vendor_cd',
                'product_cd',
                'origin_id',
                'irisuu',
                'nyuka_date',
                'hacchu_no' => $query->expr()->add('NULL'),
                'stock' => 'TanaRows.quantity',
                'Products.name',
                'Origins.name',
                'Vendors.name',
                'staff_id' => $query->expr()->add('NULL'),
                'row_type' => 1,    // 行タイプ
            ])
            ->contain([
                'Products',
                'Vendors',
                'Origins',
                'SyukkaShiziRows' => ['Allocations']
            ]);
    }

    /**
     * 出荷指示テーブルと動的に関連を持たせる
     */
    private function associateSyukkaShiziRows(string $syukkaDate)
    {
        $this->tanaRowsTable
//            ->hasMany('SyukkaShiziRows', [
//                'foreignKey' => [
//                    'center_id',
//                    'from_location_cd',
////                    'hacchu_no',
//                    'vendor_cd',
//                    'product_cd',
//                    'origin_id',
//                    'irisuu',
//                    'nyuka_date'
//                ],
//                'bindingKey' => [
//                    'center_id',
//                    'location_cd',
////                    'hacchu_no',
//                    'vendor_cd',
//                    'product_cd',
//                    'origin_id',
//                    'irisuu',
//                    'nyuka_date'
//                ],
//                'conditions' => [
//                    'SyukkaShiziRows.hacchu_no IS NULL',
//                    'SyukkaShiziRows.syukka_date' => Date::parse($syukkaDate)
//                ],
//                'dependent' => false,
//                'sort' => ['SyukkaShiziRows.delivery_id' => 'ASC'],
//            ]);
        ->hasMany('SyukkaShiziRows', [
                'foreignKey' => 'tana_row_id',
                'dependent' => false,
                'sort' => ['SyukkaShiziRows.delivery_id' => 'ASC']
            ]);
    }
}