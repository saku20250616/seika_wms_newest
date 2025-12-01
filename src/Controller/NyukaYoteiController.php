<?php

namespace App\Controller;

use App\Exception\AppSaveErrorException;
use Cake\Datasource\EntityInterface;
use Cake\Event\Event;
use Cake\Event\EventManager;
use Cake\I18n\FrozenDate;
use Cake\Log\Log;
use Cake\ORM\Locator\LocatorAwareTrait;

/**
 * NyukaYotei Controller
 *
 * @property \App\Controller\Component\ExcelComponent|null $Excel
 */
class NyukaYoteiController extends AppController
{
    use LocatorAwareTrait;

    /**
     * initialize
     *
     * @return void
     * @throws \Exception
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('CheckArea', [
            'action' => ['form', 'kenpin2']
        ]);
        $this->loadComponent('Masters', [
            'action' => ['input', 'form']
        ]);
    }

    /**
     * 入荷予定(ReFax入力)
     *
     * @return void
     */
    public function form(): void
    {
        $staffs = $this->fetchTable('Staffs')
            ->find()
            ->select(['id', 'name']);

        $this->set([
            'staffs' => $staffs,
            'login_user' => $this->CurrentUser->getUser()
        ]);
//        $this->set('staffs', $staffs);
//        $this->set('login_user', $this->Auth->user());

        if ($this->CurrentUser->isVendor()) {
//            $vendorCd = $this->Auth->user('profile.vendor_cd');
            $vendorCd = $this->CurrentUser->getVendorCd();

            $vendor = $this->fetchTable('Vendors')
                ->find()
                ->where(['cd' => $vendorCd])
                ->firstOrFail();

//            $centerId = $this->Auth->user('profile.center_id');
            $centerId = $this->CurrentUser->getCenterId();
            $center = $this->fetchTable('Centers')
                ->find()
                ->where(['id' => $centerId])
                ->firstOrFail();

//            $staffs = $this->NyukaYoteiRows->Staffs
//                ->find()
//                ->select(['id', 'name'])
////                ->where(['staff_kbn' => STAFF_KBN_VENDOR])
//                ->all();

            $this->set(compact('center', 'vendor', 'staffs'));
            $this->render('form2');
        } else {
            $this->render('form1');
        }
    }

//    public function rows()
//    {
//    }

    /**
     * 入荷予定行レコードのJSON出力
     *
     * @return void
     */
    public function index(): void
    {
        $params = $this->getRequest()->getQueryParams();

        if (!$this->CurrentUser->isAdmin()) {
            $params['staff_id'] = $this->CurrentUser->getUser('id');
        }

        // 未発行のレコードを取得
        $subQuery = $this->fetchTable('NyukaRows')
            ->find()
            ->select(['id'])
            ->where(function ($exp, $q) {
                return $exp->equalFields('NyukaYoteiRows.id', 'NyukaRows.nyuka_yotei_row_id');
            })
            ->where(['NyukaRows.checked_flg' => true]);
        $rows = $this->fetchTable('NyukaYoteiRows')
            ->find('search', ['search' => $params])
            ->where(function ($exp, $q) use ($subQuery) {
                return $exp->notExists($subQuery);
            })
            ->contain([
                'Centers',
                'Vendors',
                'Origins',
                'Products',
                'Staffs',
                'NyukaYoteiUchiwakeRows',
            ])
//          ->where(['syukka_shizi_row_id' => 0]) //  持ち帰り指示分は含めない
            ->order([
                'vendor_cd',
                'hacchu_no',
                'row_no'
            ])
            ->map(function (EntityInterface $row) {
               return $row->set('quantity', (int)$row->get('quantity'));
            });

        $this->set(compact('rows'));
        $this->set('_serialize', ['rows']);
    }

