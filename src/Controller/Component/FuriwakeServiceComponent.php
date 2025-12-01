<?php

namespace App\Controller\Component;

use App\Controller\Component\Lib\Import\Factory\FuriwakeDataLoaderFactory;
use App\Controller\Component\Lib\Import\Loader\ExcelLoader;
use App\Controller\Component\Lib\Import\Loader\ImportFileReader;
use App\Controller\Component\Lib\Import\Parser\FuriwakeExcelDataParser;
use App\Controller\Component\Lib\Import\Parser\KeppinFuriwakeDataParser;
use App\Exception\AppSaveErrorException;
use App\Model\Entity\FuriwakeRow;
use App\Model\Entity\KeppinRow;
use App\Model\Table\FuriwakeRowsTable;
use App\Model\Table\KeppinRowsTable;
use App\Model\Table\NyukaYoteiRowsTable;
use App\Model\Table\SyukkaShiziRowsTable;
use App\Model\Table\TanaRowsTable;
use Cake\Controller\Component;
use Cake\Datasource\EntityInterface;
use Cake\Error\FatalErrorException;
use Cake\I18n\FrozenTime;
use Cake\ORM\TableRegistry;

/**
 * Class FuriwakeServiceComponent
 * @package App\Controller\Component
 * @property LocationsServiceComponent $LocationsService
 * @property CsvComponent $Csv
 * @property ExcelComponent $Excel
 * @property ProductServiceComponent $ProductService
 * @property VendorsServiceComponent $VendorsService
 * @property FuriwakeRowsTable FuriwakeRows
 * @property TanaRowsTable TanaRows
 * @property SyukkaShiziRowsTable SyukkaShiziRows
 * @property NyukaYoteiRowsTable NyukaYoteiRows
 * @property KeppinRowsTable KeppinRows
 */
class FuriwakeServiceComponent extends Component
{
    public $components = [
        'Csv',
        'Excel',
        'LocationsService',
        'ProductService',
        'VendorsService',
    ];

    const FURIWAKE_CSV = 0;
    const KEPPIN_CSV = 1;

//    // 振分から出荷指示生成時に前日在庫が不足している場合に
//    // 在庫立てる際の本部在庫用のベンダーCD
//    private $honbuZaikoVendorCd;

    /**
     * @param array $config
     */
    public function initialize(array $config): void
    {
        $this->FuriwakeRows = TableRegistry::getTableLocator()->get('FuriwakeRows');
        $this->TanaRows = TableRegistry::getTableLocator()->get('TanaRows');
        $this->SyukkaShiziRows = TableRegistry::getTableLocator()->get('SyukkaShiziRows');
        $this->NyukaYoteiRows = TableRegistry::getTableLocator()->get('NyukaYoteiRows');
        $this->KeppinRows = TableRegistry::getTableLocator()->get('KeppinRows');
    }

    /**
     * 振分データCSVファイルから振分データ配列を生成する
     * @param string $csvPath CSVファイルパス
     * @return array 振分データ配列
     */
    public function createFuriwakeRowDataArrayFromCSV($centerId, $csvPath, $keppinFlg = false): array
    {
        $factory = new FuriwakeDataLoaderFactory($this->LocationsService);

        $type = $keppinFlg ? 'kaitsuke' : 'furiwake';

        $loader = $factory->create($type);

        return $loader->load($csvPath);
    }

    /**
     * @param $centerId
     * @param $excelPath
     * @param $keppinFlg
     * @return array
     */
    public function createFuriwakeRowDataArrayFromExcel($centerId, $excelPath, $keppinFlg): array
    {
        $loader = new ExcelLoader(1);
        $parser = new FuriwakeExcelDataParser($centerId, $keppinFlg, $this->LocationsService);
        $furiwakeFileLoader = new ImportFileReader($loader, $parser);

        return $furiwakeFileLoader->toArray($excelPath);
    }

    /**
     * @param $centerId
     * @param $syukkaDate
     * @param $excelPath
     * @param $keppinFlg
     * @return array
     */
    public function createFuriwakeRowDataArrayFromKeppinFuriwakeExcel($centerId, $syukkaDate, $excelPath, $keppinFlg): array
    {
        $loader = new ExcelLoader();
        $parser = new KeppinFuriwakeDataParser($centerId, $syukkaDate, $this->LocationsService, $keppinFlg);

        $importFileReader = new ImportFileReader($loader, $parser);

        return $importFileReader->toArray($excelPath);
    }

//    public function saveFuriwakeRowsFromCSV($centerId, $csvPath)
//    {
//        $dataArray = $this->createFuriwakeRowDataArrayFromCSV($centerId, $csvPath);
//
//        $entities = $this->FuriwakeRows->newEntities($dataArray, ['associated' => ['FuriwakeAllocations']]);
//
//        return $this->FuriwakeRows->saveMany($entities);
//    }

//    public function saveFuriwakeRowsFromExcel($centerId, $xlsxPath)
//    {
////        $dataArray = $this->createFuriwakeRowDataArrayFromExcel($centerId, $xlsxPath);
//        $dataArray = $this->createFuriwakeRowDataArrayFromKeppinFuriwakeExcel($centerId, $xlsxPath);
//
//        $entities = $this->FuriwakeRows->newEntities($dataArray, ['associated' => ['FuriwakeAllocations']]);
//
//        return $this->FuriwakeRows->saveMany($entities);
//    }

    /***********************************************************
     *
     * 振分データ、欠品データ生成処理関連
     *
     ***********************************************************/

    /**
     * @param $furiwakeRow
     * @return array
     */
    private function getTanaRowsByFuriwakeRow($furiwakeRow)
    {
        $conditions = [
            $this->TanaRows->aliasField('center_id') => $furiwakeRow->center_id,
            $this->TanaRows->aliasField('date') => $furiwakeRow->syukka_date->addDay(-1)->format('Y-m-d'),// 出荷日の前日在庫
            $this->TanaRows->aliasField('location_cd') . ' IN' => $this->_targetSoukoLocationCd($furiwakeRow),
            $this->TanaRows->aliasField('product_cd') => $furiwakeRow->product_cd,
            $this->TanaRows->aliasField('irisuu') => $furiwakeRow->irisuu,
        ];

        if (!empty($furiwakeRow->origin_id)) {
            $conditions[$this->TanaRows->aliasField('origin_id')] = $furiwakeRow->origin_id;
        }

        // 振り分けデータをもとに棚卸在庫商品リストを入荷日順に取得
        return $this->TanaRows
            ->find()
            ->contain(false)
            ->where($conditions)
            ->find('remaining', ['delivery_id' => $furiwakeRow->delivery_id])// その出荷便時点の残数を付加するファインダー
            ->order([
                $this->TanaRows->aliasField('nyuka_date') => 'ASC',
//                $this->TanaRows->aliasField('location_cd') => 'ASC',
                $this->TanaRows->aliasField('origin_id') => 'ASC',
                $this->TanaRows->aliasField('id') => 'ASC',
            ])
            ->toArray();
    }

    /**
     * 振分レコードから市場の入荷予定データを取得する(本部の持帰入荷予定は除く)
     * @param $furiwakeRow
     * @return array
     */
    private function getNyukaYoteiRowsByFuriwakeRow($furiwakeRow): array
    {
        $conditions = [
            $this->NyukaYoteiRows->aliasField('center_id') => $furiwakeRow->center_id,
            $this->NyukaYoteiRows->aliasField('nyuka_yotei_date') => $furiwakeRow->syukka_date->format('Y-m-d'),// 当日入荷予定
            $this->NyukaYoteiRows->aliasField('location_cd') . ' IN' => $this->_targetSoukoLocationCd($furiwakeRow),
            $this->NyukaYoteiRows->aliasField('product_cd') => $furiwakeRow->product_cd,
            $this->NyukaYoteiRows->aliasField('irisuu') => $furiwakeRow->irisuu,
//            $this->NyukaYoteiRows->aliasField('hacchu_no'),
            $this->NyukaYoteiRows->aliasField('syukka_shizi_row_id') . ' IS NULL',   // 本部の持帰り入荷予定除く
        ];

//        if (!empty($fromLocationCds)) {
//            $conditions[$this->NyukaYoteiRows->aliasField('location_cd') . ' IN'] = $fromLocationCds;
//        }

        if (!empty($furiwakeRow->origin_id)) {
            $conditions[$this->NyukaYoteiRows->aliasField('origin_id')] = $furiwakeRow->origin_id;
        }

        // 当日入荷予定の商品リスト生成
        return $this->NyukaYoteiRows
            ->find()
            ->contain(false)
            ->where($conditions)
            ->find('remaining' /*,['delivery_id' => $furiwakeRow->delivery_id] */)
            ->order([
//                $this->NyukaYoteiRows->aliasField('location_cd') => 'ASC',
                $this->NyukaYoteiRows->aliasField('id') => 'ASC',
            ])
            ->all()
            ->toArray();
    }

