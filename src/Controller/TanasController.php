<?php

namespace App\Controller;

use App\Exception\AppSaveErrorException;
use App\Util\ArrayUtil;
use Cake\Core\Configure;
use Cake\Datasource\ConnectionManager;
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\Event\Event;
use Cake\Event\EventManager;
use Cake\I18n\FrozenDate;
use Cake\ORM\Locator\LocatorAwareTrait;
use App\Controller\Component\Lib\Import\Factory\IchibaTanaDataLoaderFactory;

/**
 * Tanas Controller
 *
 * @property \App\Model\Table\TanasTable $Tanas
 * @property \App\Model\Table\TanaRowsTable $TanaRows
 * @property \App\Controller\Component\PrintTanzakuServiceComponent $PrintTanzakuService
 * @property \App\Controller\Component\ExcelComponent $Excel
 * @property \App\Controller\Component\VendorsServiceComponent $VendorsService
 * @property \App\Controller\Component\LocationsServiceComponent $LocationsService
 */
class TanasController extends AppController
{
    use LocatorAwareTrait;

    /**
     * initialize
     * @throws \Exception
     */
    public function initialize(): void
    {
        parent::initialize();

//        $this->TanaRows = TableRegistry::getTableLocator()->get('TanaRows');
        $this->TanaRows = $this->fetchTable('TanaRows');

        $this->loadComponent('CheckArea', [
            'action' => ['input']
        ]);

//        $this->loadComponent('Search.Prg', [
//            'actions' => 'lookup'
//        ]);

        $this->loadComponent('Masters', [
            'action' => ['input']
        ]);
    }

    public function index(): void
    {
        $params = $this->getRequest()->getQueryParams();

        $rows = $this->TanaRows
            ->find('tanaInput', $params)
            ->order(['TanaRows.product_cd' => 'ASC']);

        $this->set('rows', $rows);
        $this->viewBuilder()->setOption('serialize', ['rows']);
    }

    /**
     * input
     *
     * @param null $tanaId
     */
    public function input($tanaId = null): void
    {
        $this->render('input2');
    }

    public function form(): void
    {
    }

    /**
     * 棚卸入力保存
     * @throws \Exception
     */
    public function save(): void
    {
        $this->getRequest()->allowMethod(['POST', 'PUT']);

        // 2023-03-16 商品ごとで入荷日が古い順にまとまるようにデータの順序を入荷日昇順で並べ替え
        $postData = $this->getRequest()->getData();
        usort($postData, function ($a, $b) {
            return $a['product_cd'] <=> $b['product_cd']
                ?: $a['origin_id'] <=> $b['origin_id']
                    ?: $a['irisuu'] <=> $b['irisuu']
                        ?: $a['nyuka_date'] <=> $b['nyuka_date'];
        });

        // 同一商品(商品CD,産地ID,入数が同じ）を最初に入力された行でまとめる
        $rowsRawData = $this->_combineTanaRawData($postData);

        $tanaRowsTable = $this->fetchTable('TanaRows');

        $result = $tanaRowsTable->getConnection()->transactional(function () use ($tanaRowsTable, $rowsRawData) {
            foreach ($rowsRawData as $data) {
                // 新規行だが、削除フラグがついている場合は何もしない
                if (!empty($data['deleted']) && empty($data['id'])) continue;
                // DBに存在するレコードで削除フラグがついている場合は削除処理
                if (!empty($data['deleted']) && !empty($data['id'])) {
                    try {
                        $entity = $tanaRowsTable->get($data['id']);
                        $tanaRowsTable->delete($entity);
                    } catch (RecordNotFoundException $e) {
                    }
                } // 新規保存 or 更新処理
                else {
                    if (!empty($data['id'])) {
                        $entity = $tanaRowsTable->get($data['id']);
                        $entity = $tanaRowsTable->patchEntity($entity, $data, ['associated' => []]);
                    } else {
                        if (!isset($data['note'])) {
                            $data['note'] = '';
                        }
//                        if (empty($data['stock']) ) {
//                            $data['stock'] = 0;
//                        }
                        $entity = $tanaRowsTable->newEntity($data, ['associated' => []]);
                    }
                    // 本番環境でstockになぜかnullが入っている場合があるので強制的に0に変更
                    $entity->set('stock', 0);

                    if (!$tanaRowsTable->save($entity, ['atomic' => false])) {
                        $this->log('棚卸入力保存エラー', 'error');
                        $this->log(var_export($entity->getErrors(), true), 'error');
                        throw new AppSaveErrorException('保存時にエラーが発生しました', $entity->getErrors());
                    }
                }
            }
            return true;
        });

        $this->set('result', $result);
        $this->viewBuilder()->setOption('serialize', ['result']);
    }

