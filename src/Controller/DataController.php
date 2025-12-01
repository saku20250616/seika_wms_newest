<?php

/**
 * Created by PhpStorm.
 * User: soda
 * Date: 2017/12/07
 * Time: 23:10
 */

namespace App\Controller;

use App\Controller\Component\ImportServiceComponent;
use App\Controller\Component\Lib\Jisseki\SyukkaJissekiData;
use App\Controller\Component\Lib\Jisseki\TanaJissekiData;
use App\Controller\Component\Lib\UploadPath\UploadPath;
use App\Controller\Component\LocationsServiceComponent;
use App\Model\Table\CentersTable;
use App\Model\Table\StaffsTable;
use App\Model\Table\VendorsTable;
use Cake\Error\FatalErrorException;
use Cake\I18n\FrozenTime;

//use Cake\I18n\Time;
use Cake\Log\Log;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\TableRegistry;
use Exception;
use League\Csv\CharsetConverter;
use League\Csv\Writer;
use SplTempFileObject;
use Symfony\Component\Filesystem\Exception\FileNotFoundException;

/**
 * @property ImportServiceComponent $ImportService
 * @property LocationsServiceComponent $LocationsService
 * @property CentersTable $Centers
 * @property VendorsTable $Vendors
 * @property StaffsTable $Staffs
 * @property \App\Controller\Component\JissekiDataOutputComponent $JissekiDataOutput
 */
class DataController extends AppController
{
    use LocatorAwareTrait;

    const DATA_TYPE_HACCHU = 1;
    const DATA_TYPE_NYUKA = 2;
    const DATA_TYPE_SYUKKA = 3;
    const DATA_TYPE_ZAIKO = 4;
    const DATA_TYPE_CENTER_IDOU = 5;
    const DATA_TYPE_SHIHARAI = 6;

    /**
     * @return void
     * @throws \Exception
     */
    public function initialize(): void
    {
        parent::initialize();

//        $this->Staffs = TableRegistry::getTableLocator()->get('Staffs');

        $this->loadComponent('CheckArea', [
            'action' => ['sendForm', 'form']
        ]);
        $this->loadComponent('Masters', [
            'action' => ['form']
        ]);
        $this->loadComponent('LocationsService');
    }

    /**
     * @return void
     */
    public function form(): void
    {
        $staffs = $this->fetchTable('Staffs')
            ->find()
            ->select(['id', 'name', 'Profiles.center_id'])
            ->contain(['Profiles']);

        $dataTypes = [
            ['id' => self::DATA_TYPE_HACCHU, 'title' => '発　注'],
            ['id' => self::DATA_TYPE_NYUKA, 'title' => '入　荷'],
            ['id' => self::DATA_TYPE_SYUKKA, 'title' => '出　荷'],
            ['id' => self::DATA_TYPE_ZAIKO, 'title' => '在　庫'],
            ['id' => self::DATA_TYPE_CENTER_IDOU, 'title' => 'センター間移動'],
            ['id' => self::DATA_TYPE_SHIHARAI, 'title' => '支　払']
        ];

        $this->set(compact('staffs', 'dataTypes'));
    }

    /**
     * ダウンロードボタン押下時処理
     * @return void
     * @throws \Exception
     */
    public function download(): void
    {
        $dataType = $this->getRequest()->getData('data_type');
        $params = $this->getRequest()->getData();

        if ($dataType == self::DATA_TYPE_HACCHU) {
            // 発注CSV
            $this->downloadHacchuCsv($params);
        } elseif ($dataType == self::DATA_TYPE_NYUKA) {
            // 入荷CSV
            $this->downloadNyukaCsv($params);
        } elseif ($dataType == self::DATA_TYPE_SYUKKA) {
            // 出荷CSV
            $this->downloadSyukkaCsv($params);
        } elseif ($dataType == self::DATA_TYPE_ZAIKO) {
            // 在庫CSV
            $this->downloadZaikoCsv($params);
        } elseif ($dataType == self::DATA_TYPE_CENTER_IDOU) {
            // センター間移動
            $this->downloadIdouCsv($params);
        } elseif ($dataType == self::DATA_TYPE_SHIHARAI) {
            // 支払CSV項目
            $this->downloadShiharaiCsv($params);
        }
    }