    /**
     * 入荷予定行レコードのJSON出力
     */
    public function index2()
    {
//        $params = $this->NyukaYoteiRows->filterParams($this->request->query);
        $params = $this->request->getQueryParams();

//        $rows = $this->NyukaYoteiRows->find('search', $params)
//            ->contain([
//                'Vendors',
//                'Origins',
//                'Products',
//                'Staffs',
//                'NyukaYoteiUchiwakeRows',
//                'NyukaRows' => [
//                    'fields' => ['NyukaRows.id', 'NyukaRows.nyuka_yotei_row_id', 'NyukaRows.origin_id','NyukaRows.irisuu', 'NyukaRows.quantity'],
//                    'Origins' => ['fields' => ['Origins.name']]
//                ],
//            ])
//            ->order([
//                'vendor_cd',
//                'hacchu_no',
//                'row_no'
//            ])
//            ->all();

        $rows = $this->_getNyukaYoteiRowsWithNyukaRows($params);

        $this->set(compact('rows'));
        $this->set('_serialize', ['rows']);
    }

    /**
     * 検索条件に応じた入荷予定レコード取得
     * @param $params
     * @return \Cake\Datasource\ResultSetInterface
     */
    private function _getNyukaYoteiRowsWithNyukaRows($params)
    {
        return $this->NyukaYoteiRows->find('search', ['search' => $params])
            ->contain([
                'Vendors',
                'Origins',
                'Products',
                'Staffs',
                'NyukaYoteiUchiwakeRows',
                'NyukaRows' => [
                    'fields' => ['NyukaRows.id', 'NyukaRows.nyuka_yotei_row_id', 'NyukaRows.origin_id', 'NyukaRows.irisuu', 'NyukaRows.quantity'],
                    'Origins' => ['fields' => ['Origins.name']]
                ],
            ])
            ->where(['NyukaYoteiRows.nyuka_yotei_date IS NOT NULL'])
            ->order([
                'NyukaYoteiRows.vendor_cd',
                'NyukaYoteiRows.hacchu_no',
                'NyukaYoteiRows.row_no'
            ])
            ->all();
    }

    /**
     * 保存処理
     * @return void
     * @throws \Exception
     */
    public function save(): void
    {
        $this->getRequest()->allowMethod(['post']);

        // 入荷先倉庫の自動判定のためLocationJudgeビヘイビアを組み込む
        $nyukaYoteiRowsTable = $this->fetchTable('NyukaYoteiRows');
        $nyukaYoteiRowsTable->behaviors()->load('LocationJudge');

        // 入荷予定更新後に、紐づいた出荷指示の入数、産地を更新
        $SyukkaShiziRowsTable = $this->fetchTable('SyukkaShiziRows');
        $nyukaYoteiRowsTable->getEventManager()
            ->on('Model.afterSave', function ($event, $entity, $options) use ($SyukkaShiziRowsTable) {
                if ($entity->isNew()) return;

                $syukkaShiziRows = $SyukkaShiziRowsTable
                    ->find()
                    ->where(['nyuka_yotei_row_id' => $entity->id]);
//                    ->all();

                foreach ($syukkaShiziRows as $sRow) {
                    /** @var EntityInterface $sRow */
                    $sRow = $SyukkaShiziRowsTable->patchEntity($sRow, [
                        'origin_id' => $entity->origin_id,
                        'irisuu' => $entity->irisuu
                    ]);

                    if (!$SyukkaShiziRowsTable->save($sRow)) {
                        throw new AppSaveErrorException('入荷予定と紐づいた出荷指示の変更に失敗しました', $sRow->getErrors());
                    }
                }
            });
        // 未検品の発注レコードの入荷レコードの産地入数を変更する
        $nyukaRowsTable = $this->fetchTable('NyukaRows');
        $nyukaYoteiRowsTable->getEventManager()
            ->on('Model.afterSave', function ($event, $entity, $options) use ($nyukaRowsTable) {

                if ($entity->isNew()) return;

                $nyukaRows = $nyukaRowsTable->find()
                    ->where([
                        'nyuka_yotei_row_id' => $entity->id,
                        'checked_flg' => 0
                    ])
                    ->all();
                foreach ($nyukaRows as $nyukaRow) {
                    $nyukaRow = $nyukaRowsTable->patchEntity($nyukaRow, [
                        'origin_id' => $entity->origin_id,
                        'irisuu' => $entity->irisuu,
                        'quantity' => $entity->quantity
                    ]);
                    if ($nyukaRowsTable->save($nyukaRow) === false) {
                        throw new AppSaveErrorException('入荷予定と紐づけて未検品入荷レコードの更新に失敗しました', $nyukaRow->getErrors());
                    }
                }
            });

        $rows = $this->getRequest()->getData();
        $result = false;

        try {
            $resultRows = $nyukaYoteiRowsTable->getConnection()->transactional(function () use ($nyukaYoteiRowsTable, $rows) {

                $array = [];
//                $staffId = $this->Auth->user('id');
                $staffId = $this->CurrentUser->getUser('id');

                foreach ($rows as $data) {
                    $entity = $nyukaYoteiRowsTable->saveWithUchiwakeRowsOrDelete($data, $staffId);

                    if ($entity) {
                        $array[] = $entity;
                    }
                }

                return $array;
            });

            $result = true;

        } catch (AppSaveErrorException $e) {

            $this->log($e->errors(), 'error');
            throw $e;

        } catch (\Cake\Core\Exception\CakeException $e) {

            $this->log($e->getMessage(), 'error');
            $resultRows = [];

        }

        $this->set([
            'result' => $result,
            'rows' => $resultRows,
        ]);

        $this->set('_serialize', ['result', 'rows']);
    }

