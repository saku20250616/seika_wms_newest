<?php

namespace App\Controller\Api;
use App\Controller\AppController;
use App\Libs\Repository\BuyerFuriwakeRepository;
use App\Services\BuyerFuriwake\BuyerFuriwakeService;
use Cake\Datasource\ConnectionManager;
use Cake\Log\Log;

/**
 * 新バイヤー出荷指示APIコントローラー
 */
class BuyerFuriwakeController extends AppController
{
    /**
     * @var BuyerFuriwakeService
     */
    private $buyerFuriwakeService;

    public function initialize(): void
    {
        parent::initialize();

        $this->buyerFuriwakeService = new BuyerFuriwakeService($this);
    }

    /**
     * @return void
     * @throws \Exception
     */
    public function index(): void
    {
        $options = $this->request->getQuery();

        if (!isset($options['center_id'], $options['syukka_date'])) {
            throw new \Exception('無効なリクエストパラメータです');
        }

        $buyerFuriwakeRepository = new BuyerFuriwakeRepository();

        $storeOrders = $buyerFuriwakeRepository
            ->getRows($options);

        $this->set(['data' => $storeOrders]);
        $this->viewBuilder()->setOption('serialize', ['data']);
    }

    /**
     * 担当者振分入力画面 保存ボタン押下時の保存処理
     */
    public function bulkSave(): void
    {
        $this->request->allowMethod(['post']);

        // 入力データ
        $requestData = $this->request->getData();

        $message = '';

        $connection = ConnectionManager::get('default');

        try {
            $resultRows = $connection->transactional(function () use ($requestData) {
                $this->buyerFuriwakeService->updateNyukaYoteiRows($requestData['nyuka_yotei_rows']);

                // 出荷指示レコード生成 or 更新
                return $this->buyerFuriwakeService->saveSyukkaShiziRows($requestData['syukka_shizi_rows']);
            });

            $result = true;
        } catch (\Exception $e) {
            $message = $e->getMessage();
            $result  = false;
            Log::error($message);
        }

        $this->set([
            'result'  => $result,
            'rows'    => $resultRows ?? [],
            'message' => $message,
        ]);
        $this->viewBuilder()->setOption('serialize', [
            'result',
            'rows',
            'message'
        ]);
    }

//    /**
//     * 出荷指示レコードの保存後に、持帰り入荷予定と横持入荷予定の
//     * 生成処理が実行されるようイベントをアタッチ
//     * @return void
//     */
//    private function _attachEvents()
//    {
//        $this->syukkaShiziRowsTable
//            ->getEventManager()
//            ->on('Model.afterSave', [$this->nyukaYoteiRowsTable, 'callbackSaveMochikaeriYoteiRow']);
//
//        $this->syukkaShiziRowsTable
//            ->getEventManager()
//            ->on('Model.afterSave', [new YokomochiListener(), 'createYokomochiNyukaYoteiRows']);
//    }
//
//    /**
//     * リクエストから送られた出荷指示データの整形
//     * @param array $data
//     * @return void
//     */
//    private function _fixData(array &$data)
//    {
//        if (empty($data['id'])) {
//            $data['staff_id'] = $this->Auth->user('id');
//        }
//
//        // 産地IDが未入力の場合は、0をセット
//        if (isset($data['origin_id'])) {
//            $data['origin_id'] = $data['origin_id'] ?: 0;
//        }
//
//        // 未保存(idがない)かつ、数量が0以下の振分データを除外
//        if (isset($data['allocations']) && is_array($data['allocations'])) {
//            $data['allocations'] = array_filter($data['allocations'], function ($alloc) {
//                return isset($alloc['id']) || $alloc['quantity'] > 0;
//            });
//        }
//    }
//
//    /**
//     * @param array $data
//     * @return \Cake\Datasource\EntityInterface
//     */
//    private function _makeSyukkaShiziRowEntity(array $data): EntityInterface
//    {
//        // データ整形
//        $this->_fixData($data);
//
//        if (empty($data['id'])) {
//            // 出荷指示レコードが存在してない場合は新規作成
//            return  $this->syukkaShiziRowsTable
//                ->newEntity($data, [
//                    'associated' => ['Allocations']
//            ]);
//        } else {
//            // 既に出荷指示レコードが存在する場合は更新
//            $syukkaShiziRowEntity = $this->syukkaShiziRowsTable
//                ->get($data['id']);
//            return $this->syukkaShiziRowsTable
//                ->patchEntity($syukkaShiziRowEntity, $data, [
//                    'associated' => ['Allocations']
//                ]);
//        }
//    }
}