    /**
     * 発注データCSVダウンロード
     *
     * @param array $params
     * @return void
     * @throws \League\Csv\CannotInsertRecord
     * @throws \League\Csv\Exception
     */
    private function downloadHacchuCsv(array $params): void
    {
        $_params = [
            'center_id' => $params['center_id'] ?? '',
            'hacchu_date_from' => $params['date_from'] ?? '',
            'hacchu_date_to' => $params['date_to'] ?? '',
            'vendor_cd' => $params['vendor_cd'] ?? '',
            'staff_id' => $params['staff_id'] ?? '',
            'commit_flg' => 1,
        ];

        $writer = $this->createCsvWriter();
        $writer->insertOne([
            'センターCD',
            'センター名',
            '発注日',
            'ベンダーCD',
            'ベンダー名',
            '商品CD',
            '商品名',
            '産地',
            '入数',
            '原料分区分',
//            '便',
            '発注数量',
            '担当者CD'
        ]);

        $rows = $this->fetchTable('HacchuRows')
            ->find('search', ['search' => $_params])
            ->contain(['Vendors', 'Origins', 'Centers', 'Products'])
            ->order([
                'HacchuRows.hacchu_date' => 'asc',
                'HacchuRows.seq_no' => 'asc',
                'HacchuRows.row_no' => 'asc'
            ]);

        foreach ($rows as $entity) {
            $writer->insertOne([
                $entity->center_id,
                $entity->center->name,
                $entity->hacchu_date->i18nFormat('yyyy/MM/dd'),
                $entity->vendor_cd,
                $entity->vendor->name,
                $entity->product_cd,
                // $entity->product->name,
                $entity->product ? $entity->product->name : '',
                $entity->origin ? $entity->origin->name : '',
                $entity->irisuu,
                $entity->genryo_flg ? 1 : 0,
                //                $entity->binshitei_flg,
                (int)$entity->quantity,
                $entity->staff_id
            ]);
        }

        $writer->download('hacchu_' . date('YmdHis') . '.csv');

        die;
    }

