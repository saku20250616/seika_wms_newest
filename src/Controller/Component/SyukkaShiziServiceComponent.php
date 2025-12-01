<?php

/**
 * Created by PhpStorm.
 * User: soda
 * Date: 2018/09/09
 * Time: 18:24
 */

namespace App\Controller\Component;

use App\Model\Table\LocationsTable;
use Cake\Controller\Component;
use Cake\Datasource\EntityInterface;
use Cake\I18n\Date;
use Cake\I18n\FrozenDate;
use Cake\ORM\Entity;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\TableRegistry;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

/**
 * Class SyukkaShiziServiceComponent
 * @package App\Controller\Component
 * @property LocationsServiceComponent $LocationsService
 * @property \App\Controller\Component\ExcelComponent $Excel
 * @property \App\Model\Table\NyukaYoteiRowsTable $NyukaYoteiRows
 * @property \App\Model\Table\TanaRowsTable $TanaRows
 * @property \App\Model\Table\SyukkaShiziRowsTable $SyukkaShiziRows
 * @property \App\Model\Table\KeppinRowsTable $KeppinRows
 */
class SyukkaShiziServiceComponent extends Component
{
    use LocatorAwareTrait;

    public $components = [
        'Excel',
        'LocationsService',
    ];

    /**
     * インポート・エクスポートデータヘッダで店舗番号が始まる列
     * @var int
     */
    private $LocationNoColumnOffset = 15;
    private array $soukoLocations;
    /**
     * @var array|false
     */
    private $soukoShortNameMap;

//    public function initialize(array $config): void
//    {
//        $this->NyukaYoteiRows = TableRegistry::getTableLocator()->get('NyukaYoteiRows');
//
//        $this->TanaRows = TableRegistry::getTableLocator()->get('TanaRows');
//
//        $this->SyukkaShiziRows = TableRegistry::getTableLocator()->get('SyukkaShiziRows');
//
//        $this->KeppinRows = TableRegistry::getTableLocator()->get('KeppinRows');
//    }

    /**
     * バイヤー出荷指示画面用のリスト取得
     * @param int $centerId センターID
     * @param string $syukkaDate 出荷日
     * @param int $staffId 担当者ID
     * @return array
     */
    public function getStockSyukkaShiziRows($centerId, $syukkaDate, $staffId = null)
    {
        // 当日入荷予定
        $nyukaYoteiRows = $this->_getNyukaYoteiSubQuery($centerId, $syukkaDate, $staffId);

        // 当日欠品振分
        $keppinRows = $this->_getKeppinRowsSubQuery($centerId, $syukkaDate);

        if ($staffId) {
            //担当者の指定があれば、担当者の入荷予定と当日欠品の情報のみ
            $stockArray = array_merge($nyukaYoteiRows, $keppinRows);
        } else {
            // 担当者の指示がなければ前日在庫のリストも表示

            // 前日在庫
            $tanaYoteiRows = $this->_getTanaRowsSubQuery($centerId, $syukkaDate);
            // 棚卸と入荷予定をマージして、商品,産地,入数,入荷日順で並び変える
            $stockArray = array_merge($tanaYoteiRows, $nyukaYoteiRows, $keppinRows);
        }

        usort($stockArray, function ($a, $b) {
            if ($a->product_cd < $b->product_cd) return -1;
            if ($a->product_cd > $b->product_cd) return 1;
            if ($a->irisuu < $b->irisuu) return -1;
            if ($a->irisuu > $b->irisuu) return 1;
            if ($a->origin_id < $b->origin_id) return -1;
            if ($a->origin_id > $b->origin_id) return 1;
            if ($a->row_type > $b->row_type) return -1;
            if ($a->row_type < $b->row_type) return 1;
            if ($a->nyuka_date > $b->nyuka_date) return -1;
            if ($a->nyuka_date < $b->nyuka_date) return 1;
            if ($a->location_cd < $b->lcoation_cd) return -1;
            if ($a->location_cd > $b->location_cd) return 1;

            return 0;
        });

        return $stockArray;
    }