    /**
     * 引き当て先の倉庫コードを取得
     * @param EntityInterface FuriwakeRow $furiwakeRow
     * @return array 引き当て対象倉庫のロケーションCD
     */
    private function _targetSoukoLocationCd($furiwakeRow): array
    {
        if ($furiwakeRow->isKaitsuke()) {
            /* 2021-09-08 コメントアウト
            // 買付指示の場合は、本部、市場、加工場
            return [
                $this->LocationsService->getHonbuLocationCd($furiwakeRow->center_id),
                $this->LocationsService->getIchibaLocationCd($furiwakeRow->center_id),
                $this->LocationsService->getKakoujoLocationCd($furiwakeRow->center_id)
            ];
            */
            // 全ての有効な倉庫を対象とする
            return $this->LocationsService->getAllSoukoLocationCds($furiwakeRow->center_id);
        } else {
            // 振分指示の場合は、振分指示にある倉庫
            return [ $furiwakeRow->from_location_cd ];
        }
    }

//    /**
//     * 振分レコードから市場の入荷予定データを取得する(本部の持帰入荷予定は除く)
//     * @param $furiwakeRow
//     * @return mixed
//     */
//    private function getMochikaeriNyukaYoteiRowsByFuriwakeRow($furiwakeRow, $fromLocationCds = [])
//    {
//        $conditions = [
//            $this->NyukaYoteiRows->aliasField('center_id') => $furiwakeRow->center_id,
//            $this->NyukaYoteiRows->aliasField('nyuka_yotei_date') => $furiwakeRow->syukka_date->format('Y-m-d'),// 当日入荷予定
//            $this->NyukaYoteiRows->aliasField('product_cd') => $furiwakeRow->product_cd,
//            $this->NyukaYoteiRows->aliasField('irisuu') => $furiwakeRow->irisuu,
//            $this->NyukaYoteiRows->aliasField('hacchu_no') => null,
//        ];
//
//        if (!empty($fromLocationCds)) {
//            $conditions[$this->NyukaYoteiRows->aliasField('location_cd') . ' IN'] = $fromLocationCds;
//        }
//
//        if (!empty($furiwakeRow->origin_id)) {
//            $conditions[$this->NyukaYoteiRows->aliasField('origin_id')] = $furiwakeRow->origin_id;
//        }
//
//        // 当日入荷予定の商品リスト生成
//        $query = $this->NyukaYoteiRows->find();
//
//        return $query
//            ->select([
//                'id'            => $this->NyukaYoteiRows->aliasField('id'),
//                'center_id'     => $this->NyukaYoteiRows->aliasField('center_id'),
//                'hacchu_no'     => $this->NyukaYoteiRows->aliasField('hacchu_no'),
//                'hacchu_date'   => $this->NyukaYoteiRows->aliasField('hacchu_date'),
//                'seq_no'        => $this->NyukaYoteiRows->aliasField('seq_no'),
//                'nyuka_yotei_date' => $this->NyukaYoteiRows->aliasField('nyuka_yotei_date'),
//                'location_cd'   => $this->NyukaYoteiRows->aliasField('location_cd'),
//                'product_cd'    => $this->NyukaYoteiRows->aliasField('product_cd'),
//                'irisuu'        => $this->NyukaYoteiRows->aliasField('irisuu'),
//                'origin_id'     => $this->NyukaYoteiRows->aliasField('origin_id'),
//                'vendor_cd'     => $this->NyukaYoteiRows->aliasField('vendor_cd'),
//                'quantity'      => $query->newExpr()->add('NyukaYoteiRows.total - SUM(SyukkaShiziAllocations.quantity)')
//            ])
//            ->contain(false)
//            ->where($conditions)
//            ->innerJoin(
//                ['SyukkaShiziRow2' => 't_syukka_shizi_rows'],
//                [
//                    'SyukkaShiziRows2.id=NyukaYoteiRow.syukka_shizi_row_id'
//                ]
//            )
//            ->innerJoin(
//                ['SyukkaShiziAllocations' => 't_syukka_shizi_allocations'],
//                [
//                    'SyukkaShiziAllocations.syukka_shizi_row_id=SyukkaShiziRow2.id',
//                ]
//            )
//            ->innerJoin(
//                ['Locations' => 'm_locations'],
//                [
//                    'SyukkaShiziAllocations.location_cd=Locations.cd',
//                    'Locations.type=2'
//                ]
//            )
//            ->group([
//                'id'            => $this->aliasField('id'),
//                'center_id'     => $this->aliasField('center_id'),
//                'hacchu_no'     => $this->aliasField('hacchu_no'),
//                'hacchu_date'   => $this->aliasField('hacchu_date'),
//                'seq_no'        => $this->aliasField('seq_no'),
//                'nyuka_yotei_date' => $this->aliasField('nyuka_yotei_date'),
//                'location_cd'   => $this->aliasField('location_cd'),
//                'product_cd'    => $this->aliasField('product_cd'),
//                'irisuu'        => $this->aliasField('irisuu'),
//                'origin_id'     => $this->aliasField('origin_id'),
//                'vendor_cd'     => $this->aliasField('vendor_cd'),
//            ])
//            ->find('remaining' /*,['delivery_id' => $furiwakeRow->delivery_id] */)
//            ->order([
//                $this->NyukaYoteiRows->aliasField('location_cd') => 'ASC',
//                $this->NyukaYoteiRows->aliasField('id') => 'ASC',
//            ])
//            ->toArray();
//    }