    /**
     * 入荷データCSVダウンロード
     *
     * @param array $params
     * @return void
     * @throws \League\Csv\CannotInsertRecord
     * @throws \League\Csv\Exception
     * @throws \Exception
     */
    public function downloadNyukaCsv(array $params): void
    {
        $this->loadComponent('LocationsService');

        // $type 内訳あり=1、内訳無し=2
        $type = (int)$params['type'];

        $NyukaRowsTable = $this->fetchTable('NyukaRows');
        $SyukkaShiziRowsTable = $this->fetchTable('SyukkaShiziRows');
//        $UchiwakeRowsTable = $NyukaRowsTable->NyukaYoteiRows->NyukaYoteiUchiwakeRows;
        $UchiwakeRowsTable = $this->fetchTable('NyukaYoteiUchiwakeRows');

        $honbuLocationCd = $this->LocationsService->getHonbuLocationCd($params['center_id']);

        $_params = [
            'center_id' => $params['center_id'],
            'nyuka_date_from' => $params['date_from'],
            'nyuka_date_to' => $params['date_to'],
            'vendor_cd' => $params['vendor_cd'],
            'location_cd' => $honbuLocationCd,
            'checked_flg' => 1,
        ];

//        $_params = $NyukaRowsTable->filterParams($_params);


        $writer = $this->createCsvWriter();
        $writer->insertOne(
            [
                'センターCD',
                'センター名',
                '入荷予定日',
                '入荷日',
                'ベンダーCD',
                'ベンダー名',
                '商品CD',
                '商品名',
                '産地',
                '入数',
                '原料分区分',
//            '便',
                '等級',
                'サイズ',
                '入荷予定数量',
                '入荷実績数量',
                '短冊発行枚数',
                '備考コメント'
            ]);

        $nyukaRows = $NyukaRowsTable
            ->find('search', ['search' => $_params])
            ->where(["NyukaRows.hacchu_no NOT LIKE" => '9999%'])
            ->contain([
                'Centers',
                'Vendors',
                'Products',
                'Origins',
                'NyukaYoteiRows'
            ])
            ->order(['NyukaRows.nyuka_date' => 'asc']);

        foreach ($nyukaRows as $row) {
            if (!$row->nyuka_yotei_row) {
                $this->log('入荷予定CSV出力 :入荷検品レコードに関連した入荷予定レコードが見つかりません');
                $this->log($row, 'error');
                continue;
            }

            $uchiwakeRows = [];
            if ($type === 1 && !empty($row->nyuka_yotei_row->syukka_shizi_row_id)) {   // 持帰の入荷予定である場合
                $syukkaShiziRow = $SyukkaShiziRowsTable
                    ->get($row->nyuka_yotei_row->syukka_shizi_row_id);

                if ($syukkaShiziRow) {
                    $uchiwakeRows = $UchiwakeRowsTable->find()
                        ->where(['nyuka_yotei_row_id' => $syukkaShiziRow->nyuka_yotei_row_id])
                        ->order(['NyukaYoteiUchiwakeRows.id' => 'asc'])
                        ->all();
                }
            }

            if (count($uchiwakeRows)) {
                foreach ($uchiwakeRows as $uRow) {
                    $writer->insertOne(
                        [
                            $row->center_id,
                            $row->center->name,
                            $row->nyuka_yotei_row->nyuka_yotei_date->i18nFormat('yyyy/MM/dd'),
                            $row->nyuka_date->i18nFormat('yyyy/MM/dd'),
                            $row->vendor_cd,
                            $row->vendor->name,
                            $row->product_cd,
                            $row->product ? $row->product->name : '',
                            $row->origin ? $row->origin->name : '',
                            $row->irisuu,
                            $row->genryo_flg ? 1 : 0,
                            $uRow->grade,
                            $uRow->size,
                            (int)$row->nyuka_yotei_row->quantity,
                            (int)$row->quantity,
                            $row->tanzaku_num,
                            $row->note,
                        ]);
                }
            } else {
                $writer->insertOne([
                    $row->center_id,
                    $row->center->name,
                    $row->nyuka_yotei_row->nyuka_yotei_date->i18nFormat('yyyy/MM/dd'),
                    $row->nyuka_date->i18nFormat('yyyy/MM/dd'),
                    $row->vendor_cd,
                    $row->vendor->name,
                    $row->product_cd,
                    $row->product ? $row->product->name : '',
                    $row->origin ? $row->origin->name : '',
                    $row->irisuu,
                    $row->genryo_flg ? 1 : 0,
                    '',
                    '',
                    (int)$row->nyuka_yotei_row->quantity,
                    (int)$row->quantity,
                    $row->tanzaku_num,
                    $row->note,
                ]);
            }
        }

        // 市場(出荷)検品分
        $NyukaYoteiRowsTable = $this->fetchTable('NyukaYoteiRows');
        $IchibaKenpinRowsTable = $this->fetchTable('IchibaKenpinRows');
        try {
            $ichibaLocationCd = $this->LocationsService->getIchibaLocationCd($params['center_id']);
        } catch (FatalErrorException $e) {
            $ichibaLocationCd = 0;
        }
        $_params = [
            'center_id' => $params['center_id'],
            'nyuka_date_from' => $params['date_from'],
            'nyuka_date_to' => $params['date_to'],
            'vendor_cd' => $params['vendor_cd'],
            'location_cd' => $ichibaLocationCd,
            'nyuka_yotei_flg' => 1,
            'checked_flg' => 1,
        ];

//        $_params = $IchibaKenpinRowsTable->filterParams($_params);
        $ichibaKenpinRowsQuery = $IchibaKenpinRowsTable
            ->find('search', ['search' => $_params])
            ->select([
                'center_id' => 'IchibaKenpinRows.center_id',
                'syukka_date' => 'IchibaKenpinRows.syukka_date',
                'location_cd' => 'IchibaKenpinRows.location_cd',
                'vendor_cd' => 'IchibaKenpinRows.vendor_cd',
                'product_cd' => 'IchibaKenpinRows.product_cd',
                'origin_id' => 'IchibaKenpinRows.origin_id',
                'irisuu' => 'IchibaKenpinRows.irisuu',
                'nyuka_date' => 'IchibaKenpinRows.nyuka_date',
                'nyuka_yotei_flg' => 'IchibaKenpinRows.nyuka_yotei_flg',
                'quantity' => 'IchibaKenpinRows.quantity',
                'checked_flg' => 'IchibaKenpinRows.checked_flg'
            ]);

        $kenpinRows = $NyukaYoteiRowsTable
            ->find()
            ->select([
                'NyukaYoteiRows.id',
                'NyukaYoteiRows.center_id',
                'NyukaYoteiRows.nyuka_yotei_date',
                'NyukaYoteiRows.vendor_cd',
                'NyukaYoteiRows.product_cd',
                'ichiba_kenpin_row__origin_id' => 'IchibaKenpinRows.origin_id',
                'ichiba_kenpin_row__irisuu' => 'IchibaKenpinRows.irisuu',
                'ichiba_kenpin_row__nyuka_date' => 'IchibaKenpinRows.nyuka_date',
                'NyukaYoteiRows.quantity',
                'ichiba_kenpin_row__quantity' => 'IchibaKenpinRows.quantity',
                'NyukaYoteiRows.genryo_flg',
                'nyuka_row__tanzaku_num' => 'NyukaRows.tanzaku_num',
                'nyuka_row__note' => 'NyukaRows.note',
                'Centers.name',
                'Products.name',
                'Origins.name',
                'Vendors.name'
            ])
            ->contain([
                'Centers',
                'Products',
                'Origins',
                'Vendors',
            ])
            ->innerJoin(
                ['IchibaKenpinRows' => $ichibaKenpinRowsQuery],
                [
                    'IchibaKenpinRows.syukka_date=NyukaYoteiRows.nyuka_yotei_date',
                    'IchibaKenpinRows.center_id=NyukaYoteiRows.center_id',
                    'IchibaKenpinRows.location_cd=NyukaYoteiRows.location_cd',
                    'IchibaKenpinRows.vendor_cd=NyukaYoteiRows.vendor_cd',
                    'IchibaKenpinRows.product_cd=NyukaYoteiRows.product_cd',
                    'IchibaKenpinRows.origin_id=NyukaYoteiRows.origin_id',
                    'IchibaKenpinRows.irisuu=NyukaYoteiRows.irisuu',
                    'IchibaKenpinRows.nyuka_date=NyukaYoteiRows.nyuka_yotei_date',
                    "NyukaYoteiRows.hacchu_no NOT LIKE '9999%'"
                ]
            )
            ->innerJoin(
                ['SyukkaShiziRows' => 't_syukka_shizi_rows'],
                [
                    'NyukaYoteiRows.id=SyukkaShiziRows.nyuka_yotei_row_id'
                ]
            )
            ->leftJoin(
                ['NyukaRows' => 't_nyuka_rows'],
                [
                    'SyukkaShiziRows.mochikaeri_yotei_row_id=NyukaRows.nyuka_yotei_row_id',
                    'NyukaRows.checked_flg' => 1
                ]
            )
            ->order([
                'NyukaYoteiRows.nyuka_yotei_date' => 'asc',
            ]);

        foreach ($kenpinRows as $row) {
            $uchiwakeRows = [];
            if ($type === 1) {   // 持帰の入荷予定である場合
                $uchiwakeRows = $UchiwakeRowsTable->find()
                    ->where(['nyuka_yotei_row_id' => $row->id])
                    ->order(['NyukaYoteiUchiwakeRows.id' => 'asc'])
                    ->all();
            }

            if (count($uchiwakeRows)) {
                foreach ($uchiwakeRows as $uRow) {
                    $writer->insertOne(
                        [
                            $row->center_id,
                            $row->center->name,
                            $row->nyuka_yotei_date->i18nFormat('yyyy/MM/dd'),
                            preg_replace('/\//', '-', $row->ichiba_kenpin_row['nyuka_date']),
                            $row->vendor_cd,
                            $row->vendor->name,
                            $row->product_cd,
                            $row->product ? $row->product->name : '',
                            $row->origin ? $row->origin->name : '',
                            $row->ichiba_kenpin_row['irisuu'],
                            $row->genryo_flg ? 1 : 0,
                            $uRow->grade,
                            $uRow->size,
                            (int)$row->quantity,
                            $row->ichiba_kenpin_row['quantity'],
                            $row->nyuka_row['tanzaku_num'],
                            $row->note,
                        ]);
                }
            } else {
                $writer->insertOne([
                    $row->center_id,
                    $row->center->name,
                    $row->nyuka_yotei_date->i18nFormat('yyyy/MM/dd'),
                    preg_replace('/\//', '-', $row->ichiba_kenpin_row['nyuka_date']),
                    $row->vendor_cd,
                    $row->vendor->name,
                    $row->product_cd,
                    $row->product ? $row->product->name : '',
                    $row->origin ? $row->origin->name : '',
                    $row->ichiba_kenpin_row['irisuu'],
                    $row->genryo_flg ? 1 : 0,
                    '',
                    '',
                    (int)$row->quantity,
                    $row->ichiba_kenpin_row['quantity'],
                    $row->nyuka_row['tanzaku_num'],
                    $row->note,
                ]);
            }
        }

//        mb_convert_variables("SJIS-win", "UTF-8", $csv_header);
//        mb_convert_variables("SJIS-win", "UTF-8", $csv_body);
//
//        $csv = Writer::createFromFileObject(new \SplTempFileObject());
//        $csv->insertOne($csv_header);
//        $csv->insertAll($csv_body);
//
//        $csv->output();
        $writer->download();
        die;
    }