    /**
     * 同一商品データはまとめて1行にする
     *
     * 商品CD、産地、入数が同一のデータは最初のレコードに数量をまとめる
     *
     * @param array $dataArray
     * @return array
     */
    private function _combineTanaRawData($dataArray): array
    {
        foreach ($dataArray as $idx => $data) {
            if (empty($data['deleted'])) {
                $index = ArrayUtil::indexOf($dataArray, function ($_data) use ($data) {
                    return empty($_data['deleted']) &&
                        $_data['product_cd'] === $data['product_cd'] &&
                        $_data['origin_id'] === $data['origin_id'] &&
                        $_data['irisuu'] === $data['irisuu'];
                });

                // 既に同一商品のレコードが存在している場合
                if ($idx !== $index) {
                    // 最初に出てきた同一商品のほうに数量を合算し、後のほうは削除フラグ立てる
                    $dataArray[$index]['quantity'] += $data['quantity'];

                    $dataArray[$idx]['quantity'] = 0;
                    $dataArray[$idx]['deleted'] = true;
                }
            }
        }
        return $dataArray;
    }

    /**
     * @param $array
     * @param $callback
     * @return int|string
     */
    private function _indexOf($array, $callback): int
    {
        foreach ($array as $i => $data) {
            if ($callback($data)) {
                return $i;
            }
        }
        return -1;
    }


//    /**
//     * View method
//     *
//     * @param string|null $id Tana id.
//     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
//     */
//    public function view($id = null)
//    {
//        $tana = $this->Tanas->get($id, [
//            'contain' => ['Centers', 'Warehouses', 'TanaRows']
//        ]);
//
//        $this->set('tana', $tana);
//        $this->set('_serialize', ['tana']);
//    }

    /**
     * Delete method
     *
     * @param int $id Tana id.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete(int $id): void
    {
        $this->getRequest()->allowMethod(['post', 'delete']);

        $tanaRowsTable = $this->fetchTable('TanaRows');

        $tanaRow = $tanaRowsTable->get($id);
        $result = $tanaRowsTable->delete($tanaRow);

        $this->set('result', $result);
        $this->viewBuilder()->setOption('serialize', ['result']);
    }

//    /**
//     * lookup
//     */
//    public function lookup(): void
//    {
//        $params = $this->getRequest()->getQueryParams();
//
//        $tana = $this->fetchTable('Tanas')
//            ->find('search', ['search' => $params])
//            ->contain(['TanaRows' => ['Products']])
//            ->first();
//
//        $this->set('tana', $tana);
//        $this->set('_serialize', ['tana']);
////		$this->view(1);
//    }

    /**
     * inputIndex
     */
    public function inputIndex(): void
    {
        $params = $this->getRequest()->getQueryParams();

        $rows = $this->fetchTable('TanaRows')
            ->find('tanaInput', $params)
            ->order([
                'TanaRows.product_cd' => 'ASC',
                'TanaRows.origin_id' => 'ASC',
                'TanaRows.irisuu' => 'ASC',
                'TanaRows.nyuka_date' => 'ASC',
                'TanaRows.vendor_cd' => 'ASC'
            ]);

        $this->set('rows', $rows);
        $this->viewBuilder()->setOption('serialize', ['rows']);
    }

//    /**
//     * tanzaku
//     *
//     * @param $tanaRowId
//     */
//    public function tanzaku($tanaRowId): void
//    {
//        $tanaRow = $this->fetchTable('TanaRows')
//            ->get($tanaRowId, [
//                'contain' => ['Products', 'Origins', 'Vendors', 'Tanas']
//            ]);
//
//        $this->set('tanaRow', $tanaRow);
//        $this->viewBuilder()->setOption('serialize', ['tanaRow']);
////
////        $this->viewBuilder()->layout("ajax");
////
//    }