    private function _getNyukaYoteiSubQuery($centerId, $syukkaDate, $staffId = null)
    {
//        $NyukaYoteiRows = $this->NyukaYoteiRows;
        $nyukaYoteiRowsTable = $this->fetchTable('NyukaYoteiRows');

        // 動的に出荷指示行テーブルとアソシエーションを張る
        $nyukaYoteiRowsTable->hasMany('SyukkaShiziRows', [
            'foreignKey' => 'nyuka_yotei_row_id',
            'dependent' => false,
            'sort' => ['SyukkaShiziRows.delivery_id' => 'ASC'],
        ]);

        $params = [
            'center_id' => $centerId,
            'nyuka_yotei_date' => FrozenDate::parse($syukkaDate),
        ];

        if ($staffId) {
            $params['staff_id'] = $staffId;
        }

//        $nyukaYoteiSearchParams = $this->NyukaYoteiRows->filterParams($params);

        $query = $nyukaYoteiRowsTable->find('search', ['search' => $params]);

        $query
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
                'stock' => $nyukaYoteiRowsTable->aliasField('quantity'),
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

        $resultsArray = [];

        foreach ($query->all() as $entity) {
            $resultsArray[] = $this->_setNewSyukkaShiziEntityIfNotExists($entity, $syukkaDate);
        }

        return $resultsArray;
    }