    /**
     * 出荷データCSVダウンロード
     *
     * @param array $params
     * @return void
     * @throws \League\Csv\CannotInsertRecord
     * @throws \League\Csv\Exception
     * @throws \Exception
     */
    public function downloadSyukkaCsv(array $params): void
    {
        $this->loadComponent('LocationsService');

        $SyukkaShiziRowsTable = $this->fetchTable('SyukkaShiziRows');

        $_params = [
            'center_id' => $params['center_id'],
            'syukka_date_from' => $params['date_from'],
            'syukka_date_to' => $params['date_to'],
            'vendor_cd' => $params['vendor_cd']
        ];

        $stores = $this->LocationsService->getStoreLocations($params['center_id']);

        $csv_header = [
            'センターCD',
            'センター名',
            '出荷日',
            'ベンダーCD',
            'ベンダー名',
            '商品CD',
            '商品名',
            '産地',
            '入数',
            '便'
        ];

        foreach ($stores as $store) {
            $csv_header[] = $store->no;
        }

        $writer = $this->createCsvWriter();
        $writer->insertOne($csv_header);

        $syukkaShiziRows = $SyukkaShiziRowsTable
            ->find('search', ['search' => $_params])
            ->contain(['Centers', 'Vendors', 'Products', 'Origins', 'Deliveries', 'Allocations'])
            ->order([
                'SyukkaShiziRows.syukka_date' => 'ASC',
                'SyukkaShiziRows.delivery_id' => 'ASC',
            ]);

        foreach ($syukkaShiziRows as $ssRow) {
            $csv_row = [
                $ssRow->center_id,
                $ssRow->center->name,
                $ssRow->syukka_date->i18nFormat('yyyy/MM/dd'),
                $ssRow->vendor_cd,
                $ssRow->vendor->name,
                $ssRow->product_cd,
                // $ssRow->product->name,
                $ssRow->product ? $ssRow->product->name : '',
                $ssRow->origin ? $ssRow->origin->name : '',
                $ssRow->irisuu,
                $ssRow->delivery ? $ssRow->delivery->name : ''
            ];

            foreach ($stores as $store) {
                $quantity = '';
                foreach ($ssRow->allocations as $allocation) {
                    if ($allocation->location_cd === $store->cd) {
                        $quantity = (int)$allocation->quantity;
                        break;
                    }
                }
                $csv_row[] = $quantity;
            }

            $writer->insertOne($csv_row);
        }

        $writer->download('hacchu_' . date('YmdHis') . '.csv');
        die;
    }

