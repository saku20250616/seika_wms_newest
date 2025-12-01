<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/09/07
 * Time: 11:25
 */

namespace App\Controller\Component;


use App\Exception\AppSaveErrorException;
use App\Model\Table\IchibaKenpinRowsTable;
use App\Model\Table\NyukaYoteiRowsTable;
use App\Model\Table\SyukkaShiziRowsTable;
use App\Model\Table\TanaRowsTable;
use Cake\Controller\Component;
use Cake\I18n\Date;
use Cake\I18n\FrozenDate;
use Cake\ORM\TableRegistry;

/**
 * @property NyukaYoteiRowsTable NyukaYoteiRows
 * @property TanaRowsTable TanaRows
 * @property IchibaKenpinRowsTable IchibaKenpinRows
 * @property SyukkaShiziRowsTable SyukkaShiziRows
 */
class IchibaKenpinServiceComponent extends Component
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->NyukaYoteiRows = TableRegistry::getTableLocator()->get('NyukaYoteiRows');
        $this->TanaRows = TableRegistry::getTableLocator()->get('TanaRows');
        $this->IchibaKenpinRows = TableRegistry::getTableLocator()->get('IchibaKenpinRows');
        $this->SyukkaShiziRows = TableRegistry::getTableLocator()->get('SyukkaShiziRows');
    }

    /**
     * 市場の当日の入荷予定商品と前日在庫商品のリストを返す
     *
     * @param array $params 検索パラメータ
     *                  [center_id] センターID
     *                  [location_cd]   市場倉庫コード
     *                  [syukka_date]   出荷(検品日)
     * @return array|\Cake\ORM\Query
     */
    public function getKenpinList(array $params)
    {
        $unionQuery = $this->getUnionNyukaYoteiRowsAndTanaRowsQuery($params);

        $syukkaShiziRowsSubQuery = $this->getSyukkaShiziRowsSubQuery($params);

        $query = $this->NyukaYoteiRows->find();

        $query
            ->select([
                'syukka_date',
                'center_id',
                'location_cd',
                'vendor_cd',
                'product_cd',
                'origin_id',
                'irisuu',
                'nyuka_date',
                'staff_id',
                'nyuka_yotei_flg',
                'total',
                'quantity' => 'IchibaKenpinRows.quantity',
                'shipping_total' => 'SyukkaShiziRows.total',
                'delivery_id' => 'SyukkaShiziRows.delivery_id',
                'checked_flg' => 'IchibaKenpinRows.checked_flg',
                'Products.name',
                'Origins.name',
                'Vendors.name',
            ])
            ->from([
                'NyukaYoteiRows' => $unionQuery
            ])
            ->contain([
                'Products',
                'Origins',
                'Vendors',
            ])
            ->leftJoin(
                ['IchibaKenpinRows' => 't_ichiba_kenpin_rows'],
                [
                    'IchibaKenpinRows.syukka_date=NyukaYoteiRows.syukka_date',
                    'IchibaKenpinRows.center_id=NyukaYoteiRows.center_id',
                    'IchibaKenpinRows.location_cd=NyukaYoteiRows.location_cd',
                    'IchibaKenpinRows.vendor_cd=NyukaYoteiRows.vendor_cd',
                    'IchibaKenpinRows.product_cd=NyukaYoteiRows.product_cd',
                    'IchibaKenpinRows.origin_id=NyukaYoteiRows.origin_id',
                    'IchibaKenpinRows.irisuu=NyukaYoteiRows.irisuu',
                    'IchibaKenpinRows.nyuka_date=NyukaYoteiRows.nyuka_date',
                    'IchibaKenpinRows.nyuka_yotei_flg=NyukaYoteiRows.nyuka_yotei_flg'
                ]
            )
            ->leftJoin(
                ['SyukkaShiziRows' => $syukkaShiziRowsSubQuery],
                [
                    'SyukkaShiziRows.syukka_date=NyukaYoteiRows.syukka_date',
                    'SyukkaShiziRows.center_id=NyukaYoteiRows.center_id',
                    'SyukkaShiziRows.from_location_cd=NyukaYoteiRows.location_cd',
                    'SyukkaShiziRows.vendor_cd=NyukaYoteiRows.vendor_cd',
                    'SyukkaShiziRows.product_cd=NyukaYoteiRows.product_cd',
                    'SyukkaShiziRows.origin_id=NyukaYoteiRows.origin_id',
                    'SyukkaShiziRows.irisuu=NyukaYoteiRows.irisuu',
                    'SyukkaShiziRows.nyuka_date=NyukaYoteiRows.nyuka_date',
                    'SyukkaShiziRows.nyuka_yotei_flg=NyukaYoteiRows.nyuka_yotei_flg'
                ]
            )
            ->order([
                'NyukaYoteiRows.product_cd',
                'NyukaYoteiRows.origin_id',
                'NyukaYoteiRows.irisuu',
                'NyukaYoteiRows.nyuka_yotei_flg'
            ]);

        return $query;
    }

    private function getUnionNyukaYoteiRowsAndTanaRowsQuery(array $params)
    {
        $centerId = $params['center_id'];
        $locationCd = $params['location_cd'];
        $syukkaDate = $params['syukka_date'];

        // 入荷予定のサブクエリ

        $_params = [
            'center_id' => $centerId,
            'location_cd' => $locationCd,
            'nyuka_yotei_date' => $syukkaDate,
            'irisuu >' => 0,
        ];

//        $_params = $this->NyukaYoteiRows->filterParams($_params);
        $nyukaYoteiRowsSubQuery = $this->getNyukaYoteiRowsSubQuery($_params);

        // 棚卸のサブクエリ

        // 前日在庫が対象になるので、出荷日の前日の日付を求める
        $stockDate = FrozenDate::parse($syukkaDate)->addDay(-1);

        $_params = [
            'center_id' => $centerId,
            'location_cd' => $locationCd,
            'date' => $stockDate->format('Y-m-d')
        ];

//        $_params = $this->TanaRows->filterParams($_params);
        $tanaRowsSubQuery = $this->getTanaRowsSuqQuery($_params);

        $nyukaYoteiRowsSubQuery->union($tanaRowsSubQuery);

        return $nyukaYoteiRowsSubQuery;
    }

    private function getNyukaYoteiRowsSubQuery(array $params)
    {
        $NyukaYoteiRows = $this->NyukaYoteiRows;

        $subQuery = $NyukaYoteiRows->find('search', ['search' => $params]);

        $subQuery
            ->select([
                'syukka_date' => $NyukaYoteiRows->aliasField('nyuka_yotei_date'),
                'center_id' => $NyukaYoteiRows->aliasField('center_id'),
                'location_cd' => $NyukaYoteiRows->aliasField('location_cd'),
                'vendor_cd' => $NyukaYoteiRows->aliasField('vendor_cd'),
                'product_cd' => $NyukaYoteiRows->aliasField('product_cd'),
                'origin_id' => $NyukaYoteiRows->aliasField('origin_id'),
                'irisuu' => $NyukaYoteiRows->aliasField('irisuu'),
                'nyuka_date' => $NyukaYoteiRows->aliasField('nyuka_yotei_date'),
                'nyuka_yotei_flg' => $subQuery->expr()->add('1'),
                'total' => $subQuery->func()->sum($NyukaYoteiRows->aliasField('quantity')),
                'staff_id' => $NyukaYoteiRows->aliasField('staff_id')
            ])
            ->group([
                'center_id',
                'location_cd',
                'vendor_cd',
                'product_cd',
                'origin_id',
                'irisuu',
                'nyuka_yotei_date',
//                'hacchu_no',
            ]);

        return $subQuery;
    }

    private function getTanaRowsSuqQuery(array $params)
    {
        $TanaRows = $this->TanaRows;

        $subQuery = $TanaRows->find('search', ['search' => $params]);

        $subQuery
            ->select([
                'syukka_date' => $subQuery->func()->dateAdd('date', 1, 'day'),
                'center_id' => $TanaRows->aliasField('center_id'),
                'location_cd' => $TanaRows->aliasField('location_cd'),
                'vendor_cd' => $TanaRows->aliasField('vendor_cd'),
                'product_cd' => $TanaRows->aliasField('product_cd'),
                'origin_id' => $TanaRows->aliasField('origin_id'),
                'irisuu' => $TanaRows->aliasField('irisuu'),
                'nyuka_date' => $TanaRows->aliasField('nyuka_date'),
                'nyuka_yotei_flg' => $subQuery->expr()->add('0'),
                'total' => $subQuery->func()->sum($TanaRows->aliasField('quantity')),
                'staff_id' => $subQuery->expr()->add('NULL')
            ])
            ->group([
                'date',
                'center_id',
                'location_cd',
                'vendor_cd',
                'product_cd',
                'origin_id',
                'irisuu',
                'nyuka_date'
            ]);

        return $subQuery;
    }

    private function getSyukkaShiziRowsSubQuery(array $params)
    {
        $SyukkaShiziRows = $this->SyukkaShiziRows;

        $_params = [
            'center_id' => $params['center_id'],
            'location_cd' => $params['location_cd'],
            'syukka_date' => $params['syukka_date'],
        ];

//        $_params = $SyukkaShiziRows->filterParams($_params);

        $subQuery = $SyukkaShiziRows->find('search', ['search' => $_params]);

        $subQuery
            ->select([
                'syukka_date' => $SyukkaShiziRows->aliasField('syukka_date'),
                'center_id' => $SyukkaShiziRows->aliasField('center_id'),
                'from_location_cd' => $SyukkaShiziRows->aliasField('from_location_cd'),
                'vendor_cd' => $SyukkaShiziRows->aliasField('vendor_cd'),
                'product_cd' => $SyukkaShiziRows->aliasField('product_cd'),
                'origin_id' => $SyukkaShiziRows->aliasField('origin_id'),
                'irisuu' => $SyukkaShiziRows->aliasField('irisuu'),
                'nyuka_date' => $SyukkaShiziRows->aliasField('nyuka_date'),
                'nyuka_yotei_flg' => $subQuery->expr()->addCase(
                    [$subQuery->expr()->add('SyukkaShiziRows.hacchu_no IS NULL')],
                    [0, 1]
                ),
                'delivery_id' => $SyukkaShiziRows->aliasField('delivery_id'),
                'total' => $SyukkaShiziRows->aliasField('total')
            ]);

        return $SyukkaShiziRows->find()
            ->select([
                'syukka_date' => $SyukkaShiziRows->aliasField('syukka_date'),
                'center_id' => $SyukkaShiziRows->aliasField('center_id'),
                'from_location_cd' => $SyukkaShiziRows->aliasField('from_location_cd'),
                'vendor_cd' => $SyukkaShiziRows->aliasField('vendor_cd'),
                'product_cd' => $SyukkaShiziRows->aliasField('product_cd'),
                'origin_id' => $SyukkaShiziRows->aliasField('origin_id'),
                'irisuu' => $SyukkaShiziRows->aliasField('irisuu'),
                'nyuka_date' => $SyukkaShiziRows->aliasField('nyuka_date'),
                'nyuka_yotei_flg' => $SyukkaShiziRows->aliasField('nyuka_yotei_flg'),
                'delivery_id' => $SyukkaShiziRows->aliasField('delivery_id'),
                'total' => $subQuery->func()->sum('total')
            ])
            ->from([
                'SyukkaShiziRows' => $subQuery
            ])
            ->group([
                $SyukkaShiziRows->aliasField('syukka_date'),
                $SyukkaShiziRows->aliasField('center_id'),
                $SyukkaShiziRows->aliasField('from_location_cd'),
                $SyukkaShiziRows->aliasField('vendor_cd'),
                $SyukkaShiziRows->aliasField('product_cd'),
                $SyukkaShiziRows->aliasField('origin_id'),
                $SyukkaShiziRows->aliasField('irisuu'),
                $SyukkaShiziRows->aliasField('nyuka_date'),
                $SyukkaShiziRows->aliasField('nyuka_yotei_flg'),
                $SyukkaShiziRows->aliasField('delivery_id')
            ]);
    }

