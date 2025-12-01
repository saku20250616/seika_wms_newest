<?php

namespace App\Controller;

use App\Exception\AppSaveErrorException;
use App\Util\ArrayUtil;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\TableRegistry;

/**
 * Hacchu Controller
 *
 * @property \App\Model\Table\HacchuRowsTable $HacchuRows
 * @property \App\Controller\Component\ProductServiceComponent ProductService
 * @Property \App\Controller\Component\HacchuServiceComponent HacchuService
 * @Property \App\Controller\Component\ExcelComponent $Excel
 *
 */
class HacchuController extends AppController
{
    use LocatorAwareTrait;

    /**
     * initialize
     * @throws \Exception
     */
    public function initialize(): void
    {
        parent::initialize();
        $this->HacchuRows = $this->fetchTable('HacchuRows');

        $this->loadComponent('CheckArea', [
            'action' => ['input', 'data']
        ]);
        $this->loadComponent('Masters', [
            'action' => ['input', 'data']
        ]);
    }

    /**
     * 発注入力画面
     *
     * @return void
     */
    public function input(): void
    {
        $staffsTable = $this->fetchTable('Staffs');
        $staffs = $staffsTable->find('all', ['fields' => ['id', 'name']]);

        $this->set([
            'staffs' => $staffs,
            'login_user' => $this->CurrentUser->getUser()
        ]);
        $this->viewBuilder()->setOption('serialize', ['staffs', 'login_user']);
    }

    /**
     * 発注入力画面　一覧取得API
     */
    public function index(): void
    {
        $params = $this->getRequest()->getQueryParams();

        if (!$this->CurrentUser->isAdmin()) {
            $params['staff_id'] = $this->CurrentUser->getUser('id');
        }

        // 未発行のレコードを取得
        $rows = $this->fetchTable('HacchuRows')->getUncomitted($params);


        $this->set(compact('rows'));
        $this->viewBuilder()->setOption('serialize', ['rows']);
    }

    /**
     * 発注明細画面用　一覧取得API
     */
    public function index2(): void
    {
        $params = $this->getRequest()->getQueryParams();

        // 未発行のレコードを取得
        $hacchuRows = $this->fetchTable('HacchuRows')
            ->find('search', ['search' => $params])
            ->contain(['Vendors', 'Products', 'Origins'])
            ->order([
                'HacchuRows.id'
            ]);

        if (!empty($params['location_cd'])) {
            $hacchuRows
                ->leftJoin(['NyukaYoteiRows' => 't_nyuka_yotei_rows'], ['HacchuRows.nyuka_yotei_row_id=NyukaYoteiRows.id'])
                ->where(['NyukaYoteiRows.location_cd' => $params['location_cd']]);
        }

        $hacchuRows = $hacchuRows->map(function ($row) {
            $row->quantity = (int)$row->quantity;
            return $row;
        });

        $this->set('rows', $hacchuRows);
        $this->viewBuilder()->setOption('serialize', ['rows']);
    }

