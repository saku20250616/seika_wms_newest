<?php
/**
 * Created by PhpStorm.
 * User: soda
 * Date: 2017/09/13
 * Time: 13:10
 */

namespace App\Controller;


use App\Exception\AppImportErrorException;
use App\Exception\AppSaveErrorException;
use App\Model\Table\LocationsTable;
use Cake\Core\Exception\Exception;
use Cake\Error\FatalErrorException;
use Cake\I18n\Date;
use Cake\I18n\FrozenDate;
use Cake\Log\Log;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\TableRegistry;
use Cake\Utility\Hash;
use Cake\Validation\Validator;

/**
 * @property \App\Controller\Component\ProductServiceComponent ProductService
 * @property \App\Controller\Component\LocationsServiceComponent LocationsService
 * @property \App\Controller\Component\KeppinServiceComponent KeppinService
 * @property \App\Controller\Component\FuriwakeServiceComponent FuriwakeService
 * @property \App\Model\Table\FuriwakeRowsTable FuriwakeRows
 * @property \Cake\ORM\Table $SyukkaShiziRows
 * @property \Cake\ORM\Table $KeppinRows
 */
class FuriwakeController extends AppController
{
    use LocatorAwareTrait;

    /**
     * @return void
     * @throws \Exception
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->FuriwakeRows = $this->fetchTable('FuriwakeRows');

        $this->SyukkaShiziRows = $this->fetchTable('SyukkaShiziRows');

        $this->KeppinRows = $this->fetchTable('KeppinRows');

        $this->loadComponent('CheckArea', [
            'action' => ['form']
        ]);
        $this->loadComponent('FuriwakeService');
        $this->loadComponent('Masters', [
            'action' => ['form', 'keppinForm']
        ]);
    }

    public function index(): void
    {
        $params = $this->request->getQueryParams();

        $entities = $this->FuriwakeRows
            ->find('search', ['search' => $params])
            ->order(['FuriwakeRows.id' => 'asc'])
            ->contain([
                'Deliveries',
                'Products',
                'Origins',
                'FuriwakeAllocations'
            ])
            ->order([
                'FuriwakeRows.id',
            ])
            ->all();

        $this->set('rows', $entities);
        $this->viewBuilder()->setOption('serialize', ['rows']);
    }

    /**
     * @return void
     */
    public function index2(): void
    {
        $params = $this->request->getQueryParams();

        $entities = $this->KeppinRows
            ->find('search', ['search' => $params])
            ->contain([
                'Deliveries',
                'Products',
                'Origins',
                'KeppinAllocations',
//                'FuriwakeRows'
            ]);

        $this->set('rows', $entities);
        $this->viewBuilder()->setOption('serialize', ['rows']);
    }

    /**
     * 出荷指示生成
     */
    public function commit(): void
    {
        $this->request->allowMethod(['POST']);

        $furiwakeRowData = $this->request->getData('rows');

        // 市場持ち帰りの出荷指示生成時に、持帰入荷予定レコードを生成するイベントをアタッチ
        $eventManager = $this->SyukkaShiziRows->getEventManager();
        $NyukaYoteiRowsTable = $this->fetchTable('NyukaYoteiRows');

        $eventManager->on('Model.afterSave', [$NyukaYoteiRowsTable, 'callbackSaveMochikaeriYoteiRow']);

        try {
            $this->FuriwakeRows->getConnection()->transactional(function () use ($furiwakeRowData) {
                foreach ($furiwakeRowData as $data) {
                    $furiwakeRow = $this->FuriwakeRows->get($data['id'], ['contain' => ['FuriwakeAllocations']]);
                    if ($furiwakeRow->processed) continue;
                    $syukkaShiziRows = $this->FuriwakeService->createSyukkaShiziRowsByFuriwakeRow($furiwakeRow, false); // 第2引数にfalseで欠品レコード未作成
                    if ($syukkaShiziRows) {
                        foreach ($syukkaShiziRows as $i => $syukkaShiziRow) {
                            if (!$this->SyukkaShiziRows->save($syukkaShiziRow)) {
                                throw new AppSaveErrorException("出荷指示レコード保存エラー", $syukkaShiziRow->errors());
                            }
                        }
                    }
                    $this->FuriwakeRows->patchEntity($furiwakeRow, ['processed' => date('Y-m-d H:i:s')]);
                    if (!$this->FuriwakeRows->save($furiwakeRow)) {
                        throw new AppSaveErrorException('振分レコード保存エラー', $furiwakeRow->errors());
                    }
                }
                return true;
            });
        } catch (AppSaveErrorException $e) {
            $this->log(var_export($e->errors(), true), 'error');
            throw $e;
        }

        $this->set('result', true);
        $this->viewBuilder()->setOption('serialize', ['result']);
    }