    /**
     * 振分(買い付け)レコードから在庫（入荷予定）引き当てし出荷指示データを返す
     * @param $furiwakeRow
     * @return array|bool
     */
    public function createSyukkaShiziRowsByFuriwakeRow(FuriwakeRow $furiwakeRow)
    {
//        // 買付データか
//        $isKaitsuke = $furiwakeRow->keppin_flg;

// 2019-01-10 コメントアウト 在庫の引き当て方法を変更のため
//        if ($furiwakeRow->isFuriwake()) {
//            // 振分指示の倉庫から棚卸在庫リストを取得
//            $stockRows = $this->getTanaRowsByFuriwakeRow($furiwakeRow);
//
//        } elseif ($furiwakeRow->isKaitsuke()) {
//
//            $stockRows = $this->getNyukaYoteiRowsByFuriwakeRow($furiwakeRow);   // 当日入荷予定
//
//        } else {
//            throw new FatalErrorException('無効な振分レコードです');
//        }

        // 振分数量がゼロの場合は何もしない
        if ($furiwakeRow->order_quantity == 0) {
            return false;
        }

        // 振分指示も買付指示も前日在庫と当日入荷予定から割り当てるので
        // 在庫リストを取得する
        $stockRows = $this->getRemainStockRows($furiwakeRow);

        // 買付指示の場合、振分件数 > 在庫・入荷予定の合計ならば振分せずに欠品扱いにする
        if ($furiwakeRow->isKaitsuke()
            && $this->checkFuriwakeGreatherThanStock($furiwakeRow, $stockRows)) {
            $this->addKeppinRow($furiwakeRow->toArray());
            return false;
        } else {
            // 振り分け行データと在庫リストをもとに出荷指示行エンティティを生成
            //        $createKeppinRowFlag = $isKaitsuke; // 買い付けデータの場合、欠品があれば欠品レコードを生成
            return $this->newSyukkaShiziRowEntitiesByFuriwakeData($furiwakeRow->toArray(), $stockRows, 0/*, $createKeppinRowFlag*/);
        }
    }

    /**
     * 振分対象商品の前日在庫と当日入荷予定をマージした配列を返す
     * 出荷指示分で差し引いた残数を計算で持つ
     *
     * @param FuriwakeRow $furiwakeRow
     * @return array
     */
    private function getRemainStockRows(FuriwakeRow $furiwakeRow)
    {
        // 振分商品に応じた入荷予定レコード取得
        $nyukaYoteiRows = $this->getNyukaYoteiRowsByFuriwakeRow($furiwakeRow);

        if ((int)$furiwakeRow->syukka_cd === 1) {
            // 振分指示の出荷コード＝1の場合は入荷予定のみを在庫リストとして返す
            return $nyukaYoteiRows;
        } else {
            //　振分商品に応じた前日在庫レコード取得
            $tanaRows = $this->getTanaRowsByFuriwakeRow($furiwakeRow);

            // 前日在庫、入荷予定の順でマージしたものを在庫リストとして返す
            return array_merge($tanaRows, $nyukaYoteiRows);
        }
    }

    /**
     * 振分数が予定在庫数より多いかチェックする
     * @param FuriwakeRow $furiwakeRow
     * @param array $stockRow
     * @return bool
     */
    public function checkFuriwakeGreatherThanStock($furiwakeRow, $stockRow)
    {
        // 振分数合計
        $furiwakeTotal = 0;
        foreach($furiwakeRow->furiwake_allocations as $alloc) {
            // 振分先が店舗分の合計
            if (substr($alloc->location_cd, 0, 1) == 2) {
                $furiwakeTotal += $alloc->quantity;
            }
        }

        // 予定在庫数合計
        $stockTotal = 0;
        foreach($stockRow as $stock) {
            $stockTotal += $stock->remaining;
        }

        // 振分数が予定在庫数より多い
//        $this->log(sprintf('振分数合計=%d, 予定在庫数合計=%d', $furiwakeTotal, $stockTotal), 'debug');
        return $furiwakeTotal > $stockTotal;
    }

