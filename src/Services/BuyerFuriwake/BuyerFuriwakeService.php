<?php

namespace App\Services\BuyerFuriwake;

use App\Event\Yokomochi\YokomochiListener;
use App\Exception\AppSaveErrorException;
use Cake\Controller\Controller;
use Cake\Datasource\EntityInterface;
use Cake\Log\LogTrait;
use Cake\ORM\Locator\LocatorAwareTrait;

/**
 * バイヤー出荷指示サービス
 */
class BuyerFuriwakeService
{
    use LocatorAwareTrait;
    use LogTrait;

    /**
     * @var \Cake\ORM\Table
     */
    private $syukkaShiziRowsTable;
    /**
     * @var \Cake\ORM\Table
     */
    private $nyukaYoteiRowsTable;
    /**
     * @var Controller
     */
    private $controller;
    /**
     * @var array
     */
    private $_eventListener;

    public function __construct(Controller $controller)
    {
        $this->controller = $controller;
        $this->syukkaShiziRowsTable = $this->fetchTable('SyukkaShiziRows');
        $this->nyukaYoteiRowsTable = $this->fetchTable('NyukaYoteiRows');
    }

    /**
     * 担当者振分入力での出荷指示保存処理
     * @param array $requestData
     * @return array
     * @throws AppSaveErrorException
     */
    public function saveSyukkaShiziRows(array $requestData): array
    {
        // 出荷指示レコード生成後のイベント処理をアタッチ
        $this->_attachEvents();

        // 出荷指示レコードの保存
        foreach ($requestData as $data) {
            // 出荷指示エンティティを作成
            $syukkaShiziRowEntity = $this->_makeSyukkaShiziRowEntity($data);
            // 出荷指示レコード保存
            $saveResult = $this->syukkaShiziRowsTable
                ->save($syukkaShiziRowEntity, [
                    'atomic' => false
                ]);
//            $this->log($syukkaShiziRowEntity, 'debug');
            // エラー時例外を出力
            if ($saveResult === false) {
                throw new AppSaveErrorException('担当者振分入力の保存に失敗しました',
                    $syukkaShiziRowEntity->getErrors());
            }
            $results[] = $syukkaShiziRowEntity->toArray();
        }

        $this->_detachEvents();

        return $results ?? [];
    }




    /**
     * 出荷指示レコードの保存後に、持帰り入荷予定と横持入荷予定の
     * 生成処理が実行されるようイベントをアタッチ
     * @return void
     */
    private function _attachEvents()
    {
        $this->syukkaShiziRowsTable
            ->getEventManager()
            ->on('Model.afterSave', [$this->nyukaYoteiRowsTable, 'callbackSaveMochikaeriYoteiRow']);

        $eventListener = [new YokomochiListener(), 'createYokomochiNyukaYoteiRows'];

        $this->syukkaShiziRowsTable
            ->getEventManager()
            ->on('Model.afterSave', $eventListener);

        $this->_eventListener = $eventListener;
    }

    private function _detachEvents()
    {
        $this->syukkaShiziRowsTable
            ->getEventManager()
            ->off('Model.afterSave', [$this->nyukaYoteiRowsTable, 'callbackSaveMochikaeriYoteiRow']);

        $this->syukkaShiziRowsTable
            ->getEventManager()
            ->off('Model.afterSave', $this->_eventListener);

        $this->_eventListener = null;
    }

    /**
     * リクエストから送られた出荷指示データの整形
     * @param array $data
     * @return void
     */
    private function _fixData(array &$data)
    {
        if (empty($data['id'])) {
//            $data['staff_id'] = $this->controller->Auth->user('id');
            $data['staff_id'] = $this->controller->CurrentUser->getUser('id');
        }

        // 産地IDが未入力の場合は、0をセット
        if (isset($data['origin_id'])) {
            $data['origin_id'] = $data['origin_id'] ?: 0;
        }

        // 未保存(idがない)かつ、数量が0以下の振分データを除外
        if (isset($data['allocations']) && is_array($data['allocations'])) {
            $data['allocations'] = array_filter($data['allocations'], function ($alloc) {
                return isset($alloc['id']) || $alloc['quantity'] > 0;
            });
        }
    }

    /**
     * @param array $data
     * @return \Cake\Datasource\EntityInterface
     */
    private function _makeSyukkaShiziRowEntity(array $data): EntityInterface
    {
        // データ整形
        $this->_fixData($data);

        if (empty($data['id'])) {
            // 出荷指示レコードが存在してない場合は新規作成
            return  $this->syukkaShiziRowsTable
                ->newEntity($data, [
                    'associated' => ['Allocations']
                ]);
        } else {
            // 既に出荷指示レコードが存在する場合は更新
            $syukkaShiziRowEntity = $this->syukkaShiziRowsTable
                ->get($data['id'], [
                    'contain' => ['Allocations']
                ]);
            return $this->syukkaShiziRowsTable
                ->patchEntity($syukkaShiziRowEntity, $data, [
                    'associated' => ['Allocations']
                ]);
        }
    }

    /**
     * 産地・入数・数量の変更
     * @param array $data
     * @return void
     */
    public function updateNyukaYoteiRows(array $data)
    {
        foreach($data as $row) {
            $this->nyukaYoteiRowsTable
                ->query()
                ->update()
                ->set([
                    'irisuu' => $row['irisuu'],
                    'origin_id' => $row['origin_id'],
                    'quantity' => $row['quantity']
                ])
                ->where(['id' => $row['id']])
                ->execute();

            $this->syukkaShiziRowsTable
                ->query()
                ->update()
                ->set([
                    'irisuu' => $row['irisuu'],
                    'origin_id' => $row['origin_id']
                ])
                ->where([
                    'or' => [
                        'nyuka_yotei_row_id' => $row['id'],
                        'mochikaeri_yotei_row_id' => $row['id']
                    ]
                ])
                ->execute();
        }
    }
}