    /**
     * 発注入力保存処理API
     *
     * @return void
     * @throws \Exception
     */
    public function save(): void
    {
        $hacchuRowsTable = $this->fetchTable('HacchuRows');

        if ($this->getRequest()->is('post')) {
            try {
                $resultRows = $hacchuRowsTable->getConnection()->transactional(function () use ($hacchuRowsTable) {
                    // 同一のベンダー、入荷予定日、商品コード、産地、入数の行を合算
                    $records = $this->_sumDuplicateRecords($this->request->getData());

                    $resultRows = [];
                    foreach ($records as $data) {
                        $entity = null;

                        if ($data['id']) {
                            $entity = $hacchuRowsTable->get($data['id'], ['contain' => false]);
                        } else {
                            $entity = $hacchuRowsTable->newEntity([]);
                        }

                        if ($data['deleted']) {
                            // 削除
                            if (!$entity->isNew()) {
                                $hacchuRowsTable->delete($entity);
                            }

                        } else {
                            if ($entity->isNew()) {
                                $data['staff_id'] = $this->CurrentUser->getUser('id');
                            }
                            $entity = $hacchuRowsTable->patchEntity($entity, $data);
                            // $entityはProductレコードも含んでいるため、
                            // 商品マスタレコードまで更新しないようにassociated => false のオプションをつけてる
                            $entity = $hacchuRowsTable->save($entity, [
                                'associated' => [],
                                'atomic' => false
                            ]);
                            if ($entity === false) {
                                throw new AppSaveErrorException('保存に失敗しました', $entity->getErrors());
                            }
                            $resultRows[] = $entity;
                        }
                    }
                    return $resultRows;
                });
                $this->set([
                    'result' => true,
                    'resultRows' => $resultRows
                ]);
                $this->viewBuilder()->setOption('serialize', ['result', 'resultRows']);
            } catch (AppSaveErrorException $e) {
                $this->set([
                    'result' => false,
                    'message' => $e->getMessage(),
                    'errors' => $e->errors()
                ]);
                $this->viewBuilder()->setOption('serialize', ['result', 'message', 'errors']);
            } catch (\Exception $e) {
                $this->set([
                    'result' => false,
                    'message' => $e->getMessage()
                ]);
                $this->viewBuilder()->setOption('serialize', ['result', 'message']);
            }
        }
    }

