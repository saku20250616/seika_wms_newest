<?php

namespace App\Controller;

use App\Controller\Component\Lib\PrintCsv\MaruhyouCsv;
use App\Controller\Component\Lib\PrintPath\PrintPath;
use App\Event\Yokomochi\YokomochiListener;
use App\Exception\AppSaveErrorException;
use App\Model\Entity\SyukkaShiziRow;
use App\Model\Table\LocationsTable;
use Cake\Core\Configure;
use Cake\Core\Exception\Exception;
use Cake\Datasource\EntityInterface;
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\I18n\FrozenDate;
use Cake\Log\Log;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\Query;

/**
 * Syukka Controller
 *
 * @property \App\Controller\Component\LocationsServiceComponent $LocationsService
 * @property \App\Model\Table\SyukkaShiziRowsTable $SyukkaShiziRows
 * @property \App\Model\Table\NyukaYoteiRowsTable $NyukaYoteiRows
 * @property \App\Controller\Component\SyukkaShiziSyncUpdateComponent $SyukkaShiziSyncUpdate
 * @property \App\Controller\Component\SyukkaShiziServiceComponent $SyukkaShiziService
 * @property \App\Controller\Component\CsvComponent $Csv
 */
class SyukkaController extends AppController
{
    use LocatorAwareTrait;
    const TenpoMax = 50;

    /**
     * initialize
     * @return void
     * @throws \Exception
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('CheckArea', [
            'action' => ['form2', 'form4', 'collect']
        ]);
        $this->loadComponent('LocationsService');
        //        $this->loadComponent('Masters', [
        //            'action' => [/*'form1', 'form2', 'form3', 'form4', */'collect', 'collect2']
        //        ]);
    }

//    /**
//     * 出荷指示一覧および調整画面
//     */
//    public function input()
//    {
//    }

    /**
     * 出荷指示一覧および調整画面（市場指示分）
     */
    public function form1(): void
    {
        $staffs = $this->fetchTable('Staffs')
            ->find()
            ->select(['id', 'name']);

//        $login_user = $this->Auth->user();
        $login_user = $this->CurrentUser->getUser();

        $this->set(compact(
            'staffs',
            'login_user'
        ));

//        $this->set('_serialize', [
//            'staffs'
//        ]);
    }

    public function form2(): void
    {
        $this->form1();
    }