    /**
     * printTanzaku
     */
    public function printTanzaku(): void
    {
        $this->request->allowMethod('post');

//        if (!$this->getRequest()->is('ajax')) {
//            throw new FatalErrorException('無効なアクセスです');
//        }

        $this->loadComponent('PrintTanzakuService');

        $printCsvData = $this->request->getData('print_data');
        $centerId = $this->request->getData('center_id');
        $locationCd = $this->request->getData('location_cd');
        $printerId = $this->request->getData('printer_id');

        if ($printCsvData) {
            /* 2021-09-10 イレギュラー処理　福岡中間の場合、印刷先が変わるためロケーションCDも引数で渡す */
            $this->PrintTanzakuService->printOut($printCsvData, [
                'center_id' => $centerId,
                'location_cd' => $locationCd,
                'printer_id' => $printerId
            ]);
            $this->set('result', true);
            $this->viewBuilder()->setOption('serialize', ['result']);
        } else {
            $this->set([
                'result' => false,
                'message' => '印刷データがありません'
            ]);
            $this->viewBuilder()->setOption('serialize', ['result', 'message']);
        }
    }

    /**
     * print10
     * @throws \Exception
     */
    public function print10(): void
    {
        $this->getRequest()->allowMethod(['POST']);

        $this->loadComponent('LocationsService');

        $params = $this->getRequest()->getData();

        // 市場のロケーションコードを検索パラメータにセット
        $params['location_cd'] = $this->LocationsService->getIchibaLocationCd($params['center_id']);

        // 在庫日
        $stockDate = new FrozenDate($params['stock_date']);
        $stockDate = $stockDate->i18nFormat('yyyyMMdd');

        $entities = $this->fetchTable('TanaRows')
            ->find('theoryStock2', $params)
            ->all();

        $file = $stockDate . '.csv';

        // 発注書作成イベントディスパッチ
        $event = new Event('Print.out10', null, [
            'file' => $file,
            'date' => $stockDate,
            'nyukaYoteiRows' => $entities,
        ]);

        EventManager::instance()->dispatch($event);

        $this->set([
            'result' => true,
            'row_count' => $entities->count()
        ]);
        $this->viewBuilder()->setOption('serialize', ['result', 'row_count']);
    }

    /**
     * 振分Excelデータのインポート
     * @throws \Exception
     */
    public function import(): void
    {
        $this->getRequest()->allowMethod(['POST', 'PUT']);

        /** @var \Psr\Http\Message\UploadedFileInterface $file */
        $file = $this->getRequest()->getData('csvfile');

        if ($file->getError() !== UPLOAD_ERR_OK) {
            $this->outputResultErrorJson('アップロード失敗しました');
            return;
        }

        // CSVデータの読み込み
        $filePath = $file->getStream()->getMetadata('uri');
        $this->loadComponent('Excel');
        $csvRawData = $this->Excel->load($filePath);
        // 1行目はヘッダ行のためスキップ
        array_shift($csvRawData);

        try {
            $connection = ConnectionManager::get('default');
            $importCount = $connection
                ->transactional(function () use ($csvRawData) {
                    $importCount = 0;   // インポートした件数をカウント

                    $params = $this->getRequest()->getData();

                    // 棚卸インポート用ベンダーCDの決定
                    $this->loadComponent('VendorsService');
                    $vendorCd = $this->VendorsService->defaultVendorCd($params['location_cd']);

                    $TanaRowsTable = $this->fetchTable('TanaRows');
                    foreach ($csvRawData as $i => $csvRow) {
                        // 数量が未入力の行はスキップ
                        if (!isset($csvRow[7]) || !is_numeric($csvRow[7])) {
                            continue;
                        }

                        $productCd = trim($csvRow[0]);
                        $originId = trim($csvRow[2]);
                        $irisuu = trim($csvRow[6]);
                        $quantity = trim($csvRow[7]);
                        $note = isset($csvRow[9]) ? trim($csvRow[9]) : '';

                        $entity = $TanaRowsTable
                            ->find()
                            ->contain(false)
                            ->where([
                                'center_id' => $params['center_id'],
                                'location_cd' => $params['location_cd'],
                                'date' => $params['date'],
                                'product_cd' => $productCd,
                                'origin_id' => $originId,
                                'irisuu' => $irisuu,
                                'nyuka_date' => $params['date'],
                                'vendor_cd' => $vendorCd,
                            ])
                            ->first();

                        if ($entity) {
                            $entity = $TanaRowsTable->patchEntity($entity, [
                                'quantity' => $quantity,
                                'note' => $note
                            ]);
                        } else {
                            $data = [
                                'center_id' => $params['center_id'],
                                'date' => $params['date'],
                                'location_cd' => $params['location_cd'],
                                'product_cd' => $productCd,
                                'irisuu' => $irisuu,
                                'origin_id' => $originId,
                                'nyuka_date' => $params['date'],
                                'vendor_cd' => $vendorCd,
                                'stock' => 0,
                                'quantity' => $quantity,
                                'note' => $note,
                                'generated_flg' => 0
                            ];
//                            $this->log(var_export($data, true), 'debug');
                            $entity = $TanaRowsTable->newEntity($data);
                        }

                        if ($TanaRowsTable->save($entity) === false) {
                            $this->log(var_export($entity->getErrors(), true), 'error');
                            throw new AppSaveErrorException("インポートエラー：" . ($i + 1) . "行目にエラーがあります。", $entity->getErrors());
                        }

                        $importCount++;
                    }

                    return $importCount;
                });
            $this->set([
                'result' => true,
                'num_rows' => $importCount
            ]);
            $this->viewBuilder()->setOption('serialize', ['result', 'num_rows']);
        } catch (AppSaveErrorException $e) {
            $this->log('棚卸インポートエラー', 'error');
            $this->log($e->getMessage(), 'error');
            $this->log($e->errors(), 'error');
            $this->outputResultErrorJson($e->getMessage());
        } catch (\Exception $e) {
            $this->log('棚卸インポートエラー', 'error');
            $this->log($e->getTraceAsString(), 'error');
            $this->log($e->getMessage(), 'error');
            $this->outputResultErrorJson($e->getMessage());
        }
    }

    private function outputResultErrorJson(string $message): void
    {
        $this->set([
            'result' => false,
            'message' => $message
        ]);
        $this->viewBuilder()->setOption('serialize', ['result', 'message']);
    }