    /**
     * ベンダー・入荷予定日・商品コード・産地・入数が同一のレコードを合算させる
     * @param array $rows
     * @return array
     */
    protected function _sumDuplicateRecords(array $rows): array
    {
        $resultArray = [];

        foreach ($rows as &$row) {
            if (!$row['deleted']) {
                $index = ArrayUtil::indexOf($resultArray, function ($data) use ($row) {
                    return $data['vendor_cd'] === $row['vendor_cd'] &&
                        $data['nyuka_yotei_date'] === $row['nyuka_yotei_date'] &&
                        $data['product_cd'] === $row['product_cd'] &&
                        $data['origin_id'] === $row['origin_id'] &&
                        $data['irisuu'] === $row['irisuu'] && !$data['deleted'];
                });

                // 同一商品行が存在する場合
                if ($index !== -1) {
                    // 数量合算
                    $resultArray[$index]['quantity'] += $row['quantity'];
                    // 便指定フラグ、原料フラグは、どちらかのレコードで指定があれば指定
                    $resultArray[$index]['binshitei_flg'] = max($resultArray[$index]['binshitei_flg'], $row['binshitei_flg']);
                    $resultArray[$index]['genryo_flg'] = max($resultArray[$index]['genryo_flg'], $row['genryo_flg']);
                    // 最初のレコード以外は削除フラグ立てておく
                    $row['deleted'] = 1;
                }
            }

            $resultArray[] = $row;
        }

        return $resultArray;
    }

//    /**
//     * 発注明細表示
//     *
//     * @return void
//     */
//    public function rows(): void
//    {
////        $this->paginate = [
////            'contain' => ['Vendors', 'Staffs']
////        ];
////        $hacchu = $this->paginate($this->Hacchu);
////
////        $this->set(compact('hacchu'));
////        $this->set('_serialize', ['hacchu']);
//
////        $this->loadModel('Products');
//        $vendors = $this->fetchTable('Vendors')->find('all', ['fields' => ['id', 'name']]);
//        $centers = $this->fetchTable('Centers')->find('all', ['fields' => ['id', 'name']]);
//        $categories = $this->fetchTable('Categories')->find('all', ['fields' => ['id', 'name']]);
//        $groups = $this->fetchTable('Groups')->find('all', ['fields' => ['id', 'name']]);
//
//        $this->set(compact('vendors', 'centers', 'categories', 'groups'));
//    }

//    /**
//     * View method
//     *
//     * @param string|null $id Hacchu id.
//     * @return \Cake\Network\Response|null
//     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
//     */
//    public function view($id = null)
//    {
//        $hacchu = $this->Hacchu->get($id, [
//            'contain' => ['Vendors', 'Staffs']
//        ]);
//
//        $this->set('hacchu', $hacchu);
//        $this->set('_serialize', ['hacchu']);
//    }

//    /**
//     * 発注入力
//     *
//     * @return \Cake\Network\Response|void Redirects on successful add, renders view otherwise.
//     */
//    public function add()
//    {
////        $today = Date::today();
//
//        $hacchu = $this->Hacchu->newEntity([
//            'nyuka_date' => date("Y/m/d", strtotime("+1 day"))
//        ]);
//
//        if ($this->getRequest()->is('post')) {
//            $hacchu = $this->Hacchu->patchEntity($hacchu, $this->request->getData());
//            if ($this->Hacchu->save($hacchu)) {
//                $this->Flash->success(__('The hacchu has been saved.'));
//
//                return $this->redirect(['action' => 'index']);
//            } else {
//                $this->Flash->error(__('The hacchu could not be saved. Please, try again.'));
//            }
//        }
//        $vendors = $this->Hacchu->Vendors->find('all', ['fields' => ['id', 'name']]);
//        $centers = $this->Hacchu->Rows->Centers->find('all', ['fields' => ['id', 'name']]);
//        $origins = $this->Hacchu->Rows->Origins->find('all', ['fields' => ['id', 'name']]);
//
//        $this->set(compact('hacchu', 'vendors', 'centers', 'origins'));
//        $this->set('_serialize', ['hacchu', 'vendors', 'centers', 'origins']);
//    }

//    /**
//     * Edit method
//     *
//     * @param string|null $id Hacchu id.
//     * @return \Cake\Network\Response|void Redirects on successful edit, renders view otherwise.
//     * @throws \Cake\Network\Exception\NotFoundException When record not found.
//     */
//    public function edit($id = null)
//    {
//        $hacchu = $this->Hacchu->get($id, [
//            'contain' => ['Rows']
//        ]);
//        if ($this->request->is(['patch', 'post', 'put'])) {
//            $hacchu = $this->Hacchu->patchEntity($hacchu, $this->request->getData());
//            if ($this->Hacchu->save($hacchu)) {
//                $this->Flash->success(__('The hacchu has been saved.'));
//
//                return $this->redirect(['action' => 'index']);
//            } else {
//                $this->Flash->error(__('The hacchu could not be saved. Please, try again.'));
//            }
//        }
//        $vendors = $this->Hacchu->Vendors->find('list', ['limit' => 200]);
//        $staffs = $this->Hacchu->Staffs->find('list', ['limit' => 200]);
//        $this->set(compact('hacchu', 'vendors', 'staffs'));
//        $this->set('_serialize', ['hacchu']);
//    }

//    /**
//     * Delete method
//     *
//     * @param string|null $id Hacchu id.
//     * @return \Cake\Network\Response|null Redirects to index.
//     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
//     */
//    public function delete($id = null)
//    {
//        $this->request->allowMethod(['post', 'delete']);
//        $hacchu = $this->Hacchu->get($id);
//        if ($this->Hacchu->delete($hacchu)) {
//            $this->Flash->success(__('The hacchu has been deleted.'));
//        } else {
//            $this->Flash->error(__('The hacchu could not be deleted. Please, try again.'));
//        }
//
//        return $this->redirect(['action' => 'index']);
//    }

    /**
     * @return void
     * @throws \Exception
     */
    public function commit(): void
    {
        $this->request->allowMethod(['post']);

        $this->loadComponent("HacchuService");

        $centerId = $this->request->getData('center_id');
        $locationCd = $this->request->getData('location_cd');
        $hacchuDate = $this->request->getData('hacchu_date');

        $nyukaYoteiRowsArray = $this->HacchuService->commitAll($centerId, $locationCd, $hacchuDate);

        $hacchuNoArray = array_keys($nyukaYoteiRowsArray);

        $this->set([
            'result' => true,
            'hacchu_date' => $hacchuDate,
            'commit_no' => $hacchuNoArray
        ]);
        $this->viewBuilder()->setOption('serialize', ['result', 'hacchu_date', 'commit_no']);
    }