    /**
     * 振り分けデータと、在庫リストデータから出荷指示行エンティティ配列を生成して返す
     * @param array $data 振分データ
     * @param array $stockRows 在庫リスト（棚卸or入荷予定エンティティ)配列
     * @param int $index 参照する在庫リストのインデックス番号
     * @return array|bool
     */
    private function newSyukkaShiziRowEntitiesByFuriwakeData($data, $stockRows, $index = 0/*, $createKeppinRowFlag = false*/)
    {
        // インデックスが在庫リストの末尾を超えている場合
        if ($index >= count($stockRows)) {
            // 前日棚卸、入荷予定からの引き宛てで欠品になった分を欠品レコードとして保存
            $this->addKeppinRow($data);
            return false;
        }

        $targetRow = $stockRows[$index];                    // 対象在庫商品（棚卸)データ

        $tmpArray = [];                                     // 割当可能分のallocationsデータを入れる一時配列
        $remainAllocations = [];                            // 未割当分のデータを入れる配列
        $stock = $remainNum = (int)$targetRow->remaining;   // 対象在庫の残り在庫数

        // 店舗への割り当てデータでループ
        foreach ($data['furiwake_allocations'] as $allocation) {
            if ($remainNum === 0) {
                // 対象在庫がゼロの場合は未割当配列に
                $remainAllocations[] = $allocation;

            } elseif ($allocation['quantity'] <= $remainNum) {
                // 割当分の在庫数がある場合は、一時配列に追加
                $tmpArray[] = [
                    'location_cd' => $allocation['location_cd'],
                    'quantity' => $allocation['quantity']
                ];

                $remainNum -= $allocation['quantity'];  // 残数を減らす

            } else {
                // 割当数が在庫数未満の場合

                // 残りの在庫数で割り当てデータを生成し、一時配列に
                $tmpArray[] = [
                    'location_cd' => $allocation['location_cd'],
                    'quantity' => $remainNum,
                ];

                // 足らなかった分の数で、未割り当ての配列にデータを作成
                $remainAllocations[] = [
                    'store_no' => $allocation['store_no'],
                    'location_cd' => $allocation['location_cd'],
                    'quantity' => $allocation['quantity'] - $remainNum,
                ];

                $remainNum = 0; // 残数ゼロ
            }
        }

        // 配送便は指示にあった便
        $deliveryId = $data['delivery_id'];

        if ($this->isNyukaYoteiRow($targetRow)) {
            $hacchuNo = $targetRow->hacchu_no;
            $hacchuDate = $targetRow->hacchu_date;
            $hacchuSeqNo = $targetRow->seq_no;
            $nyukaDate = $targetRow->nyuka_yotei_date;
            $foreignKey = 'nyuka_yotei_row_id';
        } else {
            $hacchuNo = null;
            $hacchuDate = null;
            $hacchuSeqNo = null;
            $nyukaDate = $targetRow->nyuka_date;
            $foreignKey = 'tana_row_id';
        }

        // 割当可能な分の出荷指示エンティティを生成
        $syukkaShiziRowData = [
            'center_id' => $targetRow->center_id,
            'hacchu_no' => $hacchuNo,
            'hacchu_date' => $hacchuDate,
            'hacchu_seq_no' => $hacchuSeqNo,
            'syukka_date' => $data['syukka_date'],
//            'staff_id' => $data['staff_id'],
            'product_cd' => $targetRow->product_cd,
            'irisuu' => $targetRow->irisuu,
            'origin_id' => $targetRow->origin_id ? $targetRow->origin_id : 0,
            'vendor_cd' => $targetRow->vendor_cd,
            'nyuka_date' => $nyukaDate,
            'delivery_id' => $deliveryId,
            'from_location_cd' => $targetRow->location_cd,
            'total' => $this->_totalQuantity($tmpArray),
            'stock' => $stock,
            'print_flg' => false,
            'collect_flg' => false,
            'furiwake_row_id' => $data['id'],
            'allocations' => $tmpArray,
            $foreignKey => $targetRow->id,
        ];

        $newEntity = $this->SyukkaShiziRows->newEntity($syukkaShiziRowData, ['associated' => ['Allocations']]);

        $retArray[] = $newEntity;

        // 未割当の店舗が残っていれば、振り分けデータを残り分にし
        // 在庫リストのインデックスを一つ増やして再帰処理
        if ($remainAllocations) {

            $remainData = $data;
            $remainData['furiwake_allocations'] = $remainAllocations;

            $_retArray = $this->newSyukkaShiziRowEntitiesByFuriwakeData($remainData, $stockRows, $index + 1/*, $createKeppinRowFlag*/);

            if ($_retArray !== false) {
                // 戻ってきた配列を末尾に連結
                $retArray = array_merge($retArray, $_retArray);
            }
        }

        return $retArray;
    }