//    public function form3()
//    {
//        $this->form1();
//    }

    public function form4(): void
    {
        $this->form1();
    }

    /**
     * ベンダー出荷指示の保存処理
     */
    public function save(): void
    {
        $this->getRequest()->allowMethod(['post']);

        $rows = $this->getRequest()->getData();
        $result = true;

        $syukkaShiziRowsTable = $this->fetchTable('SyukkaShiziRows');
        $nyukaYoteiRowsTable = $this->fetchTable('NyukaYoteiRows');

        // afterSaveイベントに持ち帰り用の入荷予定生成メソッドをアタッチ
        // 出荷指示テーブルのafterSaveイベントで、NyukaYoteiRowsable->saveBySyukkaShiziRowをコール
        $syukkaShiziRowsTable
            ->getEventManager()
            ->on('Model.afterSave', [$nyukaYoteiRowsTable, 'callbackSaveMochikaeriYoteiRow']);
        // 2018-10-22 コメントアウト
        //$eventManager->on('Model.afterSave', [$HacchuRows, 'callbackSaveBySyukkaShiziRow']);

        $syukkaShiziRowsTable
            ->getEventManager()
            ->on('Model.afterSave', [new YokomochiListener(), 'createYokomochiNyukaYoteiRows']);

        $resultRows = [];
        $message = '';

        try {
            $resultRows = $syukkaShiziRowsTable
                ->getConnection()
                ->transactional(function () use ($rows, $syukkaShiziRowsTable, $nyukaYoteiRowsTable) {

                $results = [];

                foreach ($rows as $data) {
                    if (isset($data['origin_id']) && !$data['origin_id']) {
                        $data['origin_id'] = 0;
                    }
                    // 未保存のAllocationで数量がゼロのデータは除外する
                    if (isset($data['allocations']) && is_array($data['allocations'])) {
                        $data['allocations'] = array_filter($data['allocations'], function ($alloc) {
                            return isset($alloc['id']) || $alloc['quantity'];
                        });
                    }

                    if (!empty($data['id'])) {
                        $syukkaShiziRow = $syukkaShiziRowsTable->get($data['id'], ['contain' => ['Allocations']]);
                        $syukkaShiziRow = $syukkaShiziRowsTable->patchEntity($syukkaShiziRow, $data, ['associated' => ['Allocations']]);
                    } else {
                        $syukkaShiziRow = $syukkaShiziRowsTable->newEntity($data, ['associated' => ['Allocations']]);
                    }

                    if ($syukkaShiziRow->isNew()) {
//                        $syukkaShiziRow->set('staff_id', $this->Auth->user('id'));
                        $syukkaShiziRow->set('staff_id', $this->CurrentUser->getUser('id'));
                    }

                    // ベンダー出荷指示画面で+ボタンで追加された行の処理
                    // 発注NOありで、入荷予定IDがセットされていない場合は
                    //　入荷予定がある場合は、元の入荷予定の数量に発注分の入荷予定数を加え
                    //　なければ新規に生成して紐づける
                    if ($this->_isNotHasNyukaYoteiRow($syukkaShiziRow, $data)) {
                        if ($nyukaYoteiRow = $this->_findExistsNyukaYoteiRow($syukkaShiziRow)) {
                            $nyukaYoteiRow->set('quantity',  $nyukaYoteiRow->get('quantity') + $syukkaShiziRow->get('total'));
                            if (!$nyukaYoteiRowsTable->save($nyukaYoteiRow)) {
                                throw new AppSaveErrorException('出荷予定レコードの数量更新時のエラー', $nyukaYoteiRow->errors());
                            }
                        } else {
                            $nyukaYoteiRow = $this->_createNyukaYoteiFromSyukkaShizi($syukkaShiziRow);
                        }
                        $syukkaShiziRow->set('nyuka_yotei_row_id', $nyukaYoteiRow->get('id'));
                    }

                    if (!$syukkaShiziRowsTable->save($syukkaShiziRow, ['atomic' => false])) {
                        throw new AppSaveErrorException('出荷指示レコードの保存エラー', $syukkaShiziRow->getErrors());
                    }
                    //                    else {
                    //                        // 数量が未入力の配置レコードは削除する
                    //                        $this->SyukkaShiziRows->Allocations->deleteAll([
                    //                            'syukka_shizi_row_id' => $syukkaShiziRow->id,
                    //                            '(quantity IS NULL OR quantity=0)'
                    //                        ]);
                    //                    }

                    $results[] = $syukkaShiziRow->toArray();
                }

                return $results;
            });
        } catch (AppSaveErrorException $e) {
            $this->log($e->errors(), 'error');
            throw $e;
        } catch (\Exception $e) {
            $message = $e->getMessage();
            $result  = false;
            $this->log($message, 'error');
        }

        $this->set([
            'result'  => $result,
            'rows'    => $resultRows,
            'message' => $message,
        ]);

        $this->viewBuilder()->setOption('serialize', ['result', 'rows', 'message']);
    }

    /**
     * バイヤー出荷指示 行保存処理
     *
     * @throws \Exception
     */
    public function saveRow(): void
    {
        $this->getRequest()->allowMethod(['post']);

        $data = $this->getRequest()->getData();
        $result = true;

        $syukkaShiziRowsTable = $this->fetchTable('SyukkaShiziRows');
        $nyukaYoteiRowsTable = $this->fetchTable('NyukaYoteiRows');

        // afterSaveイベントに持ち帰り用の入荷予定生成メソッドをアタッチ
        // 出荷指示テーブルのafterSaveイベントで、NyukaYoteiRowsable->saveBySyukkaShiziRowをコール
        $syukkaShiziRowsTable
            ->getEventManager()
            ->on('Model.afterSave', [$nyukaYoteiRowsTable, 'callbackSaveMochikaeriYoteiRow']);
        // 2018-10-22 コメントアウト
        //$eventManager->on('Model.afterSave', [$HacchuRows, 'callbackSaveBySyukkaShiziRow']);

        $syukkaShiziRowsTable
            ->getEventManager()
            ->on('Model.afterSave', [new YokomochiListener(), 'createYokomochiNyukaYoteiRows']);

        $message = '';
        $syukkaShiziRowEntity = null;
        try {
            $syukkaShiziRowEntity = $syukkaShiziRowsTable
                ->getConnection()
                ->transactional(function () use ($data) {

                // 入荷予定からの出荷指示の場合、入荷予定が既に更新されていないかチェック
                if (!empty($data['nyuka_yotei_row_id']) && $this->_isModifiedNyukaYoteiRow($data)) {
                    throw new AppSaveErrorException('入荷予定に変更があったため、保存できません。');
                }

                if (isset($data['origin_id']) && !$data['origin_id']) {
                    $data['origin_id'] = 0;
                }
                // 未保存のAllocationで数量がゼロのデータは除外する
                if (isset($data['allocations']) && is_array($data['allocations'])) {
                    $data['allocations'] = array_filter($data['allocations'], function ($alloc) {
                        return isset($alloc['id']) || $alloc['quantity'];
                    });
                    // 保存されているレコードで数量を空欄にすると
                    foreach($data['allocations'] as &$alloc) {
                        if ($alloc['quantity'] === '') $alloc['quantity'] = 0;
                    }
                }

                $syukkaShiziRowsTable = $this->fetchTable('SyukkaShiziRows');
                if (!empty($data['id'])) {
                    $syukkaShiziRow = $syukkaShiziRowsTable->get($data['id'], [
                        'contain' => ['Allocations']
                    ]);
                    $syukkaShiziRow = $syukkaShiziRowsTable->patchEntity($syukkaShiziRow, $data, ['associated' => ['Allocations']]);
                } else {
                    $syukkaShiziRow = $syukkaShiziRowsTable->newEntity($data, ['associated' => ['Allocations']]);
                }

                if ($syukkaShiziRow->isNew()) {
//                    $syukkaShiziRow->set('staff_id', $this->Auth->user('id'));
                    $syukkaShiziRow->set('staff_id', $this->CurrentUser->getUser('id'));
                }

                /* 2021-11-05 コメントアウトここから
                 * ベンダー出荷指示の入荷予定行を＋ボタンで追加の処理
                 * 数量を増やしたり新規に入荷予定を立てる処理はしない

                // ベンダー出荷指示画面で+ボタンで追加された行の処理
                // 発注NOありで、入荷予定IDがセットされていない場合は
                //　入荷予定がある場合は、元の入荷予定の数量に発注分の入荷予定数を加え
                //　なければ新規に生成して紐づける
                if ($this->_isNotHasNyukaYoteiRow($syukkaShiziRow, $data)) {
                    if ($nyukaYoteiRow = $this->_findExistsNyukaYoteiRow($syukkaShiziRow)) {
                        $nyukaYoteiRow->quantity += $syukkaShiziRow->total;
                        if (!$this->NyukaYoteiRows->save($nyukaYoteiRow)) {
                            throw new AppSaveErrorException('出荷予定レコードの数量更新時のエラー', $nyukaYoteiRow->errors());
                        }
                    } else {
                        $nyukaYoteiRow = $this->_createNyukaYoteiFromSyukkaShizi($syukkaShiziRow);
                    }
                    $syukkaShiziRow->nyuka_yotei_row_id = $nyukaYoteiRow->id;
                }

                * 2021-11-05 コメントアウトここまで
                */

                if (!$syukkaShiziRowsTable->save($syukkaShiziRow, ['atomic' => false])) {
                    throw new AppSaveErrorException('出荷指示レコードの保存エラー', $syukkaShiziRow->getErrors());
                }

                return $syukkaShiziRow;
            });
        } catch (AppSaveErrorException $e) {
            $this->log(var_export($e->errors(), true), 'error');
            throw $e;
        } catch (\Exception $e) {
            $message = $e->getMessage();
            $result  = false;
            $this->log($message, 'error');
        }

        $this->set([
            'result'  => $result,
            'rows'    => $syukkaShiziRowEntity ? [ $syukkaShiziRowEntity ] : [],
            'message' => $message,
        ]);
        $this->viewBuilder()->setOption('serialize', ['result', 'rows', 'message']);
    }

    /**
     * 入荷予定レコードが更新されているか(更新時刻に変更があるか)
     * @param array $data
     * @return bool レコードがない、もしくは更新されている場合はtrue
     */
    protected function _isModifiedNyukaYoteiRow($data): bool
    {
        return $this->fetchTable('NyukaYoteiRows')
            ->exists([
                'id' => $data['nyuka_yotei_row_id'],
                'modified' => $data['nyuka_yotei_row_modified']
            ]) === false;
    }

    /**
     * @param $syukkaShiziRow
     * @param $data
     * @return bool
     */
    protected function _isNotHasNyukaYoteiRow($syukkaShiziRow, $data): bool
    {
        return !empty($syukkaShiziRow->hacchu_no) &&
            empty($syukkaShiziRow->nyuka_yotei_row_id) &&
            empty($syukkaShiziRow->id) &&
            !empty($data['_new_flg']);
    }

    /**
     * @param $newSyukkaShiziRow
     * @return array|\Cake\Datasource\EntityInterface|null
     */
    protected function _findExistsNyukaYoteiRow($newSyukkaShiziRow): array|EntityInterface|null
    {
        $conditions = [
            'center_id' => $newSyukkaShiziRow->center_id,
            'location_cd' => $newSyukkaShiziRow->from_location_cd,
            'hacchu_no' => $newSyukkaShiziRow->hacchu_no,
            'vendor_cd' => $newSyukkaShiziRow->vendor_cd,
            'origin_id' => $newSyukkaShiziRow->origin_id,
            'irisuu' => $newSyukkaShiziRow->irisuu,
            'nyuka_yotei_date' => $newSyukkaShiziRow->syukka_date
        ];

        return $this->fetchTable('NyukaYoteiRows')
            ->find()
            ->where($conditions)
            ->contain(false)
            ->first();
    }

    /**
     * @param \Cake\Datasource\EntityInterface $syukkaShiziRow
     * @return \Cake\Datasource\EntityInterface
     */
    protected function _createNyukaYoteiFromSyukkaShizi(EntityInterface $syukkaShiziRow)
    {
        $data = [
            'center_id' => $syukkaShiziRow->center_id,
            'hacchu_no' => $syukkaShiziRow->hacchu_no,
            'vendor_cd' => $syukkaShiziRow->vendor_cd,
            'hacchu_date' => FrozenDate::parseDate(substr($syukkaShiziRow->hacchu_no, 4, 8), 'yyyyMMdd'),
            'seq_no' => (int)substr($syukkaShiziRow->hacchu_no, -2),
            'row_no' => $this->NyukaYoteiRows->getNewRowNo($syukkaShiziRow->center_id, $syukkaShiziRow->hacchu_no),
            'nyuka_yotei_date' => $syukkaShiziRow->syukka_date,
            'location_cd' => $syukkaShiziRow->from_location_cd,
            'product_cd' => $syukkaShiziRow->product_cd,
            'origin_id' => $syukkaShiziRow->origin_id,
            'irisuu' => $syukkaShiziRow->irisuu,
            'genryo_flg' => 0,
            'binshitei_flg' => 0,
            'quantity' => $syukkaShiziRow->total,
            'staff_id' => $this->CurrentUser->getUser('id'),
        ];

        $nyukaYoteiRow = $this->fetchTable('NyukaYoteiRows')->newEntity($data);

        if (!$this->fetchTable('NyukaYoteiRows')->save($nyukaYoteiRow)) {
            throw new AppSaveErrorException('入荷予定レコードの生成エラー', $nyukaYoteiRow->getErrors());
        }

        return $nyukaYoteiRow;
    }

    /**
     * index
     * @return void
     */
    public function index(): void
    {
        $params = $this->getRequest()->getQueryParams();

        $rows = $this->fetchTable('SyukkaShiziRows')
            ->find('search', ['search' => $params])
            ->contain([
                'Products',
                'Vendors',
                'FromLocations',
                'Origins',
                'Deliveries',
                'Allocations',
            ])
            ->order([
                //                'SyukkaShiziRows.id' => 'DESC'
                'SyukkaShiziRows.center_id',
                'SyukkaShiziRows.from_location_cd',
                'SyukkaShiziRows.product_cd',
                'SyukkaShiziRows.origin_id',
                'SyukkaShiziRows.irisuu',
                'SyukkaShiziRows.delivery_id',
            ]);

        $this->set('rows', $rows);
        $this->viewBuilder()->setOption('serialize', ['rows']);
    }

    /**
     * @return void
     * @throws \Exception
     */
    public function index2(): void
    {
        $params = $this->getRequest()->getQueryParams();

        $query = $this->fetchTable('SyukkaShiziRows')->query();
        $rows = $query
            ->find('search', ['search' => $params])
            ->enableAutoFields(true)
            ->select([
                'SyukkaShiziRows__is_furiwake' => $query->expr()
                    ->case()
                    ->when($query->expr()->add(['SyukkaShiziRows.furiwake_row_id IS NOT' => null]))
                    ->then(1)
                    ->else(0),
                // 在庫か直送かの区別のための仮想カラム 1なら在庫、2なら直送
                'SyukkaShiziRows__type' => $query->expr()
                    ->case()
                    ->when($query->expr()->add(['SyukkaShiziRows.hacchu_no IS' => null]))
                    ->then(1)
                    ->else(2)
            ])
            ->contain([
                'Products',
                'Vendors',
                'FromLocations',
                'Origins',
                'Deliveries',
                'Allocations',
                'NyukaYoteiRows' => ['NyukaRows'],
                'MochikaeriYoteiRows' => ['NyukaRows'],
                'TanaRows'
            ])
            ->order([
                /*
                'SyukkaShiziRows__is_furiwake' => 'DESC',
                'SyukkaShiziRows.center_id',
                'SyukkaShiziRows.from_location_cd',
                'SyukkaShiziRows.product_cd',
                'SyukkaShiziRows.origin_id',
                'SyukkaShiziRows.irisuu',
                'SyukkaShiziRows.delivery_id',
*/
                'SyukkaShiziRows.from_location_cd' => 'ASC',
                'SyukkaShiziRows__type' => 'ASC',    // 在庫、予定順,
                'SyukkaShiziRows.vendor_cd' => 'ASC',
                'SyukkaShiziRows.delivery_id' => 'ASC',
                'SyukkaShiziRows.product_cd' => 'ASC',
                'SyukkaShiziRows.irisuu' => 'ASC',
                'SyukkaShiziRows.origin_id' => 'ASC'
            ])
            ->map(function (EntityInterface $entity) {
                if ($entity->has('nyuka_yotei_row')) {
                    $entity->get('nyuka_yotei_row')->set('quantity', (int)$entity->get('nyuka_yotei_row')->get('quantity'));
                }
                return $entity;
            })
            ->toArray();

        $rows = array_filter($rows, function ($row) {
            foreach ($row->allocations as $allocation) {
                if ($allocation->quantity > 0) {
                    return true;
                }
            }
            return false;
        });

        $this->set('rows', array_values($rows));

        $centerId = $params['center_id'];
        $syukkaDate = new FrozenDate($params['syukka_date']);
        $WorkLogsTable = $this->fetchTable('WorkLogs');
        $workLog = $WorkLogsTable->getEarlyImportLog($centerId, $syukkaDate);

        $this->set('imported', !!$workLog);
        $this->viewBuilder()->setOption('serialize', ['rows', 'imported']);
    }

    /**
     * @param $id
     * @return void
     */
    public function delete($id = null): void
    {
        $this->getRequest()->allowMethod(['post', 'delete']);

        try {
            $entity = $this->fetchTable('SyukkaShiziRows')->get($id, ['contain' => ['FromLocations']]);
            $result = $this->fetchTable('SyukkaShiziRows')->delete($entity);
        } catch (RecordNotFoundException $e) {
           $result = false;
        }

        $this->set('result', $result);
        $this->viewBuilder()->setOption('serialize', ['result']);
    }

    /**
     * リフト出荷指示(PC)画面
     */
    public function collect(): void
    {
//        $this->set('login_user', $this->Auth->user());
        $this->set('login_user', $this->CurrentUser->getUser());
    }

