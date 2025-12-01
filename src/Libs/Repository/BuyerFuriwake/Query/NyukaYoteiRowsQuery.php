<?php

namespace App\Libs\Repository\BuyerFuriwake\Query;

use App\Model\Table\NyukaYoteiRowsTable;
use App\Model\Table\SyukkaShiziRowsTable;
use Cake\I18n\FrozenDate;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\Query;

class NyukaYoteiRowsQuery implements RowsQueryInterface
{
    use LocatorAwareTrait;

    /**
     * @var NyukaYoteiRowsTable
     */
    private $nyukaYoteiRowsTable;
    /**
     * @var SyukkaShiziRowsTable
     */
    private $syukkaShiziRowsTable;

    public function __construct()
    {
        $this->nyukaYoteiRowsTable = $this->fetchTable('NyukaYoteiRows');
        $this->syukkaShiziRowsTable = $this->fetchTable('SyukkaShiziRows');
    }

    /**
     * @param array $options
     * @return Query
     */
    public function getRows(array $options): Query
    {
        $this->associateSyukkaShiziRows();

        $params = [
            'center_id' => $options['center_id'],
            'nyuka_yotei_date' => FrozenDate::parse($options['syukka_date']),
        ];

        if (!empty($options['product_cd'])) {
            $params['product_cd'] = $options['product_cd'];
        }

        return $this->nyukaYoteiRowsTable
            ->find()
            ->where($params)
            ->where(["hacchu_no NOT LIKE" => '9999%'])
            ->select([
                'id',
                'center_id',
                'location_cd',
                'vendor_cd',
                'product_cd',
                'origin_id',
                'irisuu',
                'NyukaYoteiRows__nyuka_date' => 'NyukaYoteiRows.nyuka_yotei_date',
                'nyuka_yotei_date',
                'hacchu_no',
                'stock' => 'NyukaYoteiRows.quantity',
                'Products.name',
                'Origins.name',
                'Vendors.name',
                'staff_id',
                'row_type' => 2,
                'modified'
            ])
            ->contain([
                'Products',
                'Vendors',
                'Origins',
                'SyukkaShiziRows' => [
                    'Allocations',
                    'MochikaeriYoteiRows' => [
                        'NyukaRows'
                    ]
                ],
                'NyukaRows',
            ])
            ->where(["hacchu_no NOT LIKE" => '9999%'])
            ->order([
                'center_id',
                'location_cd',
                'product_cd',
                'origin_id',
                'irisuu'
            ]);
    }

    /**
     * 出荷指示テーブルと動的に関連を持たせる
     */
    private function associateSyukkaShiziRows()
    {
        $this->nyukaYoteiRowsTable
//            ->hasMany('SyukkaShiziRows', [
//                'foreignKey' => [
//                    'center_id',
//                    'from_location_cd',
//                    'hacchu_no',
//                    'vendor_cd',
//                    'product_cd',
//                    'origin_id',
//                    'irisuu',
//                    'nyuka_date'
//                ],
//                'bindingKey' => [
//                    'center_id',
//                    'location_cd',
//                    'hacchu_no',
//                    'vendor_cd',
//                    'product_cd',
//                    'origin_id',
//                    'irisuu',
//                    'nyuka_yotei_date'
//                ],
//                'dependent' => false,
//                'sort' => ['SyukkaShiziRows.delivery_id' => 'ASC'],
//            ]);
        ->hasMany('SyukkaShiziRows', [
                'foreignKey' => 'nyuka_yotei_row_id',
                'dependent' => false,
                'sort' => ['SyukkaShiziRows.delivery_id' => 'ASC'],
            ]);
    }
}