    /**
     * 未処理振分レコード削除
     */
    public function clear(): void
    {
        $this->request->allowMethod(['POST']);

//	    $params = $this->FuriwakeRows->filterParams($this->request->getData());
        $params = $this->request->getData();

        $furiwakeRows = $this->FuriwakeRows->find('search', ['search' => $params]);

        foreach ($furiwakeRows as $furiwakeRow) {
            $this->FuriwakeRows->delete($furiwakeRow);
        }

        $this->set('result', true);
        $this->viewBuilder()->setOption('serialize', ['result']);
    }

    /**
     * 振分CSVデータのインポート
     */
    public function import(): void
    {
        $fieldName = 'csvfile';

        $this->request->allowMethod(['POST', 'PUT']);

        try {
            $validator = $this->getValidator($fieldName);
            $errors = $validator->validate($this->request->getData());
            if ($errors) {
                $firstKey = array_key_first($errors);
                $message = $errors[$firstKey][0];
                throw new \Exception($message, 500);
            }
            /** @var \Psr\Http\Message\UploadedFileInterface $file */
            $file = $this->request->getData($fieldName);
            $filePath = $file->getStream()->getMetaData('uri');

            $centerId = $this->request->getData('center_id');
            $keppinFlg = !empty($this->request->getData('keppin_flg'));    // 欠品商品の振分指示フラグ

            if ($this->isExcelFile($file->getClientFilename())) {
                // Excel形式
                $syukkaDate = $this->request->getData('syukka_date');
                $furiwakeDataArray = $this->FuriwakeService->createFuriwakeRowDataArrayFromKeppinFuriwakeExcel($centerId, $syukkaDate, $filePath, $keppinFlg);
            } else {
                // CSV形式
                $furiwakeDataArray = $this->FuriwakeService->createFuriwakeRowDataArrayFromCSV($centerId, $filePath, $keppinFlg);
            }

            $newEntities = $this->FuriwakeRows->newEntities($furiwakeDataArray, ['associated' => ['FuriwakeAllocations']]);
            $entities = $this->FuriwakeRows->saveMany($newEntities);
            if ($entities) {
                $this->FuriwakeRows->loadInto($entities, [
                    'Products',
                    'Origins',
                    'Deliveries',
//                    'FuriwakeAllocations'
                ]);
                $this->set([
                    'result' => true,
                    'rows' => $entities,
                    'num_rows' => count($entities)
                ]);
                $this->viewBuilder()->setOption('serialize', ['result', 'rows', 'num_rows']);
            } else {
                foreach ($newEntities as $i => $entity) {
                    $errors = $entity->getErrors();
                    if ($errors) {
                        $key = array_key_first($errors);
                        throw new \Exception(sprintf('%s行目の保存時にエラーが発生しました(%s)', $i+1, $errors[$key][0]), 500);
                    }
                }
            }
        } catch (\Exception $e) {
            $this->set([
                'result' => false,
                'message' => $e->getMessage()
            ]);
            $this->viewBuilder()->setOption('serialize', ['result', 'message']);
        }
    }

    /**
     * @param string $fieldName
     * @return \Cake\Validation\Validator
     */
    private function getValidator(string $fieldName): Validator
    {
        $validator = new Validator();
        return $validator
            ->notEmptyFile($fieldName, 'ファイルが指定されていません')
            ->add($fieldName, 'uploadError', [
                'rule' => ['uploadError'],
                'message' => 'ファイルのアップロードに失敗しました',
                'last' => true,
            ]);
    }

    private function isExcelFile($fileName)
    {
        $pinfo = pathinfo($fileName);
        return $pinfo['extension'] === 'xlsx';
    }