    /**
     * @throws \Exception
     */
    public function importIchiba()
    {
        $this->loadComponent('VendorsService');

        $fieldName = 'file';

        $this->request->allowMethod(['POST', 'PUT']);

        $file = $this->request->getData($fieldName);
        if ($file->getError() !== UPLOAD_ERR_OK) {
            $this->outputResultErrorJson('アップロード失敗しました');
            return;
        }

//        if (!$this->checkUpload($fieldName)) {
//            $this->set('result', false);
//            $this->set('message', 'アップロード失敗しました');
//            $this->set('_serialize', ['result', 'message']);
//            return;
//        }

        $filePath = $file->getStream()->getMetadata('uri');
        $this->loadComponent('Excel');
//        $filePath = $this->getRequest()->getData($fieldName)['tmp_name'];

        $requestData = $this->request->getData();
        $static = [
            'center_id' => $requestData['center_id'],
            'location_cd' => $requestData['location_cd'],
            'date' => $requestData['date'],
            'vendor_cd' => $this->VendorsService->defaultVendorCd($requestData['location_cd'])
        ];

        $loaderFactory = new IchibaTanaDataLoaderFactory();
        $loader = $loaderFactory->create($static);
        $tanaRowDataArray = $loader->load($filePath);

        $TanaRowsTable = $this->fetchTable('TanaRows');


        try {
            $TanaRowsTable->getConnection()->transactional(function () use ($TanaRowsTable, $tanaRowDataArray) {
                foreach ($tanaRowDataArray as $i => $tanaRowData) {
                    $tanaRowEntity = $TanaRowsTable
                        ->find()
                        ->contain(false)
                        ->where([
                            'center_id' => $tanaRowData['center_id'],
                            'location_cd' => $tanaRowData['location_cd'],
                            'date' => $tanaRowData['date'],
                            'product_cd' => $tanaRowData['product_cd'],
                            'origin_id' => $tanaRowData['origin_id'],
                            'irisuu' => $tanaRowData['irisuu'],
                            'nyuka_date' => $tanaRowData['nyuka_date'],
                            'vendor_cd' => $tanaRowData['vendor_cd'],
                        ])
                        ->first();

                    if ($tanaRowEntity) {
                        $tanaRowEntity = $TanaRowsTable->patchEntity($tanaRowEntity, [
                            'quantity' => $tanaRowData['quantity']
                        ]);
                    } else {
                        if (!isset($tanaRowData['note'])) {
                            $tanaRowData['note'] = '';
                        }
                        $tanaRowEntity = $TanaRowsTable->newEntity($tanaRowData);
                    }

                    if (!$TanaRowsTable->save($tanaRowEntity)) {
                        $message = sprintf("市場棚卸インポートエラー:%d行目にエラーがあります", $i + 1);
                        throw new AppSaveErrorException($message, $tanaRowEntity->getErrors());
                    }
                }
                return true;
            });
        } catch (AppSaveErrorException $e) {
            $this->log($e->getMessage(), 'error');
            $this->log($e->errors());
            $this->set([
                'result' => false,
                'message' => $e->getMessage(),
//                '_serialize' => ['result', 'message']
            ]);
            $this->viewBuilder()->setOption('serialize', ['result', 'message']);
            return;
        }

        $this->set('result', true);
        $this->set('num_rows', count($tanaRowDataArray));
//        $this->set('_serialize', ['result', 'num_rows']);
        $this->viewBuilder()->setOption('serialize', ['result', 'num_rows']);
    }

    /**
     * checkUpload
     *
     * @param $fieldName
     * @return bool
     */
    private function checkUpload($fieldName)
    {
        /** @var \Psr\Http\Message\UploadedFileInterface $file */
        $file = $this->getRequest()->getData($fieldName);

//        return $file && is_array($file) && $file['error'] === UPLOAD_ERR_OK;
        if ($file->getError() !== UPLOAD_ERR_OK) {}
    }

    /**
     * getZaikoVendorCd
     *
     * @param string $locationCd
     * @return string
     */
    private function getZaikoVendorCd(string $locationCd): string
    {
        $no = substr($locationCd, -3);
        $cdArray = Configure::read('SeikaSystem.vendor.zaiko_cd');
        if (isset($cdArray[$no])) {
            return $cdArray[$no];
        }
        return '9999';
    }

    /**
     * export
     * @throws \Exception
     */
    public function export(): void
    {
        $rowArray = [
            [
                '商品コード',
                '商品名',
                '産地CD',
                '産地名',
                '理論数',
                '差異',
                '入数',
                '数量',
                '区分',
                '備考'
            ]
        ];

        $params = $this->getRequest()->getQueryParams();

        $tanaRows = $this->fetchTable('TanaRows')
            ->find('tanaInput', $params)
            ->order(['TanaRows.product_cd' => 'ASC']);

        $dataRows = $tanaRows->map(function ($tRow) {
            return [
                $tRow->product_cd,
                $tRow->has('product') ? $tRow->product->name : null,
                $tRow->origin_id,
                $tRow->has('origin') ? $tRow->origin->name : null,
                $tRow->stock,
                $tRow->stock - $tRow->quantity,
                $tRow->irisuu,
                $tRow->quantity,
                0,
                $tRow->note
            ];
        })
        ->toArray();

        $rowArray = array_merge($rowArray, $dataRows);

        $this->loadComponent('Excel');
        $this->Excel->export($rowArray, 'tana.xlsx');
    }
}
