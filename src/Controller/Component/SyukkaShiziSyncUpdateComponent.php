<?php

/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/09/15
 * Time: 18:58
 */

namespace App\Controller\Component;

use App\Exception\AppSaveErrorException;
use App\Model\Table\NyukaYoteiRowsTable;
use Cake\Controller\Component;
use Cake\Datasource\ConnectionManager;
use Cake\Datasource\ResultSetInterface;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;

class SyukkaShiziSyncUpdateComponent extends Component
{
    /**
     * 出荷指示とそれに紐づく入荷予定の産地と入数を更新する
     * @param $postData
     */
    public function updateNyukaYoteiRow($postData)
    {
        $NyukaYoteiRowsTable = TableRegistry::getTableLocator()->get('NyukaYoteiRows');
        $SyukkaShiziRowsTable = TableRegistry::getTableLocator()->get('SyukkaShiziRows');

        //        $updateData = [
        //            'origin_id' => $postData['new_origin_id'],
        //            'irisuu' => $postData['new_irisuu'],
        //            'quantity' => $postData['quantity'],
        //        ];
        // $updateData = $this->_updateData($postData);

        $connection = ConnectionManager::get('default');
        $connection->begin();

        try {
            $conditions = $this->nyukaYoteiParameters($postData);
            // $entities = $NyukaYoteiRowsTable->find()->where($conditions)->all();
            // $this->updateEntities($NyukaYoteiRowsTable, $entities, $updateData);

            // $conditions = $this->syukkaShiziParameters($postData);
            // $entities = $SyukkaShiziRowsTable->find()->where($conditions)->all();
            // $this->updateEntities($SyukkaShiziRowsTable, $entities, $updateData);

            $entity = $NyukaYoteiRowsTable->find()->where($conditions)->first();

            if (!$entity) {
                throw new \Exception('入荷予定のレコードが他から変更されています。');
            }

            // 入荷予定レコードの産地・入数・数量を更新
            $entity = $NyukaYoteiRowsTable->patchEntity($entity, [
                'origin_id' => $postData['origin_id'],
                'irisuu' => $postData['irisuu'],
                'quantity' => $postData['quantity']
            ]);

            if (!$NyukaYoteiRowsTable->save($entity)) {
                throw new AppSaveErrorException('入荷予定レコードの更新でエラーが発生しました');
            }

            // 該当の入荷予定に紐づいている出荷指示レコードの産地・入数を更新
            $entities = $SyukkaShiziRowsTable
                ->find()
                ->where([
                    'nyuka_yotei_row_id' => $postData['nyuka_yotei_row_id']
                ])
                ->all();

            foreach ($entities as $entity) {
                $entity = $SyukkaShiziRowsTable->patchEntity($entity, [
                    'origin_id' => $postData['origin_id'],
                    'irisuu' => $postData['irisuu'],
                ]);
                if (!$SyukkaShiziRowsTable->save($entity)) {
                    throw new AppSaveErrorException('出荷指示レコードの更新でエラーが発生しました');
                }
            }

            $connection->commit();
        } catch (\Exception $e) {
            $this->log($e->getMessage(), 'error');
            $connection->rollback();
            throw $e;
        }

        return true;
    }


    private function _updateData(array $postData)
    {
        // 変更のあるフィールドのみの変更データ配列を生成する
        $updateData = [];
        foreach (['origin_id', 'irisuu', 'quantity'] as $field) {
            $newField = 'new_' . $field;
            if ($postData[$field] !== $postData[$newField]) {
                $updateData[$field] = $postData[$newField];
            }
        }
        return $updateData;
    }

    private function updateEntities(Table $table, ResultSetInterface $entities, array $updateData)
    {
        if ($entities->count() > 1 && isset($updateData['quantity'])) {
            // 入荷予定が複数の行に分かれる場合
            foreach ($entities as $i => $entity) {
                // 最初の行だけ更新して残りの行は削除する（同一商品であるので数量を1行に集約する）
                if ($i === 0) {
                    $entity = $table->patchEntity($entity, $updateData);
                    if (!$table->save($entity)) {
                        throw new AppSaveErrorException('入荷予定レコードの更新でエラーが発生しました');
                    }
                } else {
                    if (get_class($table) === NyukaYoteiRowsTable::class) {
                        $table->delete($entity);
                    }
                }
            }
        } else {
            foreach ($entities as $entity) {
                $entity = $table->patchEntity($entity, $updateData);
                if (!$table->save($entity)) {
                    throw new AppSaveErrorException('産地・入数変更エラー', $entity->errors());
                }
            }
        }
    }

    private function nyukaYoteiParameters(array $postData)
    {
        /** 2020/08/20 入荷予定行の抽出を単純にIDから行うよう修正       
        $params = [
            'center_id' => $postData['center_id'],
            'location_cd' => $postData['from_location_cd'],
            'hacchu_no' => $postData['hacchu_no'],
            'product_cd' => $postData['product_cd'],
//          'origin_id IS' => $postData['origin_id'],
            'irisuu' => $postData['irisuu'],
            'nyuka_yotei_date' => $postData['nyuka_yotei_date'],
        ];

        if (empty($postData['origin_id'])) {
            $params[] = '(origin_id IS NULL OR origin_id=0)';
        } else {
            $params['origin_id'] = $postData['origin_id'];
        }
         */
        $params = [
            'id' => $postData['nyuka_yotei_row_id'],
            'modified' => $postData['nyuka_yotei_row_modified']
        ];

        return $params;
    }

    private function syukkaShiziParameters(array $postData)
    {
        $params = [
            'syukka_date' => $postData['syukka_date'],
            'center_id' => $postData['center_id'],
            'from_location_cd' => $postData['from_location_cd'],
            'hacchu_no' => $postData['hacchu_no'],
            'product_cd' => $postData['product_cd'],
            //          'origin_id IS' => $postData['origin_id'],
            'irisuu' => $postData['irisuu'],
            'nyuka_date' => $postData['nyuka_yotei_date'],
        ];


        if (is_null($postData['origin_id'])) {
            $params[] = '(origin_id IS NULL OR origin_id=0)';
        } else {
            $params['origin_id'] = $postData['origin_id'];
        }

        return $params;
    }
}