    /**
     * 振分出荷指示データであるか？
     * @param $furiwakeData
     * @return bool trueなら振分、falseなら買付
     */
    protected function isZaikoFuriwake($furiwakeData): bool
    {
        return !$furiwakeData['keppin_flg'];
    }

    /**
     * 本部からの出庫支持であるか？
     * @param $furiwakeData
     * @return bool
     */
    protected function isFromHonbu($furiwakeData): bool
    {
        return $this->LocationsService->isHonbu($furiwakeData['from_location_cd']);
    }

    /**
     * 割当数の合計を返す
     * @param $array
     * @return mixed
     */
    private function _totalQuantity($array)
    {
        return array_reduce($array, function ($carry, $item) {
            return $carry + $item['quantity'];
        }, 0);
    }

    /**
     * 在庫残データが入荷予定データであれば真を返す
     * @param $row
     * @return bool
     */
    private function isNyukaYoteiRow($row)
    {
        // 発注番号が入ってれば入荷予定レコード
        return !!$row->hacchu_no;
    }


    /**
     * @param array $data
     */
    private function addKeppinRow(array $data)
    {
        // 欠品分の便指定は2便以上になるように修正
        $deliveryId = max(2, $data['delivery_id']);

        $keppinRowEntity = $this->KeppinRows
            ->find()
            ->contain(['KeppinAllocations'])
            ->where([
                'center_id' => $data['center_id'],
                'delivery_id' => $deliveryId,
                'product_cd' => $data['product_cd'],
                'syukka_date' => $data['syukka_date'],
                'irisuu' => $data['irisuu'],
                'origin_id' => $data['origin_id'],
            ])
            ->first();

        if ($keppinRowEntity) {
            $this->appendKeppinRow($keppinRowEntity, $data);
        } else {
            $this->createKeppinRow($data);
        }
    }

    /**
     * 既存の欠品レコードに欠品データを足しこむ
     *
     * @param EntityInterface $keppinRowEntity
     * @param array $data
     * @return mixed
     */
    private function appendKeppinRow(EntityInterface $keppinRowEntity, array $data)
    {
        $keppinRowEntity->order_quantity += $data['order_quantity'];
        $keppinRowEntity->shortage_quantity += array_reduce(
            $data['furiwake_allocations'],
            function ($carry, $item) {
                return $carry + $item['quantity'];
            }, 0);

        foreach ($data['furiwake_allocations'] as $aData) {
            $location_cd = $aData['location_cd'];

//            $keppinAllocation = $keppinRowEntity->keppin_allocations->firstMatch([
//                'location_cd' => $location_cd
//            ]);
            $keppinAllocation = null;
            foreach($keppinRowEntity->keppin_allocations as $i => $alloc) {
                if ($alloc->location_cd == $location_cd) {
//                    $this->log('match location_cd='.$location_cd, 'debug');
                    $keppinAllocation = $keppinRowEntity->keppin_allocations[$i];
                }
            }


            if ($keppinAllocation) {
                $keppinAllocation = $this->KeppinRows->KeppinAllocations->patchEntity($keppinAllocation, ['quantity' => $keppinAllocation->quantity + $aData['quantity']]);
//                $keppinAllocation->quantity += $aData['quantity'];
            } else {
                $keppinAllocation = $this->KeppinRows->KeppinAllocations->newEntity([
                    'keppin_row_id' => $keppinRowEntity->id,
                    'store_no' => $aData['store_no'],
                    'location_cd' => $aData['location_cd'],
                    'quantity' => $aData['quantity'],
                ]);
//                array_push($keppinRowEntity->keppin_allocations, $newKeppinAllocation);
            }
            $this->KeppinRows->KeppinAllocations->save($keppinAllocation);
        }

        return $this->KeppinRows->save($keppinRowEntity/*, ['associated' => ['KeppinAllocations']]*/);
    }

    /**
     * 欠品レコードを生成する
     * @param array $data 残り振分けデータ
     * @return mixed
     */
    private function createKeppinRow(array $data)
    {
//        $deliveryId = $data['delivery_id'];
//        if ($deliveryId < 2) {
//            $deliveryId = 2;
//        }
        $deliveryId = max(2, $data['delivery_id']);

        $keppinData = [
            'center_id' => $data['center_id'],
            'delivery_id' => $deliveryId,
            'product_cd' => $data['product_cd'],
            'staff_cd' => $data['staff_cd'],
            'kakou_kbn' => $data['kakou_kbn'],
//            'shipping_cd' => $data['shipping_cd'],
            'syukka_date' => $data['syukka_date'],
            'irisuu' => $data['irisuu'],
            'irisuu_unit' => $data['irisuu_unit'],
            'order_quantity' => $data['order_quantity'],
            'origin_id' => $data['origin_id'],
            'origin_name' => $data['origin_name'],
//            'from_location_cd' => $data['from_location_cd'],
            'furiwake_row_id' => $data['id'],
            'keppin_allocations' => [],
        ];

        foreach ($data['furiwake_allocations'] as $aData) {
            $keppinData['keppin_allocations'][] = [
                'store_no' => $aData['store_no'],
                'location_cd' => $aData['location_cd'],
                'quantity' => $aData['quantity'],
            ];

        }

        // 欠品数
        $keppinData['shortage_quantity'] = array_reduce(
            $keppinData['keppin_allocations'],
            function ($carry, $item) {
                return $carry + $item['quantity'];
            }, 0);

        $newEntity = $this->KeppinRows->newEntity($keppinData, ['associated' => ['KeppinAllocations']]);

        return $this->KeppinRows->save($newEntity);
    }