    /**
     * 発注データ照会(発注履歴)
     *
     * @return void
     */
    public function data()
    {
        $staffsTable = TableRegistry::getTableLocator()->get('Staffs');
        $staffs = $staffsTable->find('all', ['fields' => ['id', 'name']]);
//        $login_user = $this->Auth->user();
        $login_user = $this->CurrentUser->getUser();

        $this->set(compact('staffs', 'login_user'));
        $this->viewBuilder()->setOption('serialize', ['staffs']);
    }

    /**
     * @return void
     * @throws \Exception
     */
    public function loadExcelData(): void
    {
        $this->request->allowMethod(['post']);

        $this->loadComponent('Excel');
        $this->loadComponent('ProductService');

//        $uploadedFile = $this->request->getData('file')['tmp_name'];
        /** @var \Psr\Http\Message\UploadedFileInterface $uploadedFile */
        $uploadedFile = $this->request->getData('file');

        $rawDataArray = $this->Excel->load($uploadedFile->getStream()->getMetadata('uri'));

        $responseData = [];

        foreach ($rawDataArray as $i => $rawData) {
            if ($i === 0) continue; // 1行目は見出し行のためスキップ
            $responseData[] = [
                'vendor_cd' => $rawData[0] ? sprintf("%04d", $rawData[0]) : '',
                'nyuka_yotei_date' => preg_replace('/^(\d{4})(\d{2})(\d{2})$/', '${1}-${2}-${3}', $rawData[1]),
                'product_cd' => $rawData[2],
                'origin_id' => $rawData[4],
                'irisuu' => $rawData[6],
                'quantity' => $rawData[7],
                'genryo_flg' => $rawData[8],
                'product_name' => $rawData[3]
            ];
        }

//        $this->setProductToArray($responseData);
        // 商品マスタから商品情報セット
        $responseData = $this->ProductService->setProductToArray($responseData);

        // 商品マスタになかった商品を抽出
        $unknownData = array_values(array_filter($responseData, function ($data) {
            return !isset($data['product']);
        }));

        // 商品マスタがあった商品のみ
        $responseData = array_values(array_filter($responseData, function ($data) {
            return isset($data['product']);
        }));

        $this->set('rows', $responseData);
        $this->set('failRows', $unknownData);
        $this->viewBuilder()->setOption('serialize', ['rows', 'failRows']);
    }

    public function export()
    {
//        $params = $this->HacchuRows->filterParams($this->request->query);
        $params = $this->request->getQueryParams();

        // 未発行のレコードを取得
        $rows = $this->HacchuRows
            ->find('search', ['search' => $params])
            ->contain(['Vendors', 'Products', 'Origins'])
            ->order([
//                'HacchuRows.vendor_cd',
//                'HacchuRows.hacchu_date',
//                'HacchuRows.row_no',
                'HacchuRows.id'
            ]);

        $dataArray = [
            [
                'ベンダーコード',
                '入荷予定日',
                '商品コード',
                '商品名',
                '産地CD',
                '産地名',
                '入数',
                '数量',
                '原料区分'
            ]
        ];
        foreach ($rows as $row) {
            $dataArray[] = [
                $row->vendor_cd,
                '',
                $row->product_cd,
                $row->product->name,
                $row->origin_id,
                $row->has('origin') ? $row->origin->name : '',
                $row->irisuu,
                $row->quantity,
                $row->genryo_flg ? 1 : 0
            ];
        }

        $fileName = '発注データ_' . date('Ymd') . '.xlsx';

        $this->loadComponent('Excel');

        $this->Excel->export($dataArray, $fileName);
    }
}