    /**
     * @return void
     */
    public function print09(): void
    {
        $this->getRequest()->allowMethod('post');

//        $query = $this->request->getData();
//
//        $params = $this->NyukaYoteiRows->filterParams($query);

        $params = $this->request->getData();

        if (!$this->CurrentUser->isAdmin()) {
//            $params['search']['staff_id'] = $this->CurrentUser->getUser('id');
            $params['staff_id'] = $this->CurrentUser->getUser('id');
        }

        // 未発行のレコードを取得
        $entities = $this->fetchTable('NyukaYoteiRows')
            ->find('search', ['search' => $params])
            ->contain([
                'Vendors',
                'Origins',
                'Products',
                'Staffs',
                'NyukaYoteiUchiwakeRows',
            ])
            ->distinct()
            ->innerJoinWith('NyukaYoteiUchiwakeRows')
//            ->where(['syukka_shizi_row_id' => 0]) //  持ち帰り指示分は含めない
            ->order([
                'vendor_cd',
                'hacchu_no',
                'row_no'
            ])
            ->all();

//        $date = new Date($params['nyuka_yotei_date_from']);
        $date = new FrozenDate($params['nyuka_yotei_date_from']);
        $file = $date->format('Ymd') . time() . '.csv';

        // 市場内集品移動表印刷イベントディスパッチ
        $event = new Event('Print.out09', null, [
            'center_id' => $params['center_id'],
            'file' => $file,
            'nyukaYoteiRows' => $entities,
        ]);

        EventManager::instance()->dispatch($event);

        $this->set('result', true);
        $this->set('row_count', $entities->count());
        $this->set('_serialize', ['result']);
    }

    public function row($id)
    {
        $row = $this->NyukaYoteiRows->get($id, ['contain' => ['NyukaYoteiUchiwakeRows']]);
        $this->set('row', $row);
        $this->set('_serialize', ['row']);
    }

