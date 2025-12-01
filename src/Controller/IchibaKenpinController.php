<?php

namespace App\Controller;

//use App\Controller\AppController;
use App\Controller\Component\IchibaKenpinServiceComponent;
use App\Controller\Component\LocationsServiceComponent;
use App\Exception\AppSaveErrorException;
use App\Model\Table\MochikaeriRowsTable;
use App\Model\Table\NyukaYoteiRowsTable;
use App\Model\Table\SyukkaShiziRowsTable;
use App\Model\Table\TanaRowsTable;
use Cake\Network\Exception\BadRequestException;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\TableRegistry;

/**
 * 市場検品コントローラ
 *
 * @property LocationsServiceComponent $LocationsService
 * @property NyukaYoteiRowsTable $NyukaYoteiRows
 * @property SyukkaShiziRowsTable $SyukkaShiziRows
 * @property TanaRowsTable $TanaRows
 * @property MochikaeriRowsTable $MochikaeriRows
 * @property IchibaKenpinServiceComponent IchibaKenpinService
 */
class IchibaKenpinController extends AppController
{
    use LocatorAwareTrait;

//    public array $components = [
//        'OriginsService',
//        'LocationsService',
//        'IchibaKenpinService'
//    ];

    /**
     * @return void
     * @throws \Exception
     */
    public function initialize(): void
    {
        parent::initialize();
        $this->NyukaYoteiRows = $this->fetchTable('NyukaYoteiRows');

        $this->loadComponent('Masters', [
            'action' => ['form']
        ]);
        $this->loadComponent('OriginsService');
        $this->loadComponent('LocationsService');
        $this->loadComponent('IchibaKenpinService');
    }

    /**
     * Index method
     *
     * 市場の入荷予定および出荷指示のかかった市場在庫のリストを返す
     * クエリで渡されるパラメータ
     *  date: 出荷日(入荷予定日, 出荷指示日, 持帰検品日)
     *  center_id: センターID
     *  location_cd: 対象市場のロケーションCD
     *
     * @return void
     * @throws \Exception
     */
    public function index(): void
    {
        // リクエストパラメータ
        $centerId = $this->getRequest()->getQuery('center_id');
        $syukkaDate = $this->getRequest()->getQuery('syukka_date');

        if (!$centerId || !$syukkaDate) {
            throw new \Exception('エリアか出荷日の指定がありません');
        }

        // 市場のロケーションCD
        $ichibaLocationCd = $this->LocationsService->getIchibaLocationCd($centerId);
        // 出荷先のロケーションCD
        $honbuLocationCd = $this->LocationsService->getHonbuLocationcd($centerId);

        // 持ち帰り検品画面用の入荷予定・市場在庫の商品リストを取得する
        $searchParams = [
            'center_id' => $centerId,
            'location_cd' => $ichibaLocationCd,
            'syukka_date' => $syukkaDate
        ];

//        $rows = $this->IchibaKenpinService->getKenpinList($searchParams);
//
//        $rows->each(function($entity) use($honbuLocationCd) {
//        	$entity->total = (int)$entity->total;
//        	$entity->dest_location_cd = $honbuLocationCd;
//        	$entity->checked_flg = !!$entity->checked_flg;
//		});
        $rows = $this->IchibaKenpinService
            ->getKenpinList($searchParams)
            ->map(function ($entity) use ($honbuLocationCd) {
                $entity->total = (int)$entity->total;
                $entity->dest_location_cd = $honbuLocationCd;
                $entity->checked_flg = !!$entity->checked_flg;
                return $entity;
            });

        $this->set(compact('rows'));
        $this->viewBuilder()->setOption('serialize', ['rows']);
    }

    /**
     * @return void
     * @throws \Exception
     */
    public function index2(): void
    {
        // リクエストパラメータ
        $centerId = $this->request->getQuery('center_id');
        $syukkaDate = $this->request->getQuery('syukka_date');

        if (!$centerId || !$syukkaDate) {
            throw new \Exception('エリアか出荷日の指定がありません');
        }

        // 市場のロケーションCD
        $ichibaLocationCd = $this->LocationsService->getIchibaLocationCd($centerId);
        // 出荷先のロケーションCD
        $honbuLocationCd = $this->LocationsService->getHonbuLocationcd($centerId);

        // 持ち帰り検品画面用の入荷予定・市場在庫の商品リストを取得する
        $searchParams = [
            'center_id' => $centerId,
            'location_cd' => $ichibaLocationCd,
            'syukka_date' => $syukkaDate
        ];

        $rows = $this->IchibaKenpinService->getKenpinList2($searchParams);

//        $rows->each(function($entity) use($honbuLocationCd) {
//            $entity->total = (int)$entity->total;
//            $entity->dest_location_cd = $honbuLocationCd;
//            $entity->checked_flg = !!$entity->checked_flg;
//        });

        $this->set(compact('rows'));
        $this->viewBuilder()->setOption('serialize', ['rows']);
    }