    public function form()
    {
//		$centers = $this->FuriwakeRows->Centers->find()->select(['id', 'name']);
//
//		$locations = $this->FuriwakeRows
//			->FuriwakeAllocations
//			->Locations->find()
//            ->select(['center_id', 'cd', 'no', 'type', 'name'])
//			->order([
//				'type' => 'desc',
//				'center_id' => 'asc',
//				'order_no' => 'asc',
//				'no' => 'asc'
//			])
//			->all();
//
//		$deliveries = $this->FuriwakeRows->Deliveries->find()->select(['id', 'name']);
//
////        $login_user = $this->Auth->user();
//        $login_user = $this->CurrentUser->getUser();
//
//		$this->set(compact('centers', 'locations', 'deliveries', 'login_user'));
//		$this->set('_serialize', ['centers', 'locations', 'deliveries']);
        $this->set('login_user', $this->CurrentUser->getUser());
    }

    /**
     * 欠品発注データ作成画面
     */
    public function keppinForm()
    {
//        $this->form();
//
//        $OriginAreasTable = $this->loadModel('OriginAreas');
//        $origins = $OriginAreasTable
//            ->find()
//            ->select(['OriginAreas.id', 'OriginAreas.name', 'OriginAreas.ja_flg'])
//            ->contain('Origins')
//            ->order(['OriginAreas.order_no' => 'asc'])
//            ->all();
//
//        $vendors = $this->SyukkaShiziRows->Vendors->find()->select(['cd', 'name'])->all();
//
//        $this->set('origins', $origins);
//        $this->set('vendors', $vendors);
//        $this->set('_serialize', ['centers', 'locations', 'deliveries', 'origins', 'vendors']);
        $this->set('login_user', $this->CurrentUser->getUser());

        $this->render('keppin_form2');
    }

    public function buyerForm()
    {
        $centers = $this->FuriwakeRows->Centers->find()->select(['id', 'name']);
        $vendors = $this->KeppinRows->Vendors->find()->select(['cd', 'name']);
        $deliveries = $this->FuriwakeRows->Deliveries->find()->select(['id', 'name']);

        $this->set(compact('centers', 'vendors', 'deliveries'));
    }

    /**
     * 欠品発注データ作成保存時処理
     */
    public function saveKeppin()
    {
        $this->request->allowMethod(['POST', 'PUT']);
        $rows = $this->request->getData()();
        $KeppinRowsTable = TableRegistry::getTableLocator()->get('KeppinRows');
        $message = '';
        $result = false;
        try {
            $result = $KeppinRowsTable->getConnection()->transactional(function () use ($KeppinRowsTable, $rows) {
                foreach ($rows as $data) {
                    if (empty($data['id'])) {
                        $entity = $KeppinRowsTable->newEntity($data, ['associated' => ['KeppinAllocations']]);
                    } else {
                        $entity = $KeppinRowsTable->get($data['id'], ['contain' => ['KeppinAllocations']]);
                        $entity = $KeppinRowsTable->patchEntity($entity, $data, ['associated' => ['KeppinAllocations']]);
                    }

                    if (!$KeppinRowsTable->save($entity)) {
                        throw new AppSaveErrorException('買付発注データの保存エラー', $entity->errors());
                    } else {
                        $KeppinRowsTable->KeppinAllocations->deleteAll([
                            'keppin_row_id' => $entity->id,
                            'quantity IS' => null
                        ]);
                    }
                }

                return true;
            });
        } catch (AppSaveErrorException $e) {
            $this->log($e->errors(), 'error');
            throw $e;
        } catch (\Exception $e) {
            $this->log($e->getMessage(), 'error');
            $message = $e->getMessage();
        }

        $this->set(compact('result', 'message'));
        $this->set('_serialize', ['result', 'message']);
    }

    /**
     * 買い付け発注コミット
     */
    public function _commitKeppin()
    {
        $this->request->allowMethod(['post']);

        $rows = $this->request->getData();
        $message = '';

        try {

            $this->FuriwakeService->commitKeppinKaitsuke($rows);

            $result = true;

        } catch (AppSaveErrorException $e) {
            $this->log($e->errors(), 'error');
            throw $e;
        } catch (\Cake\Core\Exception\CakeException $e) {
            $this->log($e->getMessage(), 'error');
            $message = $e->getMessage();
            $result = false;
        }

        $this->set([
            'result' => $result,
            'message' => $message,
        ]);

        $this->set('_serialize', ['result', 'message']);
    }