//    public function collect2()
//    {
//    }

    public function collectIndex(): void
    {
        $params = $this->getRequest()->getQueryParams();

        $syukkaShiziQuery = $this->fetchTable('SyukkaShiziRows')->query();
        /* 出荷指示を基に検品リストを取得する */

        if ($params['center_id'] === '401') {
            // 福岡の場合、リフト出荷指示の並び順をかえる
            $rows = $this->fetchTable('SyukkaShiziRows')
                ->find('search', ['search' => $params])
                ->find('kenpin', $params)
                ->enableAutoFields(true)
                ->select([
                    // 在庫か直送かの区別のための仮想カラム 1なら在庫、2なら直送
                    'SyukkaShiziRows__type' => $syukkaShiziQuery->expr()
                        ->case()
                        ->when($syukkaShiziQuery->expr()->add(['SyukkaShiziRows.hacchu_no IS' => null]))
                        ->then(1)
                        ->else(2)
                ])
                ->toArray();
        } else {
            $rows = $this->fetchTable('SyukkaShiziRows')
                ->find('search', ['search' => $params])
                ->find('kenpin', $params)
                ->enableAutoFields(true)
                ->select([
                    // 在庫か直送かの区別のための仮想カラム 1なら在庫、2なら直送
                    'SyukkaShiziRows__type' => $syukkaShiziQuery->expr()
                        ->case()
                        ->when($syukkaShiziQuery->expr()->add(['SyukkaShiziRows.hacchu_no IS' => null]))
                        ->then(1)
                        ->else(2)
                ])
                ->order([
                    'SyukkaShiziRows.delivery_id' => 'ASC',
                    'SyukkaShiziRows.from_location_cd' => 'ASC',
                    'SyukkaShiziRows__type' => 'ASC',    // 在庫、予定順,
                    'SyukkaShiziRows.vendor_cd' => 'ASC',
                    'SyukkaShiziRows.product_cd' => 'ASC',
                    'SyukkaShiziRows.irisuu' => 'ASC',
                    'SyukkaShiziRows.origin_id' => 'ASC'
                ])
                ->toArray();
        }

        // 取得したデータは出荷指示(t_syukka_shizi_rows)と出荷(t_syukka_rows)が紐づいた
        // データなので、出荷レコードのデータとして整形しなおす
        $rows = array_map(function ($entity) {
            // 入荷検品済みの数量をチェック
            $nyukaQuantity = $this->checkNyukaQuantity($entity);
            $zaikoKubun = $this->zaikoKubun($entity);
            $kenpinLocationCd = $this->kenpinLocationCd($entity);   // 出荷元ロケーションCD

            if ($entity->syukka_row) {
                // 出荷レコードがすでに生成されている場合はそのデータ
                $row = $entity->syukka_row->toArray();
                // 店舗への出荷指示数量は数量が変わっている可能性があるのでセットしなおす
                $row['total'] = $entity->allocations[0]->kenpin_total;
                $row['nyuka_quantity'] = $nyukaQuantity;
                $row['zaiko_kubun'] = $zaikoKubun;
                $row['from_location_cd'] = $kenpinLocationCd;
                // 出荷指示の産地、入数が出荷レコード生成後に変更になっている可能性があるので産地、入数を再度セット
                $row['origin_id'] = $entity->origin_id;
                $row['irisuu'] = $entity->irisuu;
                $row['print_row_no'] = $entity->print_row_no;
            } else {
                $kenpinTotal = empty($entity->allocations) ? 0 : $entity->allocations[0]->kenpin_total;
                // 出荷レコードが生成されてない場合は出荷指示データを元にする
                $row = [
                    'id' => null,
                    'center_id' => $entity->center_id,
                    'hacchu_no' => $entity->hacchu_no,
                    'hacchu_date' => $entity->hacchu_date,
                    'hacchu_seq_no' => $entity->hacchu_seq_no,
                    'syukka_date' => $entity->syukka_date,
                    'product_cd' => $entity->product_cd,
                    'irisuu' => $entity->irisuu,
                    'origin_id' => $entity->origin_id,
                    'vendor_cd' => $entity->vendor_cd,
                    'from_location_cd' => $kenpinLocationCd,
                    'nyuka_date' => $entity->nyuka_date,
                    'delivery_id' => $entity->delivery_id,
                    'total' => $kenpinTotal,
                    'quantity' => $kenpinTotal,
                    'collect_flg' => 0, // 検品フラグ
                    'syukka_shizi_row_id' => $entity->id,
                    'nyuka_quantity' => $nyukaQuantity,
                    'zaiko_kubun' => $zaikoKubun,
                    'pallet_num' => 1,
                    'print_row_no' => $entity->print_row_no
                ];
            }
            // 商品、ベンダー、産地のマスタをセット
            $row['product'] = $entity->has('product') ? $entity->product->toArray() : [];
            $row['vendor'] = $entity->has('vendor') ? $entity->vendor->toArray() : [];
            $row['origin'] = $entity->has('origin') ? $entity->origin->toArray() : [];
            $row['delivery'] = $entity->has('delivery') ? $entity->delivery->toArray() : [];
            $row['nyukazumi_flg'] = $this->nyukazumiFlag($entity);
            $row['print_flg'] = $entity->print_flg;
            return $row;
        }, $rows);

        $rows = array_filter($rows, function ($row) {
            return $row['total'] > 0;
        });

        $rows = array_values($rows);

        $this->set('rows', $rows);
        $this->viewBuilder()->setOption('serialize', ['rows']);
    }

    private function checkNyukaQuantity($entity)
    {
        if (!empty($entity->mochikaeri_yotei_row)) {
            if (
                !empty($entity->mochikaeri_yotei_row->nyuka_rows)
                && $entity->mochikaeri_yotei_row->nyuka_rows[0]->checked_flg
            ) {
                return $entity->mochikaeri_yotei_row->nyuka_rows[0]->quantity;
            }
        } else {
            if (
                !empty($entity->nyuka_yotei_row->nyuka_rows)
                && $entity->nyuka_yotei_row->nyuka_rows[0]->checked_flg
            ) {
                return $entity->nyuka_yotei_row->nyuka_rows[0]->quantity;
            }
        }

        return 0;
    }

    private function zaikoKubun($entity)
    {
        //        if (!empty($entity->mochikaeri_yotei_row_id)) {
        //            $no = substr($entity->from_location_cd, -1);
        //            if ($no == 2) {
        //                return "持帰";
        //            } elseif ($no == 3) {
        //                return "加工";
        //            }
        //        } elseif (!empty($entity->nyuka_yotei_row_id)) {
        //            return "産直";
        //        } else {
        //            return "本部";
        //        }
        $soukoNo = (int)substr($entity->from_location_cd, -3);

        if ($soukoNo === LocationsTable::LOCATION_NO_ICHIBA) {
            return '持帰';
        } elseif ($soukoNo !== LocationsTable::LOCATION_NO_HONBU) {
            return '加工';
        } elseif ($entity->nyuka_yotei_row_id) {
            return '産直';
        } else {
            return '本部';
        }
    }

    private function kenpinLocationCd($entity)
    {
        /** 2021-10-09 各倉庫で検品するため、もとのロケーションCDのままで返すよう変更
        if (!empty($entity->mochikaeri_yotei_row)) {
            return $entity->mochikaeri_yotei_row->location_cd;
        } elseif (!empty($entity->nyuka_yotei_row)) {
            return $entity->nyuka_yotei_row->location_cd;
        } else {
            return $this->LocationsService->getHonbuLocationCd($entity->center_id);
        }
        * コメントアウトここまで　*/
        return $entity->from_location_cd;
    }

    /**
     * 入荷済みかどうか
     * @param $entity
     * @return bool
     */
    private function nyukazumiFlag($entity)
    {
        if (
            // 持帰り入荷予定
            $entity->has('mochikaeri_yotei_row')
        ) {
            return $entity->mochikaeri_yotei_row->has('nyuka_rows') &&
                count($entity->mochikaeri_yotei_row->nyuka_rows) > 0 &&
                $entity->mochikaeri_yotei_row->nyuka_rows[0]->checked_flg;
        } elseif (
            // 入荷予定
            $entity->has('nyuka_yotei_row')
        ) {
            return $entity->nyuka_yotei_row->has('nyuka_rows') &&
                count($entity->nyuka_yotei_row->nyuka_rows) > 0 &&
                $entity->nyuka_yotei_row->nyuka_rows[0]->checked_flg;
        } elseif ($entity->tana_row_id) {
            return true;
        } else {
            return false;
        }
    }

    public function collectIndex2()
    {
        /* 出荷指示を基に検品リストを取得する */
//        $params = $this->SyukkaShiziRows->filterParams($this->getRequest()->query);
        $params = $this->getRequest()->getQueryParams();
        $rows = $this->fetchTable('SyukkaShiziRows')
            ->find('search', ['search' => $params])
            ->find('mochikaeriKenpin')
            ->toArray();

        // 取得したデータは出荷指示(t_syukka_shizi_rows)と持帰り実績(t_mochikaeri_rows)が紐づいた
        // データなので、持ち帰り実績レコードのデータとして整形しなおす
        $rows = array_map(function ($entity) {
            $hacchu_quantity = $entity->nyuka_yotei_row ? $entity->nyuka_yotei_row->quantity : '';
            if ($entity->mochikaeri_row) {
                // 出荷レコードがすでに生成されている場合はそのデータ
                $row = $entity->mochikaeri_row->toArray();
                $row['hacchu_quantity'] = $hacchu_quantity;
                //				// 店舗への出荷指示数量は数量が変わっている可能性があるのでセットしなおす
                //				$row['total'] = $entity->allocations[0]->kenpin_total;
            } else {
                // 持帰り実績レコードが生成されてない場合は出荷指示データを元にする
                $row = [
                    'id' => null,
                    'center_id' => $entity->center_id,
                    'hacchu_no' => $entity->hacchu_no,
                    'hacchu_date' => $entity->hacchu_date,
                    'hacchu_seq_no' => $entity->hacchu_seq_no,
                    'syukka_date' => $entity->syukka_date,
                    'product_cd' => $entity->product_cd,
                    'irisuu' => $entity->irisuu,
                    'origin_id' => $entity->origin_id,
                    'vendor_cd' => $entity->vendor_cd,
                    'from_location_cd' => $entity->from_location_cd,
                    'nyuka_date' => $entity->nyuka_date,
                    'delivery_id' => $entity->delivery_id,
                    'total' => $entity->total,
                    'quantity' => $entity->total,
                    'collect_flg' => 0, // 検品フラグ
                    'syukka_shizi_row_id' => $entity->id,
                    'hacchu_quantity' => $hacchu_quantity,
                ];
            }
            // 商品、ベンダー、産地のマスタをセット
            $row['product'] = $entity->product ? $entity->product->toArray() : ['name' => ''];
            $row['vendor'] = $entity->vendor ? $entity->vendor->toArray() : ['name' => ''];
            $row['origin'] = $entity->origin ? $entity->origin->toArray() : ['name' => ''];
            $row['from_location'] = $entity->from_location->toArray();
            return $row;
        }, $rows);

        $this->set('rows', $rows);
        $this->viewBuilder()->setOption('serialize', ['rows']);
    }

    public function collectSave()
    {
        $this->getRequest()->allowMethod(['POST', 'PUT']);

        $data = $this->getRequest()->getData();

        // 出荷指示側の産地を取得してセット
        $syukkaShiziRowEntity = $this->fetchTable('SyukkaShiziRows')->get($data['syukka_shizi_row_id']);
        if ($syukkaShiziRowEntity) {
            $data['origin_id'] = $syukkaShiziRowEntity->origin_id;
        }

        $syukkaRowsTable = $this->fetchTable('SyukkaRows');
        if (!$data['id']) {
            $entity = $syukkaRowsTable->newEntity($data, ['associated' => []]);
        } else {
            $entity = $syukkaRowsTable->get($data['id'], ['contain' => ['Products', 'Vendors', 'Origins']]);
            $entity = $syukkaRowsTable->patchEntity($entity, $data, ['associated' => []]);
        }

        $result = true;

        if (!$syukkaRowsTable->save($entity)) {
            $this->log('検品保存エラー', 'error');
            $this->log(var_export($entity->getErrors(), true), 'error');
            $result  = false;
        }

//        $this->set('row', $entity->toArray());
//        $this->set('result', $result);
        $this->set([
            'row' => $entity,
            'result' => $result
        ]);
        $this->set('_serialize', ['result', 'row']);
    }

    /**
     * 持ち帰り検品保存処理 iPad版
     */
    public function collectSave2(): void
    {
        $this->getRequest()->allowMethod(['POST', 'PUT']);

        $data = $this->getRequest()->getData();

        $mochikaeriRowsTable = $this->fetchTable('MochikaeriRows');
        if (empty($data['id'])) {
            $entity = $mochikaeriRowsTable->newEntity($data, ['associated' => []]);
        } else {
            $entity = $mochikaeriRowsTable->get($data['id'], ['contain' => ['Products', 'Vendors', 'Origins']]);
            $entity = $mochikaeriRowsTable->patchEntity($entity, $data, ['associated' => []]);
        }

        $result = true;

        if (!$mochikaeriRowsTable->save($entity)) {
            $this->log('検品保存エラー', 'error');
            $this->log(var_export($entity->getErrors(), true), 'error');
            $result  = false;
        }

        $this->set([
            'row' => $entity,
            'result' => $result
        ]);
        $this->viewBuilder()->setOption('serialize', ['row', 'result']);
    }

    /**
     * 〇表印刷CSVの出力
     *
     * センター集品表/〇表印刷より、〇表印刷ボタン押下時に呼ばれる。
     * POSTで渡される対象ID(複数)の出荷指示レコードを〇表印刷する。
     * @throws \Exception
     */
    public function print1(): void
    {
        $this->request->allowMethod('post');

        $this->loadComponent('Csv');
//        $path = Configure::read('SeikaSystem.print.path.out04');

        $idArray = $this->request->getData('id');
        $centerId = $this->request->getData('center_id');
        $locationCd = $this->request->getData('location_cd');
        $printerId = $this->request->getData('printer_id');

        // 印刷データ取得
        $entities = $this->fetchTable('SyukkaShiziRows')->find()
            ->where([
                $this->fetchTable('SyukkaShiziRows')->aliasField('id') . ' IN' => $idArray
            ])
            ->contain([
                'Deliveries',
                'Products',
                'Vendors',
                'Origins',
                'Allocations' => function (Query $q) {
                    return $q
                        ->matching('Locations', function (Query $q) {
                            return $q->where([
                                'or' => [
                                    [
                                        'Locations.type' => LocationsTable::LOCATION_TYPE_TENPO
                                    ],
                                    [
                                        'Locations.type' => LocationsTable::LOCATION_TYPE_SOUKO,
                                        'Locations.no >' => 2,
                                        //                                            'Locations.disable_flg' => 0
                                    ]
                                ]
                            ]);
                        })
                        ->order('Locations.no');
                },
                'Allocations.Locations'
            ])
            ->order('SyukkaShiziRows.print_row_no')
            ->toArray();

        // 店舗取得
        $storeLocations = $this->LocationsService->getStoreLocations($entities[0]->center_id);
        // 倉庫取得
        $soukoLocations = $this->LocationsService->getSoukoLocations($entities[0]->center_id);
        $soukoLocations = array_filter($soukoLocations, function ($location) {
            return $location->no > 2;   // 加工所（1:本部,2:市場を除いている）だけを抽出
        });

        $mergedLocations = array_merge($storeLocations, $soukoLocations);
        $maruhyouCsv = new MaruhyouCsv($mergedLocations);

        $csvData = $maruhyouCsv->csvData($entities);

//        $printPath = new Component\Lib\PrintPath\PrintPath($entities[0]->center_id);
        if ($printerId) {
            $printPath = PrintPath::createFromPrintId($printerId);
        } else {
            $printPath = PrintPath::create($centerId, $locationCd);
        }
        $path = $printPath->getMaruhyouPrintPath();

        if ($csvData) {
            $this->Csv->output($csvData, $path . DS . time() . '.csv');

            // 印刷済みの出荷指示レコードのprint_flgを立てる
            $this->fetchTable('SyukkaShiziRows')->printedAll($idArray);

            $this->set('result', true);
            $this->viewBuilder()->setOption('serialize', ['result']);
        } else {
            $this->set('result', false);
            $this->set('message', '印刷対象レコードが見つかりませんでした');
            $this->viewBuilder()->setOption('serialize', ['result', 'message']);
        }
    }

    /**
     * 荷出表（個別集品表）の印刷CSV出力
     *
     * センター集品表/〇表印刷画面より、荷出表ボタン押下時に実行される
     * CSVは印刷CSV用フォルダのout05ディレクトリに出力される
     * 印刷実行時に、出荷便ごとの行番号を出荷指示レコードにセットする
     * @throws \Exception
     */
    public function print2(): void
    {
//        $params = $this->SyukkaShiziRows->filterParams($this->request->getData());
        $params = $this->getRequest()->getData();

        $query = $this->fetchTable('SyukkaShiziRows')->find();

        $entities = $query
            ->find('search', ['search' => $params])
            ->enableAutoFields(true)
            ->select([
//                'SyukkaShiziRows__type' => $query->expr()->addCase(
//                    [$query->expr()->add(['SyukkaShiziRows.hacchu_no IS' => null])],
//                    ['1', '2'],
//                    ['string']
//                )
                'SyukkaShiziRows__type' => $query->expr()
                    ->case()
                    ->when($query->expr()->add(['SyukkaShiziRows.hacchu_no IS' => null]))
                    ->then(1)
                    ->else(2)
            ])
            ->where(['SyukkaShiziRows.delivery_id <>' => 0])
            ->contain([
                'Products',
                'Vendors',
                'Origins',
                'Allocations' => function (Query $q) {
                    // 店舗の割り当て分のみを取得
                    return $q->matching('Locations', function (Query $q) {
                        return $q->where(['Locations.type' => LocationsTable::LOCATION_TYPE_TENPO]);
                    });
                }
            ])
            ->order([
                /*
                'SyukkaShiziRows.from_location_cd' => 'asc',
                'SyukkaShiziRows.delivery_id' => 'asc',
                'SyukkaShiziRows.id' => 'asc',
*/
                'SyukkaShiziRows.from_location_cd' => 'ASC',
                'SyukkaShiziRows__type' => 'ASC',    // 在庫、予定順,
                'SyukkaShiziRows.vendor_cd' => 'ASC',
                'SyukkaShiziRows.delivery_id' => 'ASC',
                'SyukkaShiziRows.product_cd' => 'ASC',
                'SyukkaShiziRows.irisuu' => 'ASC',
                'SyukkaShiziRows.origin_id' => 'ASC'
            ]);

        // CSVレコード生成
        // この処理の際にエンティティに印刷行番号がセットされている
        $csvData = $this->_toKobetsuSyuhinCsvData($entities);

        // CSV出力
        $this->loadComponent('Csv');

//        $path = Configure::read('SeikaSystem.print.path.out05');
//        $printPath = new PrintPath($params['center_id']);
        $printPath = PrintPath::create($params['center_id']);
        $path = $printPath->getNidashihyouPrintPath();
        $this->Csv->output($csvData, $path . DS . time() . '.csv');

        // 印刷行番号を保存
        foreach ($entities as $entity) {
            $this->fetchTable('SyukkaShiziRows')->save($entity);
        }

        $this->set('result', true);
        $this->viewBuilder()->setOption('serialize', ['result']);
    }

    /**
     * @return void
     * @throws \Exception
     */
    public function apiNidashihyo(): void
    {
        $params = $this->getRequest()->getData();

        $query = $this->fetchTable('SyukkaShiziRows')
            ->find();
        $entities = $query->find('search', ['search' => $params])
            ->enableAutoFields(true)
            ->select([
//                'SyukkaShiziRows__type' => $query->expr()->addCase(
//                    [$query->expr()->add(['SyukkaShiziRows.hacchu_no IS' => null])],
//                    ['1', '2'],
//                    ['string']
//                )
                'SyukkaShiziRows__type' => $query->expr()
                    ->case()
                    ->when($query->expr()->add(['SyukkaShiziRows.hacchu_no IS' => null]))
                    ->then(1)
                    ->else(2)
            ])
            ->where(['SyukkaShiziRows.delivery_id <>' => 0])
            ->contain([
                'Products',
                'Vendors',
                'Origins',
                'Allocations' => function (Query $q) {
                    // 店舗の割り当て分のみを取得
                    return $q->matching('Locations', function (Query $q) {
                        return $q->where(['Locations.type' => LocationsTable::LOCATION_TYPE_TENPO]);
                    });
                }
            ])
            ->order([
                'SyukkaShiziRows.from_location_cd' => 'ASC',
                'SyukkaShiziRows__type' => 'ASC',    // 在庫、予定順,
                'SyukkaShiziRows.vendor_cd' => 'ASC',
                'SyukkaShiziRows.delivery_id' => 'ASC',
                'SyukkaShiziRows.product_cd' => 'ASC',
                'SyukkaShiziRows.irisuu' => 'ASC',
                'SyukkaShiziRows.origin_id' => 'ASC'
            ]);

        // CSVレコード生成
        // この処理の際にエンティティに印刷行番号がセットされている
        $csvData = $this->_toKobetsuSyuhinCsvData($entities);

        // CSV出力
        $this->loadComponent('Csv');

//        $path = Configure::read('SeikaSystem.print.path.out05');
//        $printPath = new PrintPath($params['center_id']);
        $printPath = PrintPath::create($params['center_id']);
        $path = $printPath->getNidashihyouPrintPath();
        $this->Csv->output($csvData, $path . DS . time() . '.csv');

        // 印刷行番号を保存
        foreach ($entities as $entity) {
            $this->fetchTable('SyukkaShiziRows')->save($entity);
        }

        $this->set('result', true);
        $this->viewBuilder()->setOption('serialize', ['result']);
    }


    /**
     * @param $entities
     * @return array
     */
    private function _toKobetsuSyuhinCsvData($entities): array
    {
        $csvData[] = [
            '便',
            '出荷日',
            'No',
            '在庫区分',
            'ベンダー名',
            '商品名',
            '産地',
            '入数',
            '出荷数',
            '備考'
        ];

        // 2018-10-26 リフト出荷指示の番号順と同じになるように番号付け変更
        //        $prevEntity = null;
        $no = 1;
        /**
         * @var  int $i
         * @var  SyukkaShiziRow $entity
         */
        foreach ($entities as $i => $entity) {
            //            if (! $prevEntity || $prevEntity->delivery_id !== $entity->delivery_id) {
            //                $no = 1;
            //            }
            $total = $this->_total($entity->allocations);
            if ($total) {
                $csvData[] = [
                    $entity->delivery_id - 1,
                    //                    $entity->delivery_id,
                    $entity->syukka_date->i18nFormat('yyyyMMdd'),
                    //                    $no,
                    $no,
                    //                    $this->_getZaikoKubun($entity),
                    $entity->zaikoKubunName(),
                    $entity->vendor ? $entity->vendor->name : '',
                    $entity->product ? $entity->product->name : '',
                    $entity->has('origin') ? $entity->origin->name : '',
                    $entity->irisuu,
                    $total,
                    $entity->nyuka_date->i18nFormat('yyyyMMdd'),
                ];
                // 印刷行番号をセット
                $entity->print_row_no = $no;
                $no++;
            }
            //
            //            $prevEntity = $entity;
        }

        return $csvData;
    }

    /*
    private function _getZaikoKubun($entity)
    {
        // ロケーションコードが本部か市場か加工所か
        $locationNo = substr($entity->from_location_cd, -1);

        // 本部か加工所から
        if ($locationNo == 1 || $locationNo == 3) {
            // 発注日情報を持っていれば産直 違うなら本部在庫
            if ($entity->hacchu_date && $entity->hacchu_seq_no) {
                return "産地直送";
            } else {
                return "本部在庫";
            }
        }
        // 市場から
        elseif ($locationNo == 2) {
            return "市場持帰";
        }

        return "";
    }
*/
    /**
     * @param $allocations
     * @return int
     */
    private function _total($allocations): int
    {
        $total = 0;
        foreach ($allocations as $allocation) {
            $total += $allocation->quantity;
        }

        return $total;
    }

    /**
     * 個別集品表店舗別の印刷CSV出力
     */
    public function print3(): void
    {
        $params = $this->getRequest()->getData();

        $mapper = function ($entity, $key, $mapReduce) {
            $locationNo = $entity->location->no;
            $mapReduce->emitIntermediate($entity, $locationNo);
        };

        $reducer = function ($entities, $locationNo, $mapReduce) {
            $mapReduce->emit($entities, $locationNo);
        };

        $entities = $this->fetchTable('SyukkaShiziRows')
            ->Allocations
            ->find('syuhinByStore', $params)
            ->mapReduce($mapper, $reducer);

        $this->_printKobetsuSyuhinByStoreCsv($entities, $params['center_id']);

        $this->set('result', true);
        $this->viewBuilder()->setOption('serialize', ['result']);
    }

    /**
     * @param $entities
     * @param $centerId
     * @return void
     * @throws \Exception
     */
    private function _printKobetsuSyuhinByStoreCsv($entities, $centerId): void
    {
        $this->loadComponent('Csv');

//        $path = Configure::read('SeikaSystem.print.path.out06');
//        $printPath = new Component\Lib\PrintPath\PrintPath($centerId);
        $printPath = PrintPath::create($centerId);
        $path = $printPath->getSyuhinhyouPrintPath();

        foreach ($entities as $locationNo => $entitiesGroupByNo) {

            $prevBin = null;
            $prevKubun = null;
            $syukka_date = "";

            $csvdata = [
                [
                    '便',
                    '出荷日',
                    '店舗ID',
                    '店舗名',
                    '店舗備考',
                    'No',
                    '在庫区分',
                    'ベンダー名',
                    '商品名',
                    '産地',
                    '入数',
                    '出荷数',
                    '備考'
                ]
            ];

            foreach ($entitiesGroupByNo as $entity) {

                $bin = $entity->syukka_shizi_row->delivery_id - 1;
                //                $bin = $entity->syukka_shizi_row->delivery_id;
                //                $zaikoKubun = $this->_getZaikoKubun($entity->syukka_shizi_row);
                $zaikoKubun = $entity->syukka_shizi_row->zaikoKubunName();
                $syukka_date = $entity->syukka_shizi_row->syukka_date->i18nFormat('yyyyMMdd');
                $nyuka_date = $entity->syukka_shizi_row->nyuka_date->i18nFormat('yyyyMMdd');

                if ($bin !== $prevBin || $prevKubun !== $zaikoKubun) {
                    $no = 1;
                }

                $csvdata[] = [
                    $bin,
                    $syukka_date,
                    $entity->location->no,
                    $entity->location->name,
                    '',
                    $no++,
                    $zaikoKubun,
                    $entity->syukka_shizi_row->vendor->name ?? '',
                    $entity->syukka_shizi_row->product->name ?? '',
                    $entity->syukka_shizi_row->origin ? $entity->syukka_shizi_row->origin->name : '',
                    $entity->syukka_shizi_row->irisuu,
                    $entity->quantity,
                    $nyuka_date
                ];

                $prevBin = $bin;
                $prevKubun = $zaikoKubun;
            }

            $csvFileName = $locationNo . $syukka_date . time() . '.csv';
            $this->Csv->output($csvdata, $path . DS . $csvFileName);
        }
    }

    /**
     * 持帰り伝票印刷CSV出力
     *
     * @throws \Exception
     */
    public function print4(): void
    {
        $this->getRequest()->allowMethod('post');

//        $params = $this->SyukkaShiziRows->filterParams($this->getRequest()->getData());
        $params = $this->getRequest()->getData();

        $syukkaShiziEntities = $this->fetchTable('SyukkaShiziRows')
            ->find('search', ['search' => $params])
            ->contain([
                'Products',
                'Vendors',
                'Origins',
                'Allocations' => ['Locations'],
                'MochikaeriYoteiRows',
            ]);
//            ->all();

        $csvData = [
            [
                '出荷日',
                'No',
                'ベンダー名',
                '商品名',
                '産地',
                '入数',
                '総集品数',
                '出荷数',
                '出荷便',
                '原料区分',
                '集品後在庫',
                '伝票Noバーコード',
            ]
        ];

        foreach ($syukkaShiziEntities as $i => $entity) {
            // 店舗への出荷
            $syukkaAllocations = array_filter($entity->allocations, function ($allocation) {
                return $allocation->location->type === LocationsTable::LOCATION_TYPE_TENPO;
            });

            // 出荷数
            $syukkaNum = array_reduce($syukkaAllocations, function ($carry, $allocation) {
                return $carry + $allocation->quantity;
            });

            $csvData[] = [
                $entity->syukka_date->i18nFormat('yyyyMMdd'),
                $i + 1,
                $entity->vendor->name,
                $entity->product->name,
                $entity->origin ? $entity->origin->name : '',
                $entity->irisuu,
                '', // 総集品数
                $syukkaNum,
                //                $entity->delivery_id - 1,
                $entity->delivery_id,
                '', // 原料区分
                '', // 集品後在庫,
                $entity->mochikaeri_yotei_row->hacchu_no,
            ];
        }

//        $path = Configure::read('SeikaSystem.print.path.out07');
//        $printPath = new Component\Lib\PrintPath\PrintPath($params['center_id']);
        $printPath = PrintPath::create($params['center_id']);
        $path = $printPath->getMochikaeriDenpyouPrintPath();
        $csvFileName = time() . '.csv';

        $this->loadComponent('Csv');
        $this->Csv->output($csvData, $path . DS . $csvFileName);

        $this->set('result', true);
        $this->viewBuilder()->setOption('serialize', ['result']);
    }

    /**
     * 店舗別入荷予定表CSV出力
     *
     * @throws \Exception
     */
    public function print5(): void
    {
        $params = $this->getRequest()->getData();

        $mapper = function ($entity, $key, $mapReduce) {
            $locationNo = $entity->location->no;
            $mapReduce->emitIntermediate($entity, $locationNo);
        };

        $reducer = function ($entities, $locationNo, $mapReduce) {
            $mapReduce->emit($entities, $locationNo);
        };

        $entities = $this->fetchTable('SyukkaShiziAllocations')
            ->find('syuhinByStore', $params)
            ->mapReduce($mapper, $reducer);

        $this->_printNyukaYoteiByStoreCsv($entities, $params['center_id']);

        $this->set('result', true);
        $this->viewBuilder()->setOption('serialize', ['result']);
    }

    /**
     * @param $entities
     * @param $centerId
     * @return void
     * @throws \Exception
     */
    private function _printNyukaYoteiByStoreCsv($entities, $centerId): void
    {
        $this->loadComponent('Csv');

//        $path = Configure::read('SeikaSystem.print.path.out08');
//        $printPath = new PrintPath($centerId);
        $printPath = PrintPath::create($centerId);
        $path = $printPath->getMisebetsuNyukaJouhouPrintPath();

        $csvData = [
            [
                '便',
                '出荷日',
                '店舗ID',
                '店舗名',
                'No',
                '産地',
                '商品名',
                '入数',
                'C/S数',
            ]
        ];

        foreach ($entities as $locationNo => $entitiesGroupByNo) {

            $prevBin = null;
            //            $prevKubun = null;
            $syukka_date = "";

            foreach ($entitiesGroupByNo as $entity) {

                //                $bin = $entity->syukka_shizi_row->delivery_id - 1;
                $bin = $entity->syukka_shizi_row->delivery_id;
                $syukka_date = $entity->syukka_shizi_row->syukka_date->i18nFormat('yyyyMMdd');

                if ($bin !== $prevBin) {
                    $no = 1;
                }

                $csvData[] = [
                    $bin,
                    $syukka_date,
                    $entity->location->no,
                    $entity->location->name,
                    $no++,
                    $entity->syukka_shizi_row->origin ? $entity->syukka_shizi_row->origin->name : '',
                    $entity->syukka_shizi_row->product->name,
                    $entity->syukka_shizi_row->irisuu,
                    $entity->quantity,
                ];

                $prevBin = $bin;
            }
        }

        $csvFileName = /*$locationNo .*/ $syukka_date . time() . '.csv';
        $this->Csv->output($csvData, $path . DS . $csvFileName);
    }

    /**
     * @return void
     * @throws \Exception
     */
    public function importFromCsv(): void
    {
        $this->getRequest()->allowMethod('post');

        $file = $this->getRequest()->getData('csvfile');

        $centerId = $this->getRequest()->getData('center_id');

        $result = false;

        $message = '';

        try {

            if ($file['error'] === UPLOAD_ERR_OK) {

                $this->loadComponent('Furiwake');

                $result = $this->Furiwake->importFuriwakeDataCSV($centerId, $file['tmp_name']);

                if (!$result) {
                    foreach ($this->Furiwake->getErrors() as $error) {
                        $message .= "{$error['rowNo']}行目: " . $error['message'] . PHP_EOL;
                    }
                }
            } else {

                $message = '振分ファイルのアップロードが失敗しました';
            }
        } catch (AppSaveErrorException $e) {
            $this->log($e->getMessage(), 'error');
            $this->log($e->errors(), 'error');
            throw $e;
        } catch (\Cake\Core\Exception\CakeException $e) {
            $message = $e->getMessage();
        }

        $this->set([
            //            'records' => $rows,
            'result' => $result,
            'message' => $message,
        ]);
        $this->viewBuilder()->setOption('serialize', ['result', 'message']);
    }

    //    private function furiwakeCsvToArray($centerId, $array)
    //    {
    //        $csvRows = [];
    //
    //        $honbuCd = '';
    //
    //        $offset = 10;
    //
    //        foreach($array as $row) {
    //            $data = [
    //                'center_id'         => $centerId,
    //                'hacchu_no'         => null,
    //                'hacchu_date'       => null,
    //                'hacchu_seq_no'     => null,
    //                'syukka_date'       => Date::createFromFormat('yyMMdd', $row[5])->format('yyyy-MM-dd'),
    //                'staff_id'          => $this->Auth->user('id'),
    //                'product_cd'        => $row[1],
    //                'irisuu'            => $row[6],
    //                'origin_id'         => $row[110],
    //                'vendor_cd'         => '',
    //                'from_location_cd'  => $honbuCd,
    //                'nyuka_date'        => '',
    //                'delivery_id'       => $row[0] + 1,
    //                'total'             => '',
    //                'print_flg'         => 0,
    //                'collect_flg'       => 0,
    //                'allocations'       => [],
    //            ];
    //
    //            for($i = 0; $i < 50; $i++) {
    //                $index = $offset + $i;
    //                if (isset($row[$index]) && !empty($row[$index])) {
    //                    $no = $row[$index];
    //
    //                    $locationCd = sprintf("%d%03d%03d", LocationsTable::LOCATION_TYPE_TENPO, $centerId, $no);
    //                    $quantity = !empty($row[$index + 50]) ? $row[$index + 50] : null;
    //
    //                    $allocation = [
    //                        'location_cd' => $locationCd,
    //                        'quantity'    => $quantity,
    //                    ];
    //
    //                    $data['allocations'][] = $allocation;
    //                }
    //            }
    //
    //            $csvRows[] = $data;
    //        }
    //
    //
    //
    //    }