    /**
     * @param array $params
     * @return void
     * @throws \League\Csv\CannotInsertRecord
     * @throws \League\Csv\Exception
     */
    public function downloadZaikoCsv(array $params): void
    {
        $writer = $this->createCsvWriter();

        $writer->insertOne([
            'センターCD',
            'センター名',
            '棚卸日',
            '倉庫',
            'ベンダーCD',
            'ベンダー名',
            '商品CD',
            '商品名',
            '産地',
            '入数',
            '在庫数',
            '棚卸数',
            '備考',
        ]);

        //$this->loadComponent('LocationsService');

        //$honbuLocationCd = $this->LocationsService->getHonbuLoactionCd($params['center_id']);

        $_params = [
            'center_id' => $params['center_id'],
            'date_from' => $params['date_from'],
            'date_to' => $params['date_to'],
//            'location_cd' => $honbuLocationCd, //本部のみ
        ];

        $tanaRows = $this->fetchTable('TanaRows')
            ->find('search', ['search' => $_params])
            ->contain(['Products', 'Origins', 'Centers', 'Vendors', 'Locations'])
            ->order([
                'TanaRows.date' => 'asc',
                'TanaRows.location_cd' => 'asc',
                'TanaRows.id' => 'asc'
            ]);

        foreach ($tanaRows as $tanaRow) {
            $writer->insertOne([
                $tanaRow->center_id,
                $tanaRow->center_id = $tanaRow->center->name,
                $tanaRow->date->i18nFormat('yyyy/MM/dd'),
                $tanaRow->location->name,
                $tanaRow->vendor_cd,
                $tanaRow->vendor->name,
                $tanaRow->product_cd,
                $tanaRow->product ? $tanaRow->product->name : '',
                $tanaRow->origin ? $tanaRow->origin->name : '',
                $tanaRow->irisuu,
                $tanaRow->stock,
                (int)$tanaRow->quantity,
                $tanaRow->note
            ]);
        }

        $writer->download();
        die;
    }

    /**
     * @param $params
     * @return void
     * @throws \League\Csv\CannotInsertRecord
     * @throws \League\Csv\Exception
     */
    public function downloadIdouCsv($params): void
    {
        $writer = $this->createCsvWriter();
        $writer->insertOne([
            '移動指示日',
            '出荷日',
            '入荷日',
            '出荷先センターCD',
            '出荷先センター名',
            '商品CD',
            '商品名',
            '産地',
            '入数',
            '移動数量'
        ]);

        $_params = [
            'from_center_id' => $params['center_id'],
            'date_from' => $params['date_from'],
            'date_to' => $params['date_to'],
        ];

        $idouRows = $this->fetchTable('IdouRows')
            ->find('search', ['search' => $_params])
            ->contain(['Products', 'Origins', 'ToCenters'])
            ->order([
                'IdouRows.date' => 'asc',
                'IdouRows.id' => 'asc'
            ]);

        foreach ($idouRows as $idouRow) {
            $writer->insertOne([
                $idouRow->date->i18nFormat('yyyy/MM/dd'),
                $idouRow->syukka_date->i18nFormat('yyyy/MM/dd'),
                $idouRow->ukeire_date->i18nFormat('yyyy/MM/dd'),
                $idouRow->to_center_id,
                $idouRow->to_center->name,
                $idouRow->product_cd,
                // $idouRow->product->name,
                $idouRow->product ? $idouRow->product->name : '',
                $idouRow->origin ? $idouRow->origin->name : '',
                $idouRow->irisuu,
                (int)$idouRow->quantity
            ]);
        }

        $writer->download();
        die;
    }

