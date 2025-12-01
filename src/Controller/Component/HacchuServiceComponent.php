<?php

namespace App\Controller\Component;

use App\Exception\AppSaveErrorException;
use Cake\Controller\Component;
use Cake\Controller\ComponentRegistry;
use Cake\Core\Exception\Exception;
use Cake\Event\Event;
use Cake\Event\EventManager;
use Cake\Log\Log;
use Cake\ORM\TableRegistry;

/**
 * Class HacchuServiceComponent
 * @package App\Controller\Component
 * @property \App\Model\Table\HacchuRowsTable $HacchuRows
 * @property \App\Model\Table\NyukaYoteiRowsTable $NyukaYoteiRows
 * @property \App\Model\Table\SyukkaShiziRowsTable $SyukkaShiziRows
 */
class HacchuServiceComponent extends Component
{
    public $components = [
        'LocationsService',
    ];

    /**
     * Default configuration.
     *
     * @var array
     */
    protected $_defaultConfig = [];

//    public function __construct()
//    {
////        $this->Hacchu = TableRegistry::getTableLocator()->get('Hacchu');
////        $this->NyukaYotei = TableRegistry::getTableLocator()->get('NyukaYotei');
//
//
//        $this->HacchuRows = TableRegistry::getTableLocator()->get('HacchuRows');
//        $this->NyukaYoteiRows = TableRegistry::getTableLocator()->get('NyukaYoteiRows');
//        $this->NyukaYoteiRows->behaviors()->load('LocationJudge');
////        $this->NyukaYotei->NyukaYoteiRows->behaviors()->load('LocationJudge');
//    }

    public function __construct(ComponentRegistry $registry, array $config = [])
    {
        parent::__construct($registry, $config);
        $this->HacchuRows = TableRegistry::getTableLocator()->get('HacchuRows');

        $this->NyukaYoteiRows = TableRegistry::getTableLocator()->get('NyukaYoteiRows');
        $this->NyukaYoteiRows->behaviors()->load('LocationJudge');

        $this->SyukkaShiziRows = TableRegistry::getTableLocator()->get('SyukkaShiziRows');
    }

    /**
     * @param int $centerId
     * @param string $hacchuDate
     * @return \Cake\Datasource\ResultSetInterface
     */
    private function getUncommitRows($centerId, $hacchuDate)
    {
        // 指定の発注日でまだ発注書発行されていないレコードを取得
        return $this->HacchuRows
            ->find()
            ->contain(['Products', 'Vendors', 'Origins', 'SyukkaShiziRows'])
            ->where([
                $this->HacchuRows->aliasField('center_id') => $centerId,
                $this->HacchuRows->aliasField('hacchu_date') => $hacchuDate,
                $this->HacchuRows->aliasField('commit_flg') => 0
            ])
            ->order([
                $this->HacchuRows->aliasField('vendor_cd'),
                $this->HacchuRows->aliasField('id')]
            )
            ->all();
    }

    /**
     * 発注行レコードをベンダー別に分ける
     * @param array $entities 発注レコードの配列
     * @return array
     */
    private function divideHacchuRowsByVendor($entities)
    {
        $set = [];

        foreach ($entities as $entity) {

            $hacchuDate = $entity->hacchu_date->i18nFormat('yyyy-MM-dd');

            $set[$entity->vendor_cd][$hacchuDate][] = $entity;

        }

        return $set;
    }