//    public function importTest()
//    {
//        $this->loadComponent('ImportService');
//
//        $this->ImportService->importEarlyData(1);
//
//        echo "<p>終了</p>";
//        exit;
//    }

    /**
     * リフト出荷指示伝票印刷CSV出力
     * @throws \Exception
     */
    public function print12(): void
    {
        $this->getRequest()->allowMethod('post');

        $params = $this->getRequest()->getData();

        $syukkaShiziRowEntities = $this->fetchTable('SyukkaShiziRows')
            ->find('search', ['search' => $params])
            ->contain([
                'Products',
                'Origins',
                'Vendors',
                'Allocations' => function ($q) {
                    return $q->matching('Locations', function ($q) {
                        return $q->where(['Locations.type' => LocationsTable::LOCATION_TYPE_TENPO]);
                    });
                },
                'NyukaYoteiRows',
                'MochikaeriYoteiRows',
            ]);
//            ->toArray();

        $csvData = [
            [
                '出荷日',
                'No',
                'ベンダー名',
                '商品名',
                '産地',
                '入数',
                '総集品数',
                '出荷数',
                '出荷便',
                '原料区分',
                '集品後在庫',
                '伝票Noバーコード',
            ]
        ];

        foreach ($syukkaShiziRowEntities as $i => $entity) {
            //            // 店舗への出荷
            //            $syukkaAllocations = array_filter($entity->allocations, function($allocation) {
            //                return $allocation->location->type === LocationsTable::LOCATION_TYPE_TENPO;
            //            });

            // 出荷数
            $syukkaNum = array_reduce($entity->allocations, function ($carry, $allocation) {
                return $carry + $allocation->quantity;
            });

            //            $hacchuNo = '';
            //            if ($entity->nyuka_yotei_row) {
            //                $hacchuNo = $entity->nyuka_yotei_row->hacchu_no;
            //            } elseif ($entity->mochikaeri_yotei_row) {
            //                $hacchuNo = $entity->mochikaeri_yotei_row->hacchu_no;
            //            }


            $csvData[] = [
                $entity->syukka_date->i18nFormat('yyyyMMdd'),
                $i + 1,
                $entity->vendor->name,
                $entity->product->name,
                $entity->origin ? $entity->origin->name : '',
                $entity->irisuu,
                '', // 総集品数
                $syukkaNum,
                $entity->delivery_id,
                '', // 原料区分
                '', // 集品後在庫,
                //                $hacchuNo,
                '', // 伝票Noバーコード
            ];
        }

//        $path = Configure::read('SeikaSystem.print.path.out12');
        $printPath = PrintPath::create($params['center_id']);
        $path = $printPath->getLiftSyukkaShiziPrintPath();
//        Log::info('path='.$path);
        $csvFileName = time() . '.csv';

        $this->loadComponent('Csv');
        $this->Csv->output($csvData, $path . DS . $csvFileName);

        $this->set('result', true);
        $this->viewBuilder()->setOption('serialize', ['result']);
    }

    /**
     * @return void
     * @throws \Exception
     */
    public function export(): void
    {
        $this->loadComponent('SyukkaShiziService');
        $centerId = $this->getRequest()->getData('center_id');
        $syukkaDate = $this->getRequest()->getData('syukka_date');
        $staffId = $this->getRequest()->getData('staff_id');

        $this->SyukkaShiziService->exportData($centerId, $syukkaDate, $staffId);
    }

    /**
     * 旧バイヤー出荷指示インポート
     * @return void
     * @throws \Exception
     */
    public function loadExcelData(): void
    {
        $this->getRequest()->allowMethod(['POST']);

        $this->loadComponent('SyukkaShiziService');

        $centerId = $this->getRequest()->getData('center_id');
        $excelFile = $this->getRequest()->getData('file');

        if (!$excelFile) {
            throw new Exception('インポートファイルが指定されていません', 500);
        }

        $importData = $this->SyukkaShiziService->loadExcelData($centerId, $excelFile->getStream()->getMetadata('uri'));

        $this->set('rows', $importData);
        $this->viewBuilder()->setOption('serialize', ['rows']);
    }

    /**
     * @return void
     * @throws \Exception
     */
    public function updateOriginAndIrisuu(): void
    {
        $this->getRequest()->allowMethod(['POST']);

        $this->loadComponent('SyukkaShiziSyncUpdate');

        try {
            $this->SyukkaShiziSyncUpdate->updateNyukaYoteiRow($this->getRequest()->getData());
            $this->set('result', true);
            $this->viewBuilder()->setOption('serialize', ['result']);
        } catch (\Exception $e) {
            $this->log($e->getMessage(), 'error');
            $this->set('result', false);
            $this->set('message', $e->getMessage());
            $this->viewBuilder()->setOption('serialize', ['result', 'message']);
        }
    }

    /**
     * @return void
     */
    public function deleteRows(): void
    {
        $this->getRequest()->allowMethod(['POST']);

        $removeRows = $this->getRequest()->getData();

        foreach ($removeRows as $removeRow) {
            $id = $removeRow['id'];

            $entity = $this->fetchTable('SyukkaShiziRows')->get($id, ['contain' => false]);
            if ($entity) {
                $this->fetchTable('SyukkaShiziRows')->delete($entity);
            }
        }

        $this->set('result', true);
        $this->viewBuilder()->setOption('serialize', ['result']);
    }
}