    public function downloadShiharaiCsv($params): void
    {
        $writer = $this->createCsvWriter();
        $writer->insertOne([
            'センターCD',
            'センター名',
            '発注日',
            'ベンダーCD',
            'ベンダー名',
            '商品CD',
            '商品名',
            '産地',
            '入数',
            '入荷数量',
            '仕入単価',
            '備考コメント',
            '担当者CD'
        ]);

        $_params = [
            'center_id' => $params['center_id'],
            'hacchu_date_from' => $params['date_from'],
            'hacchu_date_to' => $params['date_to'],
        ];

        $shiharaiRows = $this->fetchTable('ShiharaiRows')
            ->find('search', ['search' => $_params])
            ->contain(['Products', 'Origins', 'Vendors', 'Centers'])
            ->order([
                'ShiharaiRows.hacchu_date' => 'asc',
                'ShiharaiRows.id' => 'asc'
            ]);

        foreach ($shiharaiRows as $shiharaiRow) {
            $writer->insertOne([
                $shiharaiRow->center_id,
                $shiharaiRow->center->name,
                $shiharaiRow->hacchu_date->i18nFormat('yyyy/MM/dd'),
                $shiharaiRow->vendor_cd,
                $shiharaiRow->product_cd,
                $shiharaiRow->product ? $shiharaiRow->product->name : '',
                $shiharaiRow->origin ? $shiharaiRow->origin->name : '',
                $shiharaiRow->irisuu,
                (int)$shiharaiRow->quantity,
                $shiharaiRow->unit_cost,
                $shiharaiRow->note,
                $shiharaiRow->staff_id,
            ]);
        }

        $writer->download();
        die;
    }

    /**
     * 出荷実績棚卸データ作成実行処理
     *
     * @return void
     * @throws \Exception`
     */
    public function output(): void
    {
        $this->getRequest()->allowMethod(['POST']);

        $this->loadComponent('JissekiDataOutput', [
            'jissekiDataClassName' => [
                SyukkaJissekiData::class,
                TanaJissekiData::class
            ]
        ]);

        try {
            $centerId = $this->request->getData('center_id');
            $syukkaDate = $this->request->getData('syukka_date');

            if (!$centerId || !$syukkaDate) {
                throw new \Exception('無効なアクセスです', 500);
            }

            $this->JissekiDataOutput->output($centerId, $syukkaDate);

            $this->set('result', true);
            $this->viewBuilder()->setOption('serialize', ['result']);
        } catch (\Exception $e) {
            $this->set('result', false);
            $this->set('message', $e->getMessage());
            $this->viewBuilder()->setOption('serialize', ['result', 'message']);
        }
    }

    /**
     * 早朝データインポート処理
     */
    public function importEarlyData()
    {
        $this->request->allowMethod(['POST']);

        $this->loadComponent('ImportService');

        $centerId = $this->request->getData('center_id');

        try {
            $this->ImportService->importEarlyData($centerId);
        } catch (Exception $e) {
            $this->set(['result' => false, 'message' => $e->getMessage()]);
            $this->set('_serialize', ['result', 'message']);
            return;
        }

        $this->set(['result' => true]);
        $this->set('_serialize', ['result']);
    }

    /**
     * 早朝データ　商品データ取り込み
     * @throws Exception
     */
    public function importProducts()
    {
        $this->getRequest()->allowMethod(['POST']);

        $centerId = $this->getRequest()->getData('center_id');

        $this->loadComponent('ImportService', [
            'center_id' => $centerId
        ]);

        $result = true;
        $message = '';
        $num_rows = 0;

        try {
            $num_rows = $this->ImportService->importProductsData();
            $this->ImportService->removeProductsCsv();
            $this->log('インポート:商品マスタ ' . $num_rows, 'debug');
        } catch (FileNotFoundException $e) {
            $message = $e->getMessage();
            $this->log($message, 'error');
        } catch (Exception $e) {
            $result = false;
            $message = $e->getMessage();
            $this->log($message, 'error');
        } finally {
            $this->set(compact('result', 'message', 'num_rows'));
            $this->viewBuilder()->setOption('serialize', ['result', 'message', 'num_rows']);
//            $this->set('_serialize', ['result', 'message', 'num_rows']);
        }
    }

