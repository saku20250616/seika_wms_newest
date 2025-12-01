<?php

namespace App\Controller;

use App\Controller\Component\PageControlComponent;
use App\Model\Table\LocationsTable;
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\Query;
use Psr\Log\LogLevel;

/**
 * Staffs Controller
 *
 * @property PageControlComponent $PageControl
 * @property \App\Model\Table\StaffsTable $Staffs
 * @property \Authentication\Controller\Component\AuthenticationComponent $Authentication
 */
class StaffsController extends AppController
{
    use LocatorAwareTrait;

    /**
     * @return void
     * @throws \Exception
     */
    public function initialize(): void
    {
        parent::initialize();
//        $this->Auth->allow(['login', /*'add', 'edit', 'delete', 'index'*/]);
        $this->Authentication->allowUnauthenticated(['login']);
        $this->loadComponent('PageControl');
    }


    /**
     * Index method
     *
     * @return void
     */
    public function index(): void
    {
        $staff = $this->fetchTable('Staffs')
            ->find()
//            ->where(['Staffs.id' => $this->Auth->user('id')])
            ->where(['Staffs.id' => $this->CurrentUser->getUser('id')])
            ->contain(['Profiles'])
            ->first();

        $centerId = $this->getRequest()->getQuery('center_id', $staff->get('profile')->get('center_id'));
        $query = $this->fetchTable('Staffs')
            ->find()
            ->matching('Profiles', function ($q) use ($centerId) {
                /** @var Query $q */
                return $q->where(['Profiles.center_id' => $centerId]);
            })
            ->contain(['Profiles' => ['Centers']])
            ->orderAsc('Profiles.id')
            ->orderAsc('Staffs.id');

        $staffs = $this->paginate($query);

        $centers = $this->fetchTable('Centers')->find('list');

        $this->set(compact('staffs', 'centers'));
        $this->viewBuilder()->setOption('serialize', ['staffs', 'centers']);
    }

//    /**
//     * View method
//     *
//     * @param string|null $id Staff id.
//     * @return \Cake\Network\Response|null
//     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
//     */
//    public function view($id = null)
//    {
//        $staff = $this->Staffs->get($id, [
//            //'contain' => ['Stores']
//        ]);
//
//        $this->set('staff', $staff);
//        $this->viewBuilder()->setOption('serialize', ['staff']);
//    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|void Redirects on successful add, renders view otherwise.
     * @throws \Exception
     */
    public function add()
    {
        $staffsTable = $this->fetchTable('Staffs');
        $staff = $staffsTable
            ->newEntity([], ['associated' => ['Profiles']]);

        if ($this->getRequest()->is('post')) {
            $staff = $staffsTable
                ->patchEntity($staff, $this->getRequest()->getData(), ['associated' => ['Profiles']]);
            $staff->set('store_id', 0);
            if ($staffsTable->save($staff)) {
                $this->Flash->success(__('ユーザーが作成されました。'));
                return $this->redirect(['action' => 'index']);
            } else {
                $this->Flash->error(__('ユーザーの作成に失敗しました。'));
                $this->log(var_export($staff->getErrors(), true), LogLevel::ERROR);
            }
        }
//        $stores = $this->Staffs->Stores->find('list', ['limit' => 200]);
        $this->loadcomponent('PageControl');
        $staffKbns = $this->PageControl->staffKbnKeyVal();

        $centers = $this->fetchTable('Centers')->find('list', ['keyField' => 'id', 'valueField' => 'name']);
        $vendors = $this->fetchTable('Vendors')->find('list', ['keyField' => 'cd', 'valueField' => 'name']);

        $locations = $this->fetchTable('Locations')
            ->find('list',
                [
                    'keyField' => 'cd',
                    'valueField' => 'name',
                    'groupField' => 'center.name'
                ]
            )
            ->where(['Locations.type' => LocationsTable::LOCATION_TYPE_SOUKO])
            ->contain(['Centers']);

        $this->set(compact('staff', 'staffKbns', 'vendors', 'centers', 'locations'));
        $this->viewBuilder()->setOption('serialize', ['staff']);
    }