    /**
     * 買い付け（欠品）データから発注、出荷指示レコードを生成
     * @param $rows
     * @return mixed
     * @throws \Exception
     */
    public function commitKeppinKaitsuke($rows)
    {
        $KeppinRowsTable = TableRegistry::getTableLocator()->get('KeppinRows');
        $SyukkaShiziRowsTable = TableRegistry::getTableLocator()->get('SyukkaShiziRows');
        $NyukaYoteiRowsTable = TableRegistry::getTableLocator()->get('NyukaYoteiRows');
        $HacchuRowsTable = TableRegistry::getTableLocator()->get('HacchuRows');
//        $VendorsTable = TableRegistry::getTableLocator()->get('Vendors');

        // afterSaveイベントに持ち帰り用の入荷予定生成メソッドをアタッチ
        // 出荷指示テーブルのafterSaveイベントで、NyukaYoteiRowsable->saveBySyukkaShiziRowをコール
        $eventManager = $SyukkaShiziRowsTable
            ->eventManager();
        $eventManager->on('Model.afterSave', [$NyukaYoteiRowsTable, 'callbackSaveMochikaeriYoteiRow']);
        $eventManager->on('Model.afterSave', [$HacchuRowsTable, 'callbackSaveBySyukkaShiziRow']);

        return $SyukkaShiziRowsTable->getConnection()->transactional(function () use ($rows, $SyukkaShiziRowsTable, $NyukaYoteiRowsTable, $KeppinRowsTable) {
//            $results = [];
            foreach ($rows as $data) {
                // 欠品データをもとに出荷指示レコードを生成する
                $allocations = array_map(function ($alloc) {
                    return [
                        'location_cd' => $alloc['location_cd'],
                        'quantity' => $alloc['quantity']
                    ];
                }, $data['keppin_allocations']);

                $sEntity = $SyukkaShiziRowsTable->newEntity([
                    'center_id' => $data['center_id'],
                    'product_cd' => $data['product_cd'],
                    'irisuu' => $data['irisuu'],
                    'origin_id' => $data['origin_id'],
                    'vendor_cd' => $data['vendor_cd'],
                    'from_location_cd' => $this->getLocationCd($data['center_id'], $data['vendor_cd']),
                    'nyuka_date' => $data['syukka_date'],
                    'syukka_date' => $data['syukka_date'],
                    'delivery_id' => $data['delivery_id'],
                    'stock' => 0,
                    'total' => array_reduce($allocations, function ($carry, $item) {
                        return $carry + (int)$item['quantity'];
                    }, 0),
                    'furiwake_row_id' => $data['furiwake_row_id'],
                    'keppin_row_id' => $data['id'],
                    'allocations' => $allocations
                ], ['associated' => 'Allocations']);

                if (!$SyukkaShiziRowsTable->save($sEntity, ['atomic' => false])) {
                    throw new AppSaveErrorException('出荷指示レコードの保存に失敗しました', $sEntity->errors());
                }
                // 欠品レコードの処理済みフラグを立てる
                $kEntity = $KeppinRowsTable->get($data['id']);
                $kEntity->processed = FrozenTime::now();
                if (!$KeppinRowsTable->save($kEntity)) {
                    throw new AppSaveErrorException('欠品レコードの保存に失敗しました', $kEntity->errors());
                }
            }

            return true;
        });
    }