    private function _getTanaRowsSubQuery($centerId, $syukkaDate)
    {
        $tanaRowsTable = $this->fetchTable('TanaRows');
        // 動的に出荷指示行テーブルとアソシエーションを張る
        $tanaRowsTable->hasMany('SyukkaShiziRows', [
            'foreignKey' => 'tana_row_id',
            'conditions' => [
                'SyukkaShiziRows.hacchu_no IS NULL',
                'SyukkaShiziRows.syukka_date' => Date::parse($syukkaDate)
            ],
            'dependent' => false,
            'sort' => ['SyukkaShiziRows.delivery_id' => 'ASC'],
        ]);

        // 前日棚卸クエリオブジェクト
        $tanaSearchParams = [
            'center_id' => $centerId,
            'date' => FrozenDate::parse($syukkaDate)->addDay(-1)
        ];

        $query = $tanaRowsTable->find('search', ['search' => $tanaSearchParams]);

        $query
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
                'stock' => $tanaRowsTable->aliasField('quantity'),
                'Products.name',
                'Origins.name',
                'Vendors.name',
                'staff_id' => $query->expr()->add('NULL'),
                'row_type' => 1,
            ])
            ->contain([
                'Products',
                'Vendors',
                'Origins',
                'SyukkaShiziRows' => ['Allocations']
            ]);

        $resultsArray = [];

        foreach ($query->all() as $entity) {
            $resultsArray[] = $this->_setNewSyukkaShiziEntityIfNotExists($entity, $syukkaDate);
        }

        return $resultsArray;
    }

    /**
     * @param $centerId
     * @param $syukkaDate
     * @return array
     */
    private function _getKeppinRowsSubQuery($centerId, $syukkaDate)
    {
        $params = [
            'center_id' => $centerId,
            'syukka_date' => $syukkaDate
        ];

        //        $locationCd = $this->_params['location_cd'];
        //        $locationCd = $this->LocationsService->getHonbuLocationCd($centerId);

        $query = $this->fetchTable('KeppinRows')->find('search', ['search' => $params]);

        return $query
            ->select([
                'id',
                'center_id',
                'vendor_cd',
                'product_cd',
                'origin_id',
                'irisuu',
                'shortage_quantity',
                'nyuka_date' => "''",
                'location_cd' => 0,
                'staff_id' => $query->expr()->add('NULL'),
                'row_type' => 3
            ])
            ->contain([
                'Products' => ['fields' => ['name']],
                'Origins' => ['fields' => ['name']],
                'Vendors' => ['fields' => ['name']],
                'KeppinAllocations',
            ])
            ->order([
                'center_id',
                'product_cd',
                'origin_id',
                'irisuu'
            ])
            ->toArray();
    }

    private function _setNewSyukkaShiziEntityIfNotExists(EntityInterface $entity, $syukkaDate)
    {
        if (!$entity->has('syukka_shizi_rows') || !count($entity->get('syukka_shizi_rows'))) {
            $data = [
                'center_id' => $entity->get('center_id'),
                'vendor_cd' => $entity->get('vendor_cd'),
                'product_cd' => $entity->get('product_cd'),
                'irisuu' => $entity->get('irisuu'),
                'origin_id' => $entity->get('origin_id'),
                'from_location_cd' => $entity->get('location_cd'),
                'nyuka_date' => $entity->get('nyuka_date'),
                'syukka_date' => $syukkaDate,
                'hacchu_no' => $entity->get('hacchu_no'),
                'delivery_id' => '',
                'stock' => $entity->get('stock'),
                'total' => 0,
                'print_flg' => 0,
                'collect_flg' => 0,
                'allocations' => []
            ];
            if ($entity->get('hacchu_no')) {
                $data['nyuka_yotei_row_id'] = $entity->get('id');
            } else {
                $data['tana_row_id'] = $entity->get('id');
            }
            ($entity->get('syukka_shizi_rows'))[] = $this->fetchTable('SyukkaShiziRows')->newEntity($data, ['associated' => ['Allocations']]);
        }
        return $entity;
    }

    /**
     * エクスポート
     * @param $centerId
     * @param $syukkaDate
     */
    public function exportData($centerId, $syukkaDate, $staffId = null)
    {
        $rowsArray = $this->_getExportData($centerId, $syukkaDate, $staffId);

        $this->Excel->export($rowsArray, '出荷指示振分データ.xlsx', function ($sheet) use ($rowsArray) {
            $sheet->freezePane('P2');
            $sheet->getColumnDimension('A')->setWidth(16);
            $sheet->getColumnDimension('B')->setWidth(7);
            $sheet->getColumnDimension('C')->setWidth(22);
            $sheet->getColumnDimension('F')->setWidth(4.5);
            $sheet->getColumnDimension('G')->setWidth(11.7);
            $sheet->getColumnDimension('I')->setWidth(10.5);
            $sheet->getColumnDimension('L')->setWidth(12);
            $sheet->getColumnDimension('M')->setWidth(4);
            $sheet->getColumnDimension('N')->setWidth(4);
            $sheet->getColumnDimension('O')->setWidth(4);
            $sheet->getColumnDimension('D')->setVisible(false);
            $sheet->getColumnDimension('H')->setVisible(false);
            $sheet->getColumnDimension('J')->setVisible(false);

            for ($i = 16; $i <= count($rowsArray[0]); $i++) {
                $sheet->getColumnDimensionByColumn($i)->setWidth(4.8);
            }

            // 欠品行の色設定
            $colorRed = new Color(Color::COLOR_RED);
            foreach ($rowsArray as $r => $row) {
                $style = $sheet->getStyleByColumnAndRow(1, $r + 1);
                $style->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_NUMBER);
                $style->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $isKeppinRow = $row[7] === ''; // ベンダーが空の場合は欠品行
                if ($isKeppinRow) {
                    for ($i = 0; $i < count($rowsArray[0]); $i++) {
                        $sheet->getCellByColumnAndRow($i, $r + 1)->getStyle()->getFont()->setColor($colorRed);
                    }
                }
            }
        });
    }

    private function _getExportData($centerId, $syukkaDate, $staffId = null)
    {
        $stockArray = $this->getStockSyukkaShiziRows($centerId, $syukkaDate, $staffId);

        $storeLocations = $this->LocationsService->getStoreLocations($centerId);

//        $this->soukoLocations = $this->LocationsService->getSoukoLocations($centerId);
        $this->soukoLocations = $this->LocationsService->Locations
            ->find()
            ->where([
                'center_id' => $centerId,
                'type' => LocationsTable::LOCATION_TYPE_SOUKO
            ])->toArray();

//        $soukoLocationMap = $this->LocationsService->Locations
//            ->find('list', [
//                'keyField' => 'cd',
//                'valueField' => 'name'
//            ])
//            ->where([
//                'center_id' => $centerId,
//                'type' => LocationsTable::LOCATION_TYPE_SOUKO
//            ])
//            ->toArray();
        $soukoLocationMap = array_combine(
            array_map(function ($souko) { return $souko->get('cd'); }, $this->soukoLocations),
            array_map(function ($souko) { return $souko->get('name'); }, $this->soukoLocations)
        );
        $this->soukoShortNameMap = array_combine(
            array_map(function ($souko) { return $souko->get('cd'); }, $this->soukoLocations),
            array_map(function ($souko) { return $souko->get('short_name'); }, $this->soukoLocations)
        );

        $exportDataArray = [];

        $exportDataArray[] = $this->_exportHeaderCols($storeLocations, $this->soukoLocations);

        foreach ($stockArray as $stockRow) {
            if (!empty($stockRow->syukka_shizi_rows)) {
                $stock = $stockRow->stock;
                foreach ($stockRow->syukka_shizi_rows as $syukkaShiziRow) {
                    $total = array_reduce($syukkaShiziRow->allocations, function ($carry, $allocation) {
                        return $carry + $allocation->quantity;
                    }, 0);
                    $csvRow = [
                        preg_replace('/^(\d{4})(\d{8})(\d{2})$/', '$1-$2-$3', $syukkaShiziRow->hacchu_no ?? ''),
                        $syukkaShiziRow->product_cd,
                        $stockRow->has('product') ? $stockRow->product->name : '',
                        $syukkaShiziRow->origin_id,
                        $stockRow->has('origin') ? $stockRow->origin->name : '',
                        $syukkaShiziRow->irisuu,
                        $syukkaShiziRow->nyuka_date->format('Y/m/d'),
                        $syukkaShiziRow->vendor_cd,
                        $stockRow->has('vendor') ? $stockRow->vendor->name : '',
                        $stockRow->location_cd,
                        $soukoLocationMap[$stockRow->location_cd],
                        $this->fromLocationText($stockRow, $syukkaShiziRow),
                        $syukkaShiziRow->delivery_id,
                        $stock,
                        $total
                    ];

//                    foreach (array_merge($storeLocations, $soukoLocations) as $location) {
                    foreach($storeLocations as $location) {
                        $csvRow[] = $this->_allocationQuantity($syukkaShiziRow->allocations, $location);
                    }

                    $exportDataArray[] = $csvRow;

                    $stock -= $total;
                }
            } elseif ((int)$stockRow->row_type === 3) {  // 欠品行
                $csvRow = [
                    '',
                    $stockRow->product_cd,
                    $stockRow->has('product') ? $stockRow->product->name : '',
                    $stockRow->origin_id,
                    $stockRow->has('origin') ? $stockRow->origin->name : '',
                    $stockRow->irisuu,
                    $stockRow->nyuka_date,
                    '',
                    '',
                    '',
                    '',
                    '',
                    $stockRow->delivery_id,
                    '',
                    $stockRow->shortage_quantity,
                ];

//                foreach (array_merge($storeLocations, $soukoLocations) as $location) {
                foreach($storeLocations as $location) {
                    $csvRow[] = $this->_allocationQuantity($stockRow->keppin_allocations, $location);
                }

                $exportDataArray[] = $csvRow;
            }
        }
        return $exportDataArray;
    }

    private function _exportHeaderCols($tenpoLocations, $soukoLocations)
    {
        $headerCols = [
            '発注NO',
            '商品CD',
            '商品名',
            '産地CD',
            '産地名',
            '入数',
            '入荷(予定)日',
            'ベンダーCD',
            'ベンダー名',
            '倉庫CD',
            '倉庫',
            '出庫元',
            '便',
            '在庫',
            '合計',
        ];

        foreach ($tenpoLocations as $location) {
            $headerCols[] = $location->yokomochi_location_cd ? $location->short_name : $location->no;
        }

//        foreach ($soukoLocations as $location) {
//            $headerCols[] = $location->name;
//        }

        return $headerCols;
    }

    private function _allocationQuantity(array $allocations, $location)
    {
        foreach ($allocations as $allocation) {
            if ($allocation->location_cd === $location->cd) {
                return !empty($allocation->quantity) ? $allocation->quantity : '';
            }
        }
        return '';
    }

    /**
     * @return array
     */
    public function loadExcelData($centerId, $uploadedFile)
    {
//        $DeliveriesTable = TableRegistry::getTableLocator()->get('Deliveries');
        $DeliveriesTable = $this->fetchTable('Deliveries');

        $deliveriesMap = [];
        $DeliveriesTable->find()
            ->select(['id', 'name'])
            ->each(function ($delivery) use (&$deliveriesMap) {
                $deliveriesMap[$delivery->id] = $delivery;
            });

        $rawDataArray = $this->Excel->load($uploadedFile);

        $responseData = [];

        $allocationCols = $this->_getAllocationsFromImportDataHeader($centerId, $rawDataArray[0]);

        $offset = $this->LocationNoColumnOffset;

        foreach (array_slice($rawDataArray, 1) as $i => $rawData) {
            $allocations = [];
            foreach (array_slice($rawData, $offset) as $j => $quantity) {
                $allocations[] = [
                    'store_no' => $allocationCols[$j]['no'],
                    'location_cd' => $allocationCols[$j]['location_cd'],
                    'quantity' => !empty($quantity) ? $quantity : ''
                ];
            }

            $responseData[] = [
                'hacchu_no' => is_null($rawData[0]) ? null : preg_replace('/-/', '', $rawData[0]),
                'product_cd' => $rawData[1],
                'origin_id' => $rawData[3],
                'irisuu' => $rawData[5],
                'nyuka_date' => $rawData[6],
                'vendor_cd' => $rawData[7] ? sprintf("%04d", $rawData[7]) : $rawData[7],
                'location_cd' => $rawData[9],
                'delivery_id' => $rawData[12],
                'allocations' => $allocations,
            ];
        }

        return $responseData;
    }

    private function _getAllocationsFromImportDataHeader($centerId, $headerArray)
    {
        $allocations = [];

        $offset = $this->LocationNoColumnOffset;   // 店舗番号が始まる列
        
        $storeNoArray = array_slice($headerArray, $offset);

        foreach ($storeNoArray as $no) {
            if (!$no) continue;
            // ロケーションCDを取得
            if (is_numeric($no)) {
                // $noが数字なら店舗NO
                $locationCd = $this->LocationsService->getStoreLocationCd($centerId, $no);
            } else {
                // $noが数字でないなら倉庫名
                $locationCd = $this->LocationsService->getStoreLocationCdByShortName($centerId, $no);
            }
            $allocations[] = [
                'no' => $no,
                'location_cd' => $locationCd
            ];
        }

        return $allocations;
    }

    /**
     * 出庫元テキスト表記
     * param EntityInterface $ssRow 出荷指示レコード
     * @return string
     */
    private function fromLocationText(EntityInterface $stockRow, EntityInterface $ssRow): string
    {
        $isSyukka =  $ssRow->get('total') > 0 && $ssRow->get('delivery_id') !== 0;
        $isHonbu = substr($ssRow->get('from_location_cd'), -3) === '001';
        $isNyukaYotei = !!$ssRow->get('hacchu_no');
        $fromLocationCd = $ssRow->get('from_location_cd');
        $soukoShortName = $this->soukoShortNameMap[$fromLocationCd];
        $isNyukazumi = $this->checkNyukazumi($stockRow, $ssRow);

        if ($isHonbu) {
            return $soukoShortName
                . (($isNyukaYotei && !$isNyukazumi) ? '入荷予定' : '在庫');
        } else {
            if ($isSyukka && $isNyukazumi) {
                $honbuLocationCd = substr($ssRow->get('from_location_cd'), 0, 4) . '001';
                $honbuShortName = $this->soukoShortNameMap[$honbuLocationCd];
                return $honbuShortName . '在庫';
            } elseif ($isSyukka && !$isNyukazumi) {
                return $soukoShortName . '持帰';
            } else {
                return $soukoShortName . '在庫';
            }
        }
    }

    /**
     * 入荷済みであるかのチェック
     * @param $stockRow
     * @param $ssRow
     * @return bool
     */
    private function checkNyukazumi(EntityInterface $stockRow, EntityInterface $ssRow)
    {
        if ($stockRow->get('row_type') === 1) {
            return true;
        }
        if ($ssRow->has('mochikaeri_yotei_row') && $ssRow->get('mochikaeri_yotei_row')->get('nyuka_rows')) {
            $nyukaRows = $ssRow->get('mochikaeri_yotei_row')->get('nyuka_rows');
            return !!$nyukaRows[0]->get('checked_flg');
        }
        if ($stockRow->get('nyuka_rows')) {
            $nyukaRows = $stockRow->get('nyuka_rows');
            return !!$nyukaRows[0]->get('checked_flg');
        }
        return false;
    }
}