    /**
     * Edit method
     *
     * @param null $id Staff id.
     * @return \Cake\Http\Response|void Redirects on successful edit, renders view otherwise.
     * @throws \Exception
     */
    public function edit($id = null)
    {
        $staff = $this->fetchTable('Staffs')
            ->get($id, [
                'fields' => ['id', 'name', 'staff_kbn', 'username', 'disable_flg'],
                'contain' => [
                    'Profiles' => [
                        'fields' => ['id', 'center_id', 'vendor_cd', 'location_cd']
                    ]
                ]
            ]);
        if ($this->getRequest()->is(['patch', 'post', 'put'])) {
            $staff = $this->fetchTable('Staffs')->patchEntity($staff, $this->getRequest()->getData());
            if ($this->fetchTable('Staffs')->save($staff)) {
                $this->Flash->success($staff->get('name') . 'が更新されました。');

                return $this->redirect(['action' => 'index']);
            } else {
                $this->Flash->error($staff->get('name') . 'の更新に失敗しました。');
            }
        }
//        $stores = $this->Staffs->Stores->find('list', ['limit' => 200]);
        $this->loadcomponent('PageControl');
        $staffKbns = $this->PageControl->staffKbnKeyVal();

//        $this->loadModel('Centers');
//        $this->loadModel('Vendors');
//        $this->loadModel('Locations');

        $centers = $this->fetchTable('Centers')->find('list', ['keyField' => 'id', 'valueField' => 'name']);
        $vendors = $this->fetchTable('Vendors')->find('list', ['keyField' => 'cd', 'valueField' => 'name']);

        $locations = $this->fetchTable('Locations')
            ->find('list',
                [
                    'keyField' => 'cd',
                    'valueField' => 'name',
                    'groupField' => 'center.name'
                ]
            )
            ->where(['Locations.type' => LocationsTable::LOCATION_TYPE_SOUKO])
            ->contain(['Centers']);

        $this->set(compact('staff', 'staffKbns', 'centers', 'vendors', 'locations'));
        $this->viewBuilder()->setOption('serialize', ['staff']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Staff id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->getRequest()->allowMethod(['post', 'delete']);

        try {
            $staff = $this->fetchTable('Staffs')->get($id);
            if ($this->fetchTable('Staffs')->delete($staff)) {
                $this->Flash->success('削除されました。');
            } else {
                $this->Flash->error('削除に失敗しました。');
            }
        } catch (RecordNotFoundException $e) {
            $this->Flash->error('削除対象のレコードが見つかりません。');
        } finally {
            return $this->redirect(['action' => 'index']);
        }
    }

    /**
     * @return \Cake\Http\Response|void|null
     */
    public function login()
    {
//        if ($this->getRequest()->is('post')) {
//            $staff = $this->Auth->identify();
//            if ($staff) {
//                $this->Auth->setUser($staff);
//                $this->PageControl->redirectToTop($staff['staff_kbn']);
//            } else {
//                $this->Flash->error("ユーザー名かパスワードが違います", [
//                    'key' => 'auth'
//                ]);
//            }
//        }
        $result = $this->Authentication->getResult();
        // ユーザーがログインしている場合
        if ($result->isValid()) {
            $staffId = $this->Authentication->getIdentityData('id');
            $staff = $this->fetchTable('Staffs')
                ->get($staffId, ['contain' => ['Profiles']]);
            $this->Authentication->setIdentity($staff);
//            $target = $this->Authentication->getLoginRedirect() ?? '/top';
            $target = $this->PageControl->getRoute($staff->get('staff_kbn'));
            return $this->redirect($target);
        }
        if ($this->request->is('post')) {
            $this->Flash->error('ユーザー名かパスワードが違います');
        }
    }

    /**
     * @return \Cake\Http\Response|null
     */
    public function logout(): ?\Cake\Http\Response
    {
        $this->getRequest()->getSession()->destroy();
        $this->Authentication->logout();
        return $this->redirect(['action' => 'login']);
    }
}