//    /**
//     * 市場検品レコードの保存または削除
//     *
//     * @param array $rowData
//     * @throws \Exception
//     */
//    public function saveKenpinRow(array $rowData)
//    {
//        if ($rowData['quantity'] === '' && ! $rowData['checked_flg']) {
//            // 検品数量がゼロや空の場合、検品レコードは保存しない
//            // レコードが存在する場合は削除する
//            $this->deleteKenpinRowIfExists($rowData);
//
//        } elseif ($this->isHiroigaiData($rowData) && !empty($rowData['new_flg'])) {
//            // 拾い買いデータ保存
//            $this->saveHiroigaiRow($rowData);
//        } else {
//            if (!$rowData['quantity']) {
//                $rowData['quantity'] = 0;
//            }
//            // 新規作成または更新
//            $this->createOrUpdateKenpinRow($rowData);
//        }
//    }

//    private function deleteKenpinRowIfExists(array $rowData)
//    {
//        $entity = $this->getKenpinRow($rowData);
//
//        if (!empty($entity)) {
//            if (!$this->IchibaKenpinRows->delete($entity)) {
//                throw new AppSaveErrorException('市場検品レコードの削除でエラーが発生しました');
//            }
//        }
//    }

//    /**
//     * 市場持ち帰り検品レコードの作成または更新
//     * @param array $rowData
//     */
//    private function createOrUpdateKenpinRow(array $rowData)
//    {
//        $entity = $this->getKenpinRow($rowData);
//
//        if ($entity) {
//            $entity = $this->IchibaKenpinRows->patchEntity($entity, $rowData, ['associated' => []]);
//        } else {
//            $entity = $this->IchibaKenpinRows->newEntity($rowData, ['associated' => []]);
//            $entity->staff_id = $this->_registry->getController()->Auth->user('id');
//        }
//
//        if (!$this->IchibaKenpinRows->save($entity)) {
//
//            throw new AppSaveErrorException('市場検品レコードの保存でエラーが発生しました', $entity->errors());
//        }
//    }

