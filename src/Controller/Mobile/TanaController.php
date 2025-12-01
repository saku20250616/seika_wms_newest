<?php

namespace App\Controller\Mobile;

use App\Controller\AppController;
use App\Controller\Component\StockAdjustServiceComponent;
use App\Exception\AppSaveErrorException;
use Cake\Controller\Component\FlashComponent;
use Cake\Database\Expression\QueryExpression;
use Cake\Database\Query;
use Cake\Error\FatalErrorException;
use Cake\ORM\TableRegistry;

/**
 * @property \Cake\ORM\Table $CentersTable
 * @property \Cake\ORM\Table $LocationsTable
 * @property StockAdjustServiceComponent $StockAdjustService
 * @property \Cake\ORM\Table $TanaRowsTable
 * @property FlashComponent $Flash
 * @property \Cake\ORM\Table $StockRowsTable
 */
class TanaController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
//        $this->loadComponent('Csrf');
        $this->viewBuilder()->setLayout('mobile-layout');
        $this->CentersTable = TableRegistry::getTableLocator()->get('Centers');
        $this->LocationsTable = TableRegistry::getTableLocator()->get('Locations');
        $this->TanaRowsTable = TableRegistry::getTableLocator()->get('TanaRows');
        $this->StockRowsTable = TableRegistry::getTableLocator()->get('StockRows');
    }

    public function form()
    {
        $centers = $this->CentersTable->find('list');
//        $centerId =$this->request->getQuery('center_id') ?? $this->Auth->user('profile.center_id');
        $centerId =$this->request->getQuery('center_id') ?? $this->CurrentUser->getCenterId();


        $locations = $this->getLocations($centerId);
        $locationCd = $this->request->getQuery('location_cd') ?? array_keys($locations->toArray())[0];

        $date = $this->request->getQuery('date') ?? date('Y/m/d');

        $conditions = [
            'center_id' => $centerId,
            'location_cd' => $locationCd,
            'date' => $date
        ];
        $count = $this->tanaRowsCount($conditions);

        $this->set(compact(
            'centers',
            'locations',
            'date',
            'centerId',
            'locationCd',
            'count'
        ));
    }

    /**
     * @param $centerId
     * @return \Cake\ORM\Query
     */
    private function getLocations($centerId) {
        return $this->LocationsTable
            ->find('list', [
                'conditions' => [
                    'center_id' => $centerId,
                    'type' => 1
                ],
                'keyField' => 'cd',
                'valueField' => 'name'
            ]);
    }

    public function checkCreated()
    {
        $conditions = [
            'date' => $this->request->getData('date'),
            'center_id' => $this->request->getData('center_id'),
            'location_cd' => $this->request->getData('location_cd'),
        ];

//        $this->log($conditions, 'debug');
        $count = $this->tanaRowsCount($conditions);

        $this->set('isCreated', $count > 0);
        $this->set('_serialize', ['isCreated']);
    }

    /**
     * ajax センター変更時の倉庫選択セレクトボックス要素
     * @return void
     */
    public function locationsSelect()
    {
        if ($this->request->is('ajax')) {
            $centerId = $this->request->getData('center_id');
            $locations = $this->getLocations($centerId);
            $locationCd = array_keys($locations->toArray())[0];

            $this->viewBuilder()->setLayout('ajax');
            $this->set(compact('locations', 'locationCd'));
        }
    }

    /**
     * @return void
     * @throws \Exception
     */
    public function generate(): void
    {
        $this->request->allowMethod(['post']);

        $date = $this->request->getData('date');
        $centerId = $this->request->getData('center_id');
        $locationCd = $this->request->getData('location_cd');

        if (!$centerId || !$date || !$locationCd) {
            throw new FatalErrorException('無効なパラメータです');
        }

        $this->loadComponent('StockAdjustService');

        // 在庫調整レコードを生成
        $this->StockAdjustService->createRecords($centerId, $locationCd, $date);

        $conditions = [
            'center_id' => $centerId,
            'location_cd' => $locationCd,
            'date' => $date
        ];

        // 在庫調整レコードのadjust_stockの値をtheory_stockの値と同じにする
        $this->updateAdjustStockAtStockRows($conditions);

        // 在庫調整レコード取得
        $stockRows = $this->getStockRows($conditions);

        // 在庫調整レコードを基に在庫レコード生成or更新
        try {
            $this->createOrUpdateTanaRowsTransaction($stockRows);
            $this->Flash->success('正常に完了しました。');
        } catch (\Exception $e) {
            $this->Flash->error('エラーが発生しました。');
            $this->log("棚卸レコード生成中にエラーが発生しました。:{$date}-{$centerId}-{$locationCd}");
            $this->log($e->getMessage(), 'error');
            $this->log($e->getTraceAsString(), 'error');
        } finally {
            $this->redirect([
                'action' => 'form',
                '?' => [
                    'date' => $date,
                    'center_id' => $centerId,
                    'location_cd' => $locationCd
                ]
            ]);
        }
    }

    private function updateAdjustStockAtStockRows($conditions)
    {
        $stockRowsTable = TableRegistry::getTableLocator()->get('StockRows');

        $query = $stockRowsTable->find();
        $stockRowsTable->updateAll([
            'adjust_stock' => $query->expr('theory_stock'),
        ], $conditions);
    }

    /**
     * 在庫レコード取得
     * @param array $params
     * @return array|\Cake\ORM\Query
     */
    private function getStockRows(array $params)
    {
        $query = $this->StockRowsTable->find();

        $subquery1 = $this->StockRowsTable
            ->find('search', ['search' => $params])
            ->select([
                'center_id' => 'StockRows.center_id',
                'date' => 'StockRows.date',
                'location_cd' => 'StockRows.location_cd',
                'product_cd' => 'StockRows.product_cd',
                'origin_id' => 'StockRows.origin_id',
                'irisuu' => 'StockRows.irisuu',
                'actualy_stock' => $query->func()->sum('StockRows.actualy_stock'),
                'theory_stock' => $query->func()->sum('StockRows.theory_stock'),
                'adjust_stock' => $query->func()->sum('StockRows.adjust_stock')
            ])
            ->group([
                'StockRows.center_id',
                'StockRows.date',
                'StockRows.product_cd',
                'StockRows.origin_id',
                'StockRows.irisuu'
            ]);

        $subquery2 = $this->StockRowsTable
            ->find()
            ->select('id')
            ->from(['StockRows2' => 't_stock_rows'])
            ->where(function (QueryExpression $exp, Query $q) {
                return $exp
                    ->equalFields('StockRows.date', 'StockRows2.date')
                    ->equalFields('StockRows.center_id', 'StockRows2.center_id')
                    ->equalFields('StockRows.location_cd', 'StockRows2.location_cd')
                    ->equalFields('StockRows.product_cd', 'StockRows2.product_cd')
                    ->equalFields('StockRows.origin_id', 'StockRows2.origin_id')
                    ->equalFields('StockRows.irisuu', 'StockRows2.irisuu');
            })
            ->andWhere([
                'StockRows.nyuka_date >' => $query->expr('StockRows2.nyuka_date')
            ]);

        return $this->StockRowsTable
            ->find('search', ['search' => $params])
            ->select([
                'StockRows.id',
                'StockRows.center_id',
                'StockRows.date',
                'StockRows.location_cd',
                'StockRows.product_cd',
                'StockRows.origin_id',
                'StockRows.irisuu',
                'StockRows.nyuka_date',
                'StockRows.vendor_cd',
//                'StockRows.theory_stock',
//                'StockRows.actualy_stock',
                'StockRows.reason_id',
                'StockRows__actualy_stock' => $query->expr('StockRows1.actualy_stock'),
                'StockRows__theory_stock' => $query->expr('StockRows1.theory_stock'),
                'StockRows__adjust_stock' => $query->expr('StockRows1.adjust_stock')
            ])
            ->leftJoin(
                ['StockRows1' => $subquery1],
                [
                    'StockRows.center_id=StockRows1.center_id',
                    'StockRows.date=StockRows1.date',
                    'StockRows.location_cd=StockRows1.location_cd',
                    'StockRows.product_cd=StockRows1.product_cd',
                    'StockRows.origin_id=StockRows1.origin_id',
                    'StockRows.irisuu=StockRows1.irisuu',
                ]
            )
            ->where(function ($exp, $q) use ($subquery2) {
                return $exp->notExists($subquery2);
            })
            ->contain([
                'Vendors',
                'Products',
                'Origins',
            ])
            ->order([
                'StockRows.product_cd' => 'ASC',
                'StockRows.origin_id' => 'ASC',
                'StockRows.irisuu' => 'ASC',
                'StockRows.nyuka_date' => 'ASC',
                'StockRows.vendor_cd' => 'ASC'
            ]);
    }

    /**
     * @param $stockRows
     * @return void
     * @throws \Exception
     */
    private function createOrUpdateTanaRowsTransaction($stockRows)
    {
        $this->TanaRowsTable->getConnection()->transactional(function() use ($stockRows) {
            foreach($stockRows as $stockRow) {
                // 棚卸レコードを生成または更新する
                $this->createOrUpdateTanaRow($stockRow);
            }
        });
    }

    /**
     * @param $stockRow
     * @return void
     */
    private function createOrUpdateTanaRow($stockRow)
    {
        // 既存の棚卸レコードが存在していれば取得
        $tanaRow = $this->findTanaRowByStockRow($stockRow);

        // 無ければ新規にEntity生成
        if ($tanaRow === null) {
            $data = [
                'center_id' => $stockRow->center_id,
                'date' => $stockRow->date,
                'location_cd' => $stockRow->location_cd,
                'nyuka_date' => $stockRow->nyuka_date,
                'vendor_cd' => $stockRow->vendor_cd,
                'product_cd' => $stockRow->product_cd,
                'origin_id' => $stockRow->origin_id,
                'irisuu' => $stockRow->irisuu,
                'note' => '',
                'stock' => $stockRow->theory_stock,
                'quantity' => $stockRow->adjust_stock,
            ];
//            $this->log($data, 'debug');
            $tanaRow = $this->TanaRowsTable->newEntity($data);
        }

        // 調整在庫数の指定があればその数、なければ理論在庫数に変更
        $data['quantity'] = $stockRow->adjust_stock ?? $stockRow->actualy_stock;

        if ($tanaRow->isNew()) {
            $tanaRow->quantity = $data['quantity'];
        } else {
            $tanaRow = $this->TanaRowsTable->patchEntity($tanaRow, $data);
        }

        if ($data['quantity'] > 0) {
            // 棚卸レコード保存
            if ($this->TanaRowsTable->save($tanaRow, ['atomic' => false]) === false) {
                $this->log($tanaRow->getErrors(), 'error');
                throw new AppSaveErrorException('棚卸レコードの生成に失敗しました。');
            }
        } elseif ($tanaRow->isNew() === false) {
            // 数量ゼロの棚卸レコードは削除する
            $this->TanaRowsTable->delete($tanaRow, ['atomic' => false]);
        }
    }

    /**
     * 在庫調整レコードを基に棚卸レコードを取得する
     * 存在しない場合はnullが帰る
     *
     * @param $stockRow
     * @return array|\Cake\Datasource\EntityInterface|null
     */
    private function findTanaRowByStockRow($stockRow)
    {
        return $this->TanaRowsTable
            ->find()
            ->contain(false)
            ->where([
                'center_id' => $stockRow->center_id,
                'date' => $stockRow->date,
                'location_cd' => $stockRow->location_cd,
                'nyuka_date' => $stockRow->nyuka_date,
                'vendor_cd' => $stockRow->vendor_cd,
                'product_cd' => $stockRow->product_cd,
                'origin_id' => $stockRow->origin_id,
                'irisuu' => $stockRow->irisuu,
            ])
            ->first();
    }

    public function tanaRowsCount($conditions) {
       return $this->TanaRowsTable
            ->find()
            ->contain(false)
            ->where($conditions)
            ->all()
            ->count();
    }
}