    public function importTanaRows()
    {
        $this->request->allowMethod(['POST']);

        $centerId = $this->request->getData('center_id');
        $tanaDate = $this->request->getData('tana_date');

        $this->loadComponent('ImportService', [
            'center_id' => $centerId
        ]);

        $message = '';
        $num_rows = 0;

        try {

            $num_rows = $this->ImportService->importTanaRowsData($centerId, $tanaDate);

            $result = true;

            $this->ImportService->removeTanaTxt();

            Log::info(sprintf('インポート:棚卸 [センターID] %d [棚卸日] %s [件数] %d',
                $centerId,
                $tanaDate,
                $num_rows
            ));
        } catch (FileNotFoundException $e) {
            $result = true;
            $message = $e->getMessage();
            $this->log($message, 'error');
        } catch (Exception $e) {
            $result = false;
            $message = $e->getMessage();
            $this->log($message, 'error');
        } finally {
            $this->set(compact('result', 'message', 'num_rows'));
            $this->viewBuilder()->setOption('serialize', ['result', 'message', 'num_rows']);
//            $this->set('_serialize', ['result', 'message', 'num_rows']);
        }
    }

    /**
     * 早朝データ取込　振分or買付データのインポート
     * @return void
     * @throws \Exception
     */
    public function importFuriwakeRows(): void
    {
        $this->getRequest()->allowMethod(['POST']);

        $centerId = $this->getRequest()->getData('center_id');
        $keppinFlg = !!$this->getRequest()->getData('keppin_flg');

        $this->loadComponent('ImportService', [
            'center_id' => $centerId
        ]);

        $message = '';
        $num_rows = 0;

        try {

            $furiwakeRowIdArray = $this->ImportService->importFuriwakeRowsData($centerId, $keppinFlg);

            $num_rows = count($furiwakeRowIdArray);

            $result = $furiwakeRowIdArray;

            if ($keppinFlg) {
                $this->ImportService->removeKeppinCsv();
            } else {
                $this->ImportService->removeFuriwakeCsv();
            }

            Log::info(sprintf('インポート:%s [センターID] %d [件数] %d',
                $keppinFlg ? '欠品' : '振分',
                $centerId,
                $num_rows
            ));
        } catch (Exception $e) {
            $result = false;
            $message = $e->getMessage();
            $this->log($message, 'error');
        } finally {
            $this->set(compact('result', 'message', 'num_rows'));
            $this->viewBuilder()->setOption('serialize', ['result', 'message', 'num_rows']);
//            $this->set('_serialize', ['result', 'message', 'num_rows']);
        }
    }

    /**
     * インポートした振分レコードから出荷指示生成処理
     * @throws \Exception
     */
    public function generateSyukkaShizi(): void
    {
        $this->getRequest()->allowMethod(['POST']);

        $centerId = $this->getRequest()->getData('center_id');
        $furiwakeRowIds = $this->getRequest()->getData('furiwake_row_ids');
        $keppinFlg = $this->getRequest()->getData('keppin_flg');

        $this->loadComponent('ImportService', [
            'center_id' => $centerId
        ]);

        $message = '';

        try {
            if ($furiwakeRowIds) {
                $this->ImportService->saveSyukkaShiziRows($furiwakeRowIds, $keppinFlg);
            }
            $result = true;
        } catch (Exception $e) {
            $result = false;
            $message = $e->getMessage();
            $this->log($message, 'error');
        } finally {
            $this->set(compact('result', 'message'));
            $this->viewBuilder()->setOption('serialize', ['result', 'message']);
//            $this->set('_serialize', ['result', 'message']);
        }
    }


//    /**
//     * 欠品振分データ取込
//     */
    /* 2025/05/13 未使用のためコメントアウト
        public function importKeppinFuriwakeRows()
        {
            $this->request->allowMethod(['POST']);

            $centerId = $this->request->getData('center_id');

            $this->loadComponent('ImportService', [
                'center_id' => $centerId
            ]);

            $result = false;
            $message = '';
            $num_rows = 0;

            try {

                $furiwakeRowIdArray = $this->ImportService->importFuriwakeRowsData($centerId, true);

                $num_rows = count($furiwakeRowIdArray);

                $result = $furiwakeRowIdArray;

                $this->ImportService->removeFuriwakeCsv();
            } catch (Exception $e) {
                $result = false;
                $message = $e->getMessage();
            } finally {
                $this->set(compact('result', 'message', 'num_rows'));
                $this->set('_serialize', ['result', 'message', 'num_rows']);
            }
        }
    */