//    /**
//     * @param array $rowData
//     * @return mixed
//     */
//    private function getKenpinRow(array $rowData)
//    {
//        $query = $this->IchibaKenpinRows->find();
//
//        $conditions = [
//            'IchibaKenpinRows.syukka_date' => $rowData['syukka_date'],
//            'IchibaKenpinRows.center_id' => $rowData['center_id'],
//            'IchibaKenpinRows.location_cd' => $rowData['location_cd'],
//            'IchibaKenpinRows.product_cd' => $rowData['product_cd'],
//            'IchibaKenpinRows.origin_id' => $rowData['origin_id'],
//            'IchibaKenpinRows.irisuu' => $rowData['irisuu'],
//            'IchibaKenpinRows.nyuka_date' => $rowData['nyuka_date'],
//            'IchibaKenpinRows.nyuka_yotei_flg' => $rowData['nyuka_yotei_flg'],
//        ];
//
//        return $query
//            ->where($conditions)
//            ->contain(false)
//            ->first();
//    }

//    /**
//     * 拾い買い保存
//     * @param array $rowData
//     * @throws \Exception
//     */
//    public function saveHiroigaiRow(array $rowData)
//    {
//        $this->NyukaYoteiRows->getConnection()->transactional(function () use ($rowData) {
//
//            $this->createNyukaYoteiRow($rowData);
//
//            $this->createOrUpdateKenpinRow($rowData);
//
//            return true;
//        });
//    }

    /**
     * 拾い買いで、入荷予定を生成する
     * @param array $rowData
     * @return \App\Model\Entity\NyukaYoteiRow
     */
    private function createNyukaYoteiRow(array $rowData)
    {
        $data = [
            'hacchu_no' => $rowData['hacchu_no'],
            'vendor_cd' => $rowData['vendor_cd'],
//            'hacchu_date' => $rowData['syukka_date'],
            'hacchu_date' => $rowData['nyuka_yotei_date'],
            'seq_no' => substr($rowData['hacchu_no'], -2),
            'row_no' => $this->NyukaYoteiRows->getMaxRowNo($rowData['hacchu_no']) + 1,
            'nyuka_yotei_date' => $rowData['nyuka_yotei_date'],
            'center_id' => $rowData['center_id'],
            'location_cd' => $rowData['location_cd'],
            'product_cd' => $rowData['product_cd'],
            'origin_id' => $rowData['origin_id'],
            'irisuu' => $rowData['irisuu'],
            'genryo_flg' => 0,
            'binshitei_flg' => 0,
            'quantity' => $rowData['quantity'],
        ];

        $entity = $this->NyukaYoteiRows->newEntity($data);

        if (!$this->NyukaYoteiRows->save($entity)) {
            throw new AppSaveErrorException('拾い買い入荷予定レコード保存エラー', $entity->errors());
        }

        return $entity;
    }

    /**
     * 拾い買いデータであるか
     * @param array $rowData
     * @return bool
     */
    public function isHiroigaiData(array $rowData)
    {
        return isset($rowData['hacchu_no'], $rowData['vendor_cd']);
    }

    /**
     * 内訳の集計
     * @param $postData
     */
    public function getUchiwakeTotals($postData)
    {
//        $params = $this->NyukaYoteiRows->filterParams($postData);

        $subQuery = $this->NyukaYoteiRows->find();

        $subQuery
            ->select([
                'id' => 'NyukaYoteiRows.id'
            ])
            ->distinct(['NyukaYoteiRows.id'])
            ->find('search', ['search' => $postData]);

        $query = TableRegistry::getTableLocator()->get('NyukaYoteiUchiwakeRows')->find();

        return $query
            ->select([
                'NyukaYoteiUchiwakeRows.grade',
                'NyukaYoteiUchiwakeRows.size',
                'NyukaYoteiUchiwakeRows__quantity' => $query->func()->sum('NyukaYoteiUchiwakeRows.quantity'),
            ])
            ->join([
                'table' => $subQuery,
                'alias' => 'NyukaYoteiRows',
                'type' => 'INNER',
                'conditions' => 'NyukaYoteiRows.id=NyukaYoteiUchiwakeRows.nyuka_yotei_row_id'
            ])
            ->group([
                'NyukaYoteiUchiwakeRows.grade',
                'NyukaYoteiUchiwakeRows.size',
            ])
            ->all();

    }

    public function getKenpinList2(array $params)
    {
        $this->SyukkaShiziRows->hasOne('IchibaKenpinRows', [
            'className' => 'IchibaKenpinRows',
            'foreignKey' => 'syukka_shizi_row_id',
            'joinType' => 'LEFT',
        ]);

//        $params = $this->SyukkaShiziRows->filterParams($params);

        // 当日の市場の出荷指示レコードの一覧取得
        return $this->SyukkaShiziRows
            ->find('search', ['search' => $params])
            ->where([
                'SyukkaShiziRows.delivery_id <>' => 0
            ])->contain([
                'Products',
                'Origins',
                'Vendors',
                'Deliveries',
                'IchibaKenpinRows'
            ])
            ->order([
                'SyukkaShiziRows.product_cd',
                'SyukkaShiziRows.irisuu',
                'SyukkaShiziRows.origin_id',
                'SyukkaShiziRows.delivery_id',
            ]);
    }

    public function saveKenpinRow2(array $rowData)
    {
        if (!empty($rowData['id'])) {
            $entity = $this->IchibaKenpinRows->get($rowData['id']);
            $entity = $this->IchibaKenpinRows->patchEntity($entity, $rowData, ['associated' => []]);
        } else {
            $entity = $this->IchibaKenpinRows->newEntity($rowData, ['associated' => []]);
        }

        if (!$this->IchibaKenpinRows->save($entity)) {
            $this->log(var_export($entity->getErrors(), true), 'error');
            throw new AppSaveErrorException('保存処理中にエラーが発生しました');
        }
    }

    /**
     * 拾い買い保存
     * @param array $rowData
     * @throws \Exception
     */
    public function saveHiroigai(array $rowData)
    {
        $NyukaRowsTable = TableRegistry::getTableLocator()->get('NyukaRows');

        $this->NyukaYoteiRows->getConnection()->transactional(function () use ($rowData, $NyukaRowsTable) {

            // 入荷予定レコード生成
            $nyukaYoteiRow = $this->createNyukaYoteiRow($rowData);

            // 入荷レコード生成
            $nyukaRow = $NyukaRowsTable->newEntity([
                'hacchu_no' => $nyukaYoteiRow->hacchu_no,
                'nyuka_date' => $nyukaYoteiRow->nyuka_yotei_date,
                'vendor_cd' => $nyukaYoteiRow->vendor_cd,
                'hacchu_date' => $nyukaYoteiRow->hacchu_date,
                'seq_no' => $nyukaYoteiRow->seq_no,
                'row_no' => $nyukaYoteiRow->row_no,
                'center_id' => $nyukaYoteiRow->center_id,
                'product_cd' => $nyukaYoteiRow->product_cd,
                'origin_id' => $nyukaYoteiRow->origin_id,
                'org_origin_id' => $nyukaYoteiRow->origin_id,
                'irisuu' => $nyukaYoteiRow->irisuu,
                'org_irisuu' => $nyukaYoteiRow->irisuu,
                'genryo_flg' => $nyukaYoteiRow->genryo_flg,
                'binshitei_flg' => $nyukaYoteiRow->binshitei_flg,
                'quantity' => $nyukaYoteiRow->quantity,
                'note' => '',
                'tanzaku_num' => 0,
                'nyuka_yotei_row_id' => $nyukaYoteiRow->id,
                'checked_flg' => 1
            ]);

            if (!$NyukaRowsTable->save($nyukaRow)) {
                throw new AppSaveErrorException('拾い買いの入荷レコード生成でエラーが発生しました', $nyukaRow->errors());
            }

            return true;
        });
    }
}