    /**
     * View method
     *
     * @param string|null $id Mochikaeri Kenpin id.
     */
    public function view($id = null)
    {
        $mochikaeriKenpin = $this->MochikaeriKenpin->get($id, [
            'contain' => []
        ]);

        $this->set('mochikaeriKenpin', $mochikaeriKenpin);
        $this->set('_serialize', ['mochikaeriKenpin']);
    }

//    /**
//     * Add method
//     *
//     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
//     */
//    public function add()
//    {
//        $mochikaeriKenpin = $this->MochikaeriKenpin->newEntity();
//        if ($this->request->is('post')) {
//            $mochikaeriKenpin = $this->MochikaeriKenpin->patchEntity($mochikaeriKenpin, $this->request->getData());
//            if ($this->MochikaeriKenpin->save($mochikaeriKenpin)) {
//                $this->Flash->success(__('The mochikaeri kenpin has been saved.'));
//
//                return $this->redirect(['action' => 'index']);
//            }
//            $this->Flash->error(__('The mochikaeri kenpin could not be saved. Please, try again.'));
//        }
//        $this->set(compact('mochikaeriKenpin'));
//        $this->set('_serialize', ['mochikaeriKenpin']);
//    }
//
//    /**
//     * Edit method
//     *
//     * @param string|null $id Mochikaeri Kenpin id.
//     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
//     * @throws \Cake\Network\Exception\NotFoundException When record not found.
//     */
//    public function edit($id = null)
//    {
//        $mochikaeriKenpin = $this->MochikaeriKenpin->get($id, [
//            'contain' => []
//        ]);
//        if ($this->request->is(['patch', 'post', 'put'])) {
//            $mochikaeriKenpin = $this->MochikaeriKenpin->patchEntity($mochikaeriKenpin, $this->request->getData());
//            if ($this->MochikaeriKenpin->save($mochikaeriKenpin)) {
//                $this->Flash->success(__('The mochikaeri kenpin has been saved.'));
//
//                return $this->redirect(['action' => 'index']);
//            }
//            $this->Flash->error(__('The mochikaeri kenpin could not be saved. Please, try again.'));
//        }
//        $this->set(compact('mochikaeriKenpin'));
//        $this->set('_serialize', ['mochikaeriKenpin']);
//    }
//
//    /**
//     * Delete method
//     *
//     * @param string|null $id Mochikaeri Kenpin id.
//     * @return \Cake\Network\Response|null Redirects to index.
//     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
//     */
//    public function delete($id = null)
//    {
//        $this->request->allowMethod(['post', 'delete']);
//        $mochikaeriKenpin = $this->MochikaeriKenpin->get($id);
//        if ($this->MochikaeriKenpin->delete($mochikaeriKenpin)) {
//            $this->Flash->success(__('The mochikaeri kenpin has been deleted.'));
//        } else {
//            $this->Flash->error(__('The mochikaeri kenpin could not be deleted. Please, try again.'));
//        }
//
//        return $this->redirect(['action' => 'index']);
//    }

    public function save(): void
    {
        $this->getRequest()->allowMethod(['POST']);

        try {

            $rowData = $this->getRequest()->getData();

            if (!$rowData) {

                throw new \Exception('パラメータがありません');
            }

            $this->IchibaKenpinService->saveKenpinRow2($rowData);

            $this->set('result', true);
            $this->viewBuilder()->setOption('serialize', ['result']);

        } catch (AppSaveErrorException $e) {

            $this->log($e->getMessage(), 'error');
            $this->log($e->errors(), 'error');
            throw $e;

        } catch (\Exception $e) {
            $this->set('result', false);
            $this->set('message', $e->getMessage());
            $this->viewBuilder()->setOption('serialize', ['result', 'message']);
        }
    }

    public function form()
    {
//        $centers = TableRegistry::getTableLocator()->get('Centers')->getList();
//        $vendors = TableRegistry::getTableLocator()->get('Vendors')->getList();
//        $origins = $this->OriginsService->getListGroup();
//
//        $this->set(compact('centers', 'vendors', 'origins'));
//        $this->set('_serialize', ['centers', 'vendors', 'origins']);
    }

    /**
     * 市場検品で新規行追加する際に、ベンダーと発注番号を取得するAPI
     */
    public function getNyukaYotei()
    {
//        $params = $this->request->query;
        $params = $this->request->getQueryParams();

        $query = $this->NyukaYoteiRows->find();
//        $params = $this->NyukaYoteiRows->filterParams($params);
        $rows = $query
            ->find('search', ['search' => $params])
            ->select([
                'hacchu_no',
                'vendor_cd',
            ])
            ->group([
                'hacchu_no',
                'vendor_cd',
            ])
            ->order([
                'hacchu_no',
                'vendor_cd'
            ])
            ->all();

        $this->set('rows', $rows);
        $this->set('_serialize', ['rows']);
    }

    public function getUchiwake()
    {
//        $queryData = $this->request->query;
        $queryData = $this->request->getQueryParams();

        $uchiwakeRows = $this->IchibaKenpinService->getUchiwakeTotals($queryData);

        $this->set('rows', $uchiwakeRows);
        $this->set('_serialize', ['rows']);
    }

    public function saveHiroigai()
    {
        $this->request->allowMethod(['POST']);

        try {

            $rowData = $this->request->getData();

            if (!$rowData) {

                throw new BadRequestException();
            }

            $this->IchibaKenpinService->saveHiroigai($rowData);

            $this->set('result', true);
            $this->set('_serialize', ['result']);

        } catch (AppSaveErrorException $e) {

            $this->log($e->getMessage(), 'error');
            $this->log($e->errors(), 'error');
            throw $e;

        } catch (\Exception $e) {
            $this->set('result', false);
            $this->set('message', $e->getMessage());
            $this->set('_serialize', ['result', 'message']);
        }
    }
}