    /**
     * @return void
     */
    public function saveLog(): void
    {
        $this->getRequest()->allowMethod(['POST']);

//        $WorkLogsTable = TableRegistry::getTableLocator()->get('WorkLogs');
        $WorkLogsTable = $this->fetchTable('WorkLogs');

        $params = $this->getRequest()->getData();

        $newEntity = $WorkLogsTable->newEntity([
            'center_id' => $params['center_id'],
            'work_date' => new FrozenTime($params['work_date']),
            'process_type' => $params['process_type'],
//            'staff_id' => $this->Auth->user('id'),
            'staff_id' => $this->CurrentUser->getUser('id')
        ]);

        if (($result = $WorkLogsTable->save($newEntity)) === false) {
            $this->log(var_export($newEntity->getErrors(), true), 'error');
        }

        $this->set('result', !!$result);
        $this->viewBuilder()->setOption('serialize', ['result']);
//        $this->set('_serialize', ['result']);
    }

    /**
     * データ送信フォーム
     */
    public function sendForm()
    {
        $centers = $this->fetchTable('Centers')->getList();
        $this->set(compact('centers'));
    }

    /**
     * 実績ファイルダウンロード
     * @return \Cake\Http\Response
     * @throws Exception
     */
    public function downloadFile()
    {
        $this->request->allowMethod(['POST']);

        $fileType = $this->getRequest()->getData('file_type');
        $centerId = $this->getRequest()->getData('center_id');

        $uploadPath = new UploadPath($centerId);
        if ($fileType === 'SYUKKA') {
            $csvFilePath = $uploadPath->getSyukkaJissekiDataFilePath();
        } elseif ($fileType === 'TANAOROSHI') {
            $csvFilePath = $uploadPath->getTanaJissekiDataFilePath();
        } else {
            throw new FatalErrorException('無効なパラメータです');
        }

        $pathParts = pathinfo($csvFilePath);

        if (file_exists($csvFilePath)) {
            return $this->getResponse()
                ->withFile($csvFilePath, ['download' => true, 'name' => $pathParts['basename']]);
        } else {
            throw new FileNotFoundException('ファイルが見つかりません');
        }
    }

    public function jissekiFileStatus()
    {
//        Configure::load('seika_system');
//
//        $files = Configure::read('SeikaSystem.upload.path');
//
//        $status = [];
//        foreach (array_keys($files) as $key) {
//            $pathParts = pathinfo($files[$key]);
//            $status[$key] = [
//                'created' => file_exists($files[$key]),
//                'filename' => $pathParts['basename']
//            ];
//        }

        $centerId = $this->getRequest()->getQuery('center_id');
        $uploadPath = new UploadPath($centerId);

        $files = [
            'SYUKKA' => $uploadPath->getSyukkaJissekiDataFilePath(),
            'TANAOROSHI' => $uploadPath->getTanaJissekiDataFilePath()
        ];

        $status = [];
        foreach ($files as $key => $filePath) {
            $fileName = basename($filePath);
            $status[$key] = [
                'created' => file_exists($filePath),
                'filename' => $fileName
            ];
        }

        $this->set('status', $status);
        $this->set('_serialize', ['status']);
    }

    /**
     * 店舗振分データインポートAPI
     * @return void
     * @throws Exception
     */
    public function importStoreOrders(): void
    {
        $centerId = $this->getRequest()->getData('center_id');
        $syukkaDate = $this->getRequest()->getData('syukka_date');

        $this->loadComponent('ImportService', [
            'center_id' => $centerId,
            'syukka_date' => $syukkaDate
        ]);

        $num_rows = 0;
        $message = '';

        try {
            $resultIdsArray = $this->ImportService->importStoreOrders();

            // 店舗振分データCSVファイルを削除
            $this->ImportService->removeStoreOrdersCsv();

            $num_rows = count($resultIdsArray);
            $result = true;

            Log::info(sprintf('インポート:店舗振分 [センターID] %d, [件数] %d',
                $centerId,
                $num_rows
            ));

        } catch (Exception $e) {
            $result = false;
            $message = $e->getMessage();
        } finally {
            $this->set(compact('result', 'message', 'num_rows'));
            $this->viewBuilder()->setOption('serialize', ['result', 'message', 'num_rows']);
//            $this->set('_serialize', ['result', 'message', 'num_rows']);
        }
    }

    private function createCsvWriter(): Writer
    {
        $encoder = (new CharsetConverter())
            ->inputEncoding('UTF-8')
            ->outputEncoding('SJIS-win');
        $writer = Writer::createFromFileObject(new SplTempFileObject());
        $writer->addFormatter($encoder);
        return $writer;
    }
}