    /**
     * 市場持帰ベンダーなら、市場のロケーションCDを返し
     * それ以外なら本部のロケーションCDを返す
     *
     * @param int $centerId
     * @param string $vendorCd
     * @return string
     */
    public function getLocationCd(int $centerId, string $vendorCd): string
    {
        $entity = TableRegistry::getTableLocator()
            ->get('Vendors')
            ->find()
            ->select(['cd', 'general_flg1'])
            ->where(['cd' => $vendorCd])
            ->first();

        try {
            // general_flg1 が trueなら市場経由
            if ($entity && $entity->get('general_flg1')) {
                $locationCd = $this->LocationsService->getIchibaLocationCd($centerId);
            } else {
                $locationCd = $this->LocationsService->getHonbuLocationCd($centerId);
            }
        } catch (FatalErrorException $e) {
            $locationCd = $this->LocationsService->getHonbuLocationCd($centerId);
        }
        return $locationCd;
    }

//    /**
//     * 振分不足分をもとに前日棚卸の調整(新規生成か数量更新)
//     * @param $furiwakeRowData 残り振分指示データ
//     * @return mixed 生成もしくは更新した棚卸レコード
//     */
//    private function createTanaRow($furiwakeRowData)
//    {
//        $centerId = $furiwakeRowData['center_id'];
//        $honbuLocationCd = $this->LocationsService->getHonbuLocationCd($centerId);
//        $syukkaDate = new Date($furiwakeRowData['syukka_date']);
//        $tanaDate = $syukkaDate->addDay(-1)->format('Y-m-d');
//        // 不足分数量
//        $total = array_reduce($furiwakeRowData['furiwake_allocations'], function($carry, $allocation) {
//            return $carry + $allocation['quantity'];
//        }, 0);
//        $vendorCd = $this->VendorsService->defaultVendorCd($honbuLocationCd);
//
//        $cond = [
//            'center_id' => $centerId,
//            'date' => $tanaDate,
//            'location_cd' => $honbuLocationCd,
//            'vendor_cd' => $vendorCd,
//            'product_cd' => $furiwakeRowData['product_cd'],
//            'irisuu' => $furiwakeRowData['irisuu'],
//            'origin_id' => $furiwakeRowData['origin_id'] ? $furiwakeRowData['origin_id'] : 0,
//        ];
//
//        // 既存の棚卸レコードがないか探す
//        $tanaRow = $this->TanaRows
//            ->find('search', $this->TanaRows->filterParams($cond))
//            ->first();
//
//        if ($tanaRow) {
//            $newQuantity = $tanaRow->quantity + $total;
//            $tanaRow = $this->TanaRows->patchEntity($tanaRow, ['quantity' => $newQuantity]);
//        } else {
//            $data = [
//                'origin_id' => $furiwakeRowData['origin_id'],
//                'nyuka_date' => $tanaDate,
//                'stock' => 0,
//                'quantity' => $total,
//                'generated_flg' => 1
//            ];
//            $data = array_merge($cond, $data);
//            $tanaRow = $this->TanaRows->newEntity($data);
//        }
//
//        if (! $this->TanaRows->save($tanaRow)) {
//            throw new AppSaveErrorException('振分データ出荷指示生成で、棚卸レコード保存エラー', $tanaRow->errors());
//        }
//
//        // 後の処理で必要なプロパティを無理やりセット
//        $tanaRow->remaining = $total;   // 引き当て後残り在庫数
//
//        return $tanaRow;
//    }


//    public function loadExcelData($centerId, $syukkaDate, $excelPath)
//    {
//        $rawDataArray = $this->Excel->load($excelPath);
//
//        $responseData = [];
//
//        $allocations = $this->_getAllocationsFromImportDataHeader($centerId, $rawDataArray[0]);
//
//        foreach (array_slice($rawDataArray, 1) as $i => $rawData) {
//            $keppinAllocations = [];
//            foreach(array_slice($rawData, 9) as $j => $quantity) {
//                $keppinAllocations[] = [
//                    'store_no' => $allocations[$j]['no'],
//                    'location_cd' => $allocations[$j]['location_cd'],
//                    'quantity' => !empty($quantity) ?  $quantity : ''
//                ];
//            }
//
//            $responseData[] = [
//                'center_id' => $centerId,
//                'syukka_date' => $syukkaDate,
//                'product_cd' => $rawData[0],
//                'origin_id' => $rawData[2],
//                'irisuu' => $rawData[4],
//                'vendor_cd' => $rawData[5],
//                'delivery_id' => $rawData[7],
//                'delivery' => !empty($deliveriesMap[$rawData[7]]) ? $deliveriesMap[$rawData[7]] : [],
//                'keppin_allocations' => $keppinAllocations,
//                'staff_cd' => '0',
//                'order_quantity' => $rawData[8],
//                'shortage_quantity' => $rawData[8],
//            ];
//        }
//
//        // 商品マスタから商品情報セット
//        // DBから1件づつ商品情報を取得するのは重くなるのでまとめて取得してセット
//        $responseData = $this->ProductService->setProductToArray($responseData);
//
//        $this->set('rows', $responseData);
//        $this->set('_serialize', ['rows']);
//    }
}
