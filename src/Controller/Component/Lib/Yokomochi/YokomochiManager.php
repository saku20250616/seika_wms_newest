<?php

namespace App\Controller\Component\Lib\Yokomochi;

use App\Model\Entity\SyukkaShiziAllocation;
use Cake\Datasource\EntityInterface;
use Cake\I18n\FrozenDate;
use Cake\Log\Log;
use Cake\ORM\TableRegistry;

class YokomochiManager
{
    /**
     * @var array|EntityInterface
     */
    private $syukkaShiziRow;

    public function __construct($syukkaShiziRow)
    {
        $syukkaShiziRowsTable = TableRegistry::getTableLocator()->get('SyukkaShiziRows');
        $this->syukkaShiziRow = $syukkaShiziRowsTable->loadInto(
            $syukkaShiziRow,
            ['Allocations.Locations', 'FromLocations']
        );
    }

//    /**
//     * 横持ち入荷予定生成処理
//     */
//    public function makeNyukaYoteiRow()
//    {
////        $syukkaShiziRowsTable = TableRegistry::getTableLocator()->get('SyukkaShiziRows');
//        $nyukaYoteiRowsTable = TableRegistry::getTableLocator()->get('NyukaYoteiRows');
//        $locationsTable = TableRegistry::getTableLocator()->get('Locations');
//
//
//        foreach($this->syukkaShiziRow->allocations as $allocation) {
//            // 振分数量の指示がある中で横持ちのものならば
//            if ($allocation->quantity > 0 && $this->isYokomochi($allocation)) {
//                // 横持ち配送先のロケーション
//                $sendToLocation = $locationsTable->find()
//                    ->where(['cd' => $allocation->location->yokomochi_location_cd])
//                    ->firstOrFail();
//
//                $hacchuNo = $this->makeHacchushoNo();
//                $nyukaYoteiRowEntity = $nyukaYoteiRowsTable->newEntity([
//                    'hacchu_no' => $hacchuNo,
//                    'center_id' => $sendToLocation->center_id,
//                    'vendor_cd' => $this->syukkaShiziRow->from_location->yokomochi_vendor_cd,
//                    'hacchu_date' => $this->syukkaShiziRow->syukka_date,
//                    'seq_no' => 1,
//                    'row_no' => $nyukaYoteiRowsTable->getNewRowNo($sendToLocation->center_id, $hacchuNo),
//                    'nyuka_yotei_date' => $this->syukkaShiziRow->syukka_date,
//                    'location_cd' => $sendToLocation->cd,
//                    'product_cd' => $this->syukkaShiziRow->product_cd,
//                    'origin_id' => $this->syukkaShiziRow->origin_id,
//                    'irisuu' => $this->syukkaShiziRow->irisuu,
//                    'genryo_flg' => 0,
//                    'binshitei_flg' => 0,
//                    'quantity' => $allocation->quantity,
//                    'syukka_shizi_row_id' => null,
//                    'yokomochi_syukka_shizi_row_id' => $this->syukkaShiziRow->id,
//                    'note' => '',
//                ]);
//
//                if ($nyukaYoteiRowsTable->save($nyukaYoteiRowEntity) === false) {
//                    Log::error('横持ち入荷予定レコードの保存でエラーが発生しました。');
//                    Log::error($nyukaYoteiRowEntity->getErrors());
//                }
//            }
//        }
//    }

    /**
     * 横持ち入荷予定作成or更新（すでに生成済みの出荷指示の変更時の処理）
     * @throws \Exception
     */
    public function updateNyukaYoteiRow()
    {
        $nyukaYoteiRowsTable = TableRegistry::getTableLocator()->get('NyukaYoteiRows');
        $locationsTable = TableRegistry::getTableLocator()->get('Locations');

        // 出荷便が中止の場合
        if ((int)$this->syukkaShiziRow->delivery_id === 0) {
            $nyukaYoteiRowsTable->query()
                ->delete()
                ->where(['yokomochi_syukka_shizi_row_id' => $this->syukkaShiziRow->id])
                ->execute();
            // 処理終了
            return;
        }

        // この出荷指示を元にたてられた横持ち入荷予定を取得しておく
        $yokomochiNyukaYoteiRows = $this->getYokomochiNyukaYoteiRowsQuery()->all();

        $updatedYokomochiNyukaYoteiRowIds = [];

        foreach($this->syukkaShiziRow->allocations as $allocation) {
            if ($this->isYokomochi($allocation) === false) continue;

            $yokomochiNyukaYoteiRow = $yokomochiNyukaYoteiRows
                ->firstMatch([
//                    'vendor_cd' => $this->syukkaShiziRow->from_location->yokomochi_vendor_cd,
                    'vendor_cd' => $allocation->location->yokomochi_vendor_cd,
                    'location_cd' => $allocation->location->yokomochi_location_cd
                ]);

            if (!$yokomochiNyukaYoteiRow) {
                // 新規に横持入荷予定作成する

                $sendToLocation = $locationsTable->find()
                    ->where(['cd' => $allocation->location->yokomochi_location_cd])
                    ->firstOrFail();

                // 発注番号生成
                $hacchuNo = $this->makeHacchushoNo($allocation);
                $rowNo = $nyukaYoteiRowsTable->getNewRowNo($sendToLocation->center_id, $hacchuNo);

                $yokomochiNyukaYoteiRow = $nyukaYoteiRowsTable->newEntity([
                        'hacchu_no' => $hacchuNo,
                        'center_id' => $sendToLocation->center_id,
                        'vendor_cd' => $allocation->location->yokomochi_vendor_cd,
                        'hacchu_date' => $this->syukkaShiziRow->syukka_date,
                        'seq_no' => 1,
                        'row_no' => $rowNo,
                        'nyuka_yotei_date' => $this->makeNyukaYoteiDate($sendToLocation->center_id),
                        'location_cd' => $sendToLocation->cd,
                        'product_cd' => $this->syukkaShiziRow->product_cd,
                        'origin_id' => $this->syukkaShiziRow->origin_id,
                        'irisuu' => $this->syukkaShiziRow->irisuu,
                        'genryo_flg' => 0,
                        'binshitei_flg' => 0,
                        'quantity' => $allocation->quantity,
                        'syukka_shizi_row_id' => null,
                        'yokomochi_syukka_shizi_row_id' => $this->syukkaShiziRow->id,
                        'origin_vendor_cd' => $this->syukkaShiziRow->vendor_cd,
                        'note' => '',
                        'staff_id' => $this->syukkaShiziRow->staff_id,
                ]);
            } else {
                // 未入荷の場合だけ、産地・入数・数量を更新
                if ($this->isNyukazumi($yokomochiNyukaYoteiRow) === false) {
                    // すでに作成済みの横持ち入荷予定を更新
                    $yokomochiNyukaYoteiRow = $nyukaYoteiRowsTable->patchEntity($yokomochiNyukaYoteiRow, [
                        'product_cd' => $this->syukkaShiziRow->product_cd,
                        'origin_id' => $this->syukkaShiziRow->origin_id,
                        'irisuu' => $this->syukkaShiziRow->irisuu,
                        'quantity' => $allocation->quantity,
                    ]);
                }

                // 横持ち入荷予定IDの配列リストから、ここで処理した横持ち入荷予定のIDを除外しておく
                $updatedYokomochiNyukaYoteiRowIds[] = $yokomochiNyukaYoteiRow->id;
            }

            if ($nyukaYoteiRowsTable->save($yokomochiNyukaYoteiRow) === false) {
                Log::error(var_export($yokomochiNyukaYoteiRow->getErrors(), true));
                Log::error(var_export($yokomochiNyukaYoteiRow->toArray(), true));
                throw new \Exception('横持入荷予定レコードの保存でエラーが発生しました。');
            }
        }

        // 不要な横持ち入荷予定レコードを削除(生成済みの横持ち入荷予定のなかで、今回の更新に含まれなかったものを削除）
        $deleteYokomochiNyukaYoteiRowsIds = array_values(array_diff(
            $yokomochiNyukaYoteiRows->extract('id')->toList(),
            $updatedYokomochiNyukaYoteiRowIds
        ));
        if ($deleteYokomochiNyukaYoteiRowsIds) {
            $nyukaYoteiRowsTable
                ->deleteAll(['id IN' => $deleteYokomochiNyukaYoteiRowsIds]);
        }
    }

    private function getYokomochiNyukaYoteiRowsQuery()
    {
        return TableRegistry::getTableLocator()
            ->get('NyukaYoteiRows')
            ->find()
            ->contain(['NyukaRows'])
            ->where([
                'yokomochi_syukka_shizi_row_id' => $this->syukkaShiziRow->id,
            ]);
    }

    /**
     * 出荷指示レコードが持つ指定の横持ち配送先ロケーションレコードを取得
     * @param $targetLocationCd
     * @return mixed|null
     */
    private function getTargetAllocation($targetLocationCd)
    {
        foreach($this->syukkaShiziRow->allocations as $allocation) {
            if ($allocation->location_cd === $targetLocationCd) {
                return $allocation;
            }
        }
        return null;
    }

    /**
     * 横持ちの振分か判定
     * @param SyukkaShiziAllocation $allocation
     * @return bool
     */
    private function isYokomochi($allocation)
    {
        return $allocation->location->yokomochi_location_cd !== null;
    }

    /**
     * 発注書NOを生成
     * @param $allocation
     * @return string
     */
    private function makeHacchushoNo($allocation)
    {
        // ベンダーCD + 日付 + '01'で発注書NO生成
        return sprintf('%04d%08d%02d',
//            $this->syukkaShiziRow->from_location->yokomochi_vendor_cd,
            $allocation->location->yokomochi_vendor_cd,
            date('Ymd', strtotime($this->syukkaShiziRow->syukka_date)),
            1
        );
    }

    /**
     * 入荷予定日生成
     * @param int $sendToCenterId 配送先センターID
     * @return mixed|string
     */
    private function makeNyukaYoteiDate($sendToCenterId)
    {
        //　センター間移動の場合は出荷日の翌日が入荷予定日
        if ($this->syukkaShiziRow->center_id !== $sendToCenterId) {
            return FrozenDate::parse($this->syukkaShiziRow->syukka_date)
                ->addDay(1)
                ->format('Y-m-d');
        }
        // センター内移動の場合は当日が入荷予定日
        return $this->syukkaShiziRow->syukka_date;
    }

    /**
     * 入荷予定の商品が入荷済みであるか？
     * @param EntityInterface $yokomochiNyukaYoteiRow
     * @return bool
     */
    private function isNyukazumi(EntityInterface $yokomochiNyukaYoteiRow):bool
    {
        if ($yokomochiNyukaYoteiRow->has('nyuka_rows')) {
            foreach((array)$yokomochiNyukaYoteiRow->nyuka_rows as $nyukaRow) {
               if ($nyukaRow->checked_flg) return true;
            }
        }
        return false;
    }
}