    /**
     * 欠品発注データ作成エクセルデータインポート
     */
    public function loadExcelData()
    {
        $this->request->allowMethod(['post']);

        $centerId = $this->request->getData('center_id');
        $syukkaDate = new Date($this->request->getData('syukka_date'));

        $this->loadComponent('Excel');
        $this->loadComponent('ProductService');
        $this->loadComponent('LocationsService');

        $DeliveriesTable = TableRegistry::getTableLocator()->get('Deliveries');

        $deliveriesMap = [];
        $DeliveriesTable->find()
            ->select(['id', 'name'])
            ->each(function ($delivery) use (&$deliveriesMap) {
                $deliveriesMap[$delivery->id] = $delivery;
            });

        $uploadedFile = $this->request->getData('file')['tmp_name'];

        $rawDataArray = $this->Excel->load($uploadedFile);

        $responseData = [];

        $allocations = $this->_getAllocationsFromImportDataHeader($centerId, $rawDataArray[0]);

        foreach (array_slice($rawDataArray, 1) as $i => $rawData) {
            $keppinAllocations = [];
            foreach (array_slice($rawData, 9) as $j => $quantity) {
                $keppinAllocations[] = [
                    'store_no' => $allocations[$j]['no'],
                    'location_cd' => $allocations[$j]['location_cd'],
                    'quantity' => !empty($quantity) ? $quantity : ''
                ];
            }

            $responseData[] = [
                'center_id' => $centerId,
                'syukka_date' => $syukkaDate,
                'product_cd' => $rawData[0],
                'origin_id' => $rawData[2],
                'irisuu' => $rawData[4],
                'vendor_cd' => $rawData[5],
                'delivery_id' => $rawData[7],
                'delivery' => !empty($deliveriesMap[$rawData[7]]) ? $deliveriesMap[$rawData[7]] : [],
                'keppin_allocations' => $keppinAllocations,
                'staff_cd' => '0',
                'order_quantity' => $rawData[8],
                'shortage_quantity' => $rawData[8],
            ];
        }

        // 商品マスタから商品情報セット
        // DBから1件づつ商品情報を取得するのは重くなるのでまとめて取得してセット
        $responseData = $this->ProductService->setProductToArray($responseData);

        $this->set('rows', $responseData);
        $this->set('_serialize', ['rows']);
    }

    private function _getAllocationsFromImportDataHeader($centerId, $headerArray)
    {
        $allocations = [];

        $storeNoArray = array_slice($headerArray, 9);

        foreach ($storeNoArray as $no) {
            if ($no === '本部') {
                $no = 1;
                $locationCd = $this->LocationsService->getHonbuLocationCd($centerId);
            } elseif ($no === '加工所') {
                $no = 3;
                $locationCd = $this->LocationsService->getKakoujoLocationCd($centerId);
            } else {
                $locationCd = $this->LocationsService->getStoreLocationCd($centerId, $no);
            }
            $allocations[] = [
                'no' => $no,
                'location_cd' => $locationCd
            ];
        }

        return $allocations;
    }

    /**
     * 欠品発注データ作成画面でのダウンロード
     */
    public function downloadKeppin()
    {
        $this->loadComponent('KeppinService');

        $centerId = $this->request->getData('center_id');
        $syukkaDate = new FrozenDate($this->request->getData('syukka_date'));

        $this->KeppinService->downloadExcel($centerId, $syukkaDate->format('Y-m-d'));
    }

    public function kaitsuke()
    {
        $this->keppinForm();
        $this->render('kaitsuke-form');
    }

    /**
     * 買付指示商品出荷処理にて発注処理実行時
     */
    public function commitKeppin()
    {
        $this->request->allowMethod(['POST']);

        try {
            $this->loadComponent('KaitsukeService');

            $formData = $this->request->getData()();

            if (!$formData) {
                throw new FatalErrorException('買付データがありません');
            }

            $this->KaitsukeService->commitHacchu($formData);

            $this->set('result', true);
            $this->set('_serialize', ['result']);

        } catch (\Exception $e) {
            $this->log('買付発注処理エラー', 'error');
            $this->log($e->getTraceAsString(), 'error');

            $this->set('result', false);
            $this->set('message', $e->getMessage());
            $this->set('_serialize', ['result', 'message']);
        }
    }


}