    /**
     * 発注書発行（t_hacchuレコードを生成し、t_hacchu_rowsレコードの採番とコミットフラグを付ける)
     * @param int $centerId センターID
     * @param mixed $locationCd 発注倉庫
     * @param string $hacchuDate 発注日
     * @return array
     * @throws \Exception
     */
    public function commitAll($centerId, $locationCd, $hacchuDate)
    {
        // トランザクション処理開始
        try {
            $ret = $this->HacchuRows->getConnection()->transactional(function () use ($locationCd, $centerId, $hacchuDate) {

                $results = [];

                $rows = $this->getUncommitRows($centerId, $hacchuDate);
                $divideHacchuRows = $this->divideHacchuRowsByVendor($rows);

                $rows = null;

                // ベンダー、発注日で分けられた発注行レコードをループ処理する
                foreach ($divideHacchuRows as $vendorCd => $array1) {
                    foreach ($array1 as $hacchuDate => $hacchuRowEntities) {

                        $centerId = $hacchuRowEntities[0]->center_id;

                        $hacchuNo = $this->NyukaYoteiRows->getNewHacchuNo($centerId, $vendorCd, $hacchuDate);

                        // 発注行レコードの更新
                        foreach($hacchuRowEntities as $i => &$hacchuRow) {
                            $data = [
                                'hacchu_no' => $hacchuNo,
                                'center_id' => $hacchuRow->center_id,
                                'vendor_cd' => $hacchuRow->vendor_cd,
                                'hacchu_date' => $hacchuRow->hacchu_date,
                                'seq_no' => (int)substr($hacchuNo, -2),
                                'row_no' => $i + 1,
                                'nyuka_yotei_date' => $hacchuRow->nyuka_yotei_date,
                                'product_cd' => $hacchuRow->product_cd,
                                'origin_id' => $hacchuRow->origin_id,
                                'irisuu' => $hacchuRow->irisuu,
                                'genryo_flg' => $hacchuRow->genryo_flg,
                                'binshitei_flg' => $hacchuRow->binshitei_flg,
                                'quantity' => $hacchuRow->quantity,
                                'note' => $hacchuRow->note,
                                'staff_id' => $hacchuRow->staff_id,
                                'commit_flg' => 0,
                            ];

                            /* 2021-09-10 イレギュラー処理 発注先倉庫が福岡中間加工所の場合のみ配送先を事前にセット */
                            if ((string)$locationCd === '1401004') {
                                $data['location_cd'] = $locationCd;
                            }

                            $nyukaYoteiRow = $this->NyukaYoteiRows->newEntity($data);

                            if (! $this->NyukaYoteiRows->save($nyukaYoteiRow)) {
                                Log::write('error', $nyukaYoteiRow->getErrors());
                                throw new AppSaveErrorException('入荷予定レコード生成エラー');
                            }

                            $hacchuRow = $this->HacchuRows->patchEntity($hacchuRow, [
                                'seq_no' => (int)substr($hacchuNo, -2),
                                'row_no' => $i + 1,
                                'commit_flg' => true,
                                // 2021-12-08 入荷予定レコードと紐づける
                                'nyuka_yotei_row_id' => $nyukaYoteiRow->id,
                            ]);

                            if (! $this->HacchuRows->save($hacchuRow)) {
                                Log::write('error', $hacchuRow->getErrors());
                                throw new AppSaveErrorException('発注レコード保存エラー');
                            }

                            // 対象の発注レコードが出荷指示のほうから生成されていた場合
                            $syukkaShiziRow = $this->SyukkaShiziRows->find()
                                ->contain(false)
                                ->where(['hacchu_row_id' => $hacchuRow->id])
                                ->first();

                            if ($syukkaShiziRow) {

                                // 市場経由の場合は
                                if ($this->LocationsService->isIchiba($nyukaYoteiRow->location_cd, $nyukaYoteiRow->center_id)) {
                                    // 持帰入荷予定レコード生成
                                    $syukkaShiziRow->from_location_cd = $nyukaYoteiRow->location_cd;
                                    $mochikaeriRow = $this->NyukaYoteiRows->saveMochikaeriYoteiRow($syukkaShiziRow);
                                }

                                // 出荷指示から発注レコードが生成されていた場合、入荷予定と発注書
                                $this->SyukkaShiziRows->updateAll(
                                    [
                                        'hacchu_no'               => $nyukaYoteiRow->hacchu_no,
                                        'hacchu_date'             => $nyukaYoteiRow->hacchu_date,
                                        'nyuka_yotei_row_id'      => $nyukaYoteiRow->id,
                                        'mochikaeri_yotei_row_id' => !empty($mochikaeriRow) ? $mochikaeriRow->id : null,
                                        'from_location_cd'        => $nyukaYoteiRow->location_cd,
                                    ],
                                    ['hacchu_row_id'      => $hacchuRow->id]
                                );
                            }
                        }

                        $results[$hacchuNo] = $this->NyukaYoteiRows->find()
                            ->where(['hacchu_no' => $hacchuNo])
                            ->contain(['Vendors', 'Products', 'Origins'])
                            ->order(['NyukaYoteiRows.row_no', 'NyukaYoteiRows.id'])
                            ->all();

                        // 発注書作成イベントディスパッチ
                        $event = new Event('Print.out01', null, [
                            'centerId' => $centerId,
                            'hacchuNo' => $hacchuNo,
                            'nyukaYoteiRows' => $results[$hacchuNo],
                        ]);

                        EventManager::instance()->dispatch($event);
                    }
                }

                return $results;
            });

            return $ret;

        } catch (\Cake\Core\Exception\CakeException $e) {
            $this->log($e->getMessage(), 'error');
            throw $e;
        }
    }

}