    /**
     * @return void
     * @throws \Exception
     */
    public function downloadExcel(): void
    {
        $this->loadComponent('Excel');

        $params = $this->getRequest()->getQueryParams();

        $nyukaYoteiRows = $this->fetchTable('NyukaYoteiRows')
            ->find('search', ['search' => $params])
            ->contain([
                'Centers',
                'Vendors',
                'Origins',
                'Products',
                'Staffs',
                'NyukaYoteiUchiwakeRows',
                'NyukaRows' => [
                    'fields' => [
                        'NyukaRows.id',
                        'NyukaRows.nyuka_yotei_row_id',
                        'NyukaRows.nyuka_date',
                        'NyukaRows.origin_id',
                        'NyukaRows.irisuu',
                        'NyukaRows.quantity'
                    ],
                    'Origins' => ['fields' => ['Origins.name']]
                ],
            ])
            ->where(['NyukaYoteiRows.nyuka_yotei_date IS NOT NULL'])
            ->join([
                'table' => 't_nouhin_rows',
                'alias' => 'NouhinRows',
                'type' => 'LEFT',
                'conditions' => [
                    'NyukaYoteiRows.center_id=NouhinRows.center_id',
                    'NyukaYoteiRows.vendor_cd=NouhinRows.vendor_cd',
                    'NyukaYoteiRows.product_cd=NouhinRows.product_cd',
                    'NyukaYoteiRows.origin_id=NouhinRows.origin_id',
                    'NyukaYoteiRows.irisuu=NouhinRows.irisuu'
                ]
            ])
            ->order([
                'NyukaYoteiRows.vendor_cd',
                'NyukaYoteiRows.hacchu_no',
                'NyukaYoteiRows.row_no'
            ]);
//            ->all();

        $outputData = [
            [
                'センター名',
                '発注書NO',
                '受注日',
                '入荷予定日',
                '入荷日',
                '商品CD',
                '商品名',
                '産地',
                '入数',
                '等級',
                'サイズ',
                '数量',
                '単価',
                '備考コメント'
            ]
        ];

        foreach ($nyukaYoteiRows as $nyukaYoteiRow) {
            $_nyukaRow = null;

            if ($nyukaYoteiRow->has('nyuka_rows') &&
                count($nyukaYoteiRow->nyuka_rows)) {
                $_nyukaRow = $nyukaYoteiRow->nyuka_rows[0];
            }

            $_unitPrice = $nyukaYoteiRow->has('nouhin_row') ? $nyukaYoteiRow->nouhin_row->unit_price : '';
            if ($_nyukaRow) {
                $_originName = $_nyukaRow->origin->name;
                $_irisuu = $_nyukaRow->irisuu;
            } else {
                $_originName = $nyukaYoteiRow->has('origin') ? $nyukaYoteiRow->origin->name : '';
                $_irisuu = $nyukaYoteiRow->irisuu;
            }


            $_tmp = [
                $nyukaYoteiRow->center->name,
                preg_replace('/^(\d{4})(\d{8})(\d{2})$/', '$1-$2-$3', $nyukaYoteiRow->hacchu_no),
                $nyukaYoteiRow->hacchu_date ? $nyukaYoteiRow->hacchu_date->i18nFormat('yyyy/MM/dd') : '',
                $nyukaYoteiRow->nyuka_yotei_date ? $nyukaYoteiRow->nyuka_yotei_date->i18nFormat('yyyy/MM/dd') : '',
                $_nyukaRow ? $_nyukaRow->nyuka_date->i18nFormat('yyyy/MM/dd') : '',
                $nyukaYoteiRow->product_cd,
                $nyukaYoteiRow->product->name,
                $_originName,
                $_irisuu
            ];

            if ($nyukaYoteiRow->has('nyuka_yotei_uchiwake_rows') &&
                count($nyukaYoteiRow->nyuka_yotei_uchiwake_rows)) {
                foreach ($nyukaYoteiRow->nyuka_yotei_uchiwake_rows as $uchiwakeRow) {
                    $outputData[] = array_merge(
                        $_tmp,
                        [
                            $uchiwakeRow->grade,
                            $uchiwakeRow->size,
                            $uchiwakeRow->quantity,
                            $uchiwakeRow->unit_price,
                            $nyukaYoteiRow->note
                        ]);
                }
            } else {
                $outputData[] = array_merge($_tmp, ['', '', '',
                    $_nyukaRow ? $_nyukaRow->quantity : '',
                    $_unitPrice,
                    $nyukaYoteiRow->note
                ]);
            }
        }

        $this->Excel->export($outputData, 'download.xlsx');
    }
}
