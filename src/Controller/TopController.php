<?php

namespace App\Controller;

use App\Controller\AppController;
use App\Model\Table\LocationsTable;
use Cake\Core\Configure;
use Cake\Event\Event;
use Cake\ORM\TableRegistry;
use Cake\Utility\Hash;
use Composer\Repository\ConfigurableRepositoryInterface;

/**
 * Top Controller
 *
 * @property \App\Model\Table\TanasTable $Tanas
 * @property \App\Model\Table\SyukkaShiziRowsTable $SyukkaShiziRows
 * @property \App\Controller\Component\LocationsServiceComponent $LocationsService
 */
class TopController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadModel('SyukkaShiziRows');
        $this->loadModel('NyukaYoteiRows');
        $this->loadComponent('LocationsService');
    }

    public function _index()
    {
        $centerId = 1;
        if ($this->request->getQuery('center_id')) {
            $centerId = $this->request->getQuery('center_id');
        };

        $date = date("Y-m-d");

        $center = $this->SyukkaShiziRows->Centers->get($centerId);

        $ichibaEntities = $this->SyukkaShiziRows
            ->find('totals', [
                'center_id' => $centerId,
                'syukka_date' => $date,
                'from_location_cd' => $this->LocationsService->getIchibaLocationCd($centerId),
            ])
            ->all();

        $santyokuEntities = $this->SyukkaShiziRows
            ->find('totals', [
                'center_id' => $centerId,
                'syukka_date' => $date,
                'from_location_cd' => $this->LocationsService->getHonbuLocationCd($centerId),
            ])
            ->where(['hacchu_no IS NOT' => null])
            ->all();

        $productTypes = $this->SyukkaShiziRows->Products->ProductTypes->find()->all();

        $centers = $this->SyukkaShiziRows->Centers->find('list');

        $this->set('center', $center);

        $this->set('date', $date);

        $this->set('ichibaResults', $this->_resultData($productTypes, $ichibaEntities));

        $this->set('santyokuResults', $this->_resultData($productTypes, $santyokuEntities));

        $this->set('productTypes', $productTypes);

        $this->set('centers', $centers);
    }

    public function index()
    {
//        $currentCenterId = $this->getRequest()->getQuery('center_id');
//
//        if ($currentCenterId === null) {
////            $currentCenterId = $this->Auth->user('profile.center_id');
//            $currentCenterId = 'all';
//        }

        $currentCenterId = $this->getCurrentCenterId();
        $this->changeArea($currentCenterId);

//        // セッションにセンターID（エリアID)を保存
//        $defaultCenterId = $this->CurrentUser->isAdmin() === false || $currentCenterId === 'all' ? $this->CurrentUser->getCenterId() : $currentCenterId;
//        $this->getRequest()->getSession()->write('center_id', $defaultCenterId);

        $date = date("Y-m-d");

        $params = [
            'syukka_date' => $date,
            'center_id' => $currentCenterId === 'all' ? null : $currentCenterId
        ];

        $syukkaShiziCounts = $this->SyukkaShiziRows->getCountTotals($params);

        $syukkaShiziTotals = $this->SyukkaShiziRows->getQuantityTotals($params);

        $params = [
            'nyuka_yotei_date' => $date,
            'center_id' => $currentCenterId === 'all' ? null : $currentCenterId
        ];

        $query = $this->NyukaYoteiRows->find();

        $nyukaYoteiCounts = $query
            ->find('search', ['search' => $params])
            ->select([
                'center_id',
                'count' => $query->func()->count('*')
            ])
            ->group([
                'center_id',
                'nyuka_yotei_date'
            ])
            ->all();

        $query = $this->NyukaYoteiRows->find();
        $nyukaYoteiTotals = $query
            ->find('search', ['search' => $params])
            ->select([
                'center_id',
                'total' => $query->func()->sum('quantity')
            ])
            ->group([
                'center_id',
                'nyuka_yotei_date'
            ])
            ->all();

        $centers = $this->SyukkaShiziRows->Centers->find('list')->toArray();

        $currentCenter = null;
//        if ($currentCenterId !== 'all') {
//            $currentCenter = $this->SyukkaShiziRows->Centers->get($currentCenterId);
//        }

        $deliveries  = $this->SyukkaShiziRows
            ->Deliveries
            ->find()
            ->all();


        Configure::load('bumon');
        $bumonList = Configure::read('bumon_list');

        $this->set(compact(
            'currentCenterId',
            'date',
            'syukkaShiziCounts',
            'syukkaShiziTotals',
            'centers',
            'nyukaYoteiCounts',
            'nyukaYoteiTotals',
            'currentCenter',
            'deliveries',
            'bumonList'
        ));

        $this->render('index2');
    }

    public function beforeRender(\Cake\Event\EventInterface $event)
    {
        parent::beforeRender($event);
        $this->viewBuilder()->getHelpers(['SyukkaResults']);
    }

    private function _resultData($productTypes, $results)
    {
        $hash = Hash::combine($results->toArray(), '{n}.product_type_id', '{n}');

        $ret = [];

        foreach($productTypes as $ptype) {
            $ret[] = [
                'product_type' => $ptype->name,
                'count' => isset($hash[$ptype->id]) ? $hash[$ptype->id]->count : 0,
                'total' => isset($hash[$ptype->id]) ? $hash[$ptype->id]->total : 0,
            ];
        }

        return $ret;
    }

    private function getCurrentCenterId()
    {

        if ($this->CurrentUser->isAdmin()) {
            $centerId = $this->getRequest()->getQuery('center_id') ?:
                $this->getRequest()->getSession()->read('center_id');
            return $centerId ?: 'all';
        } else {
            return $this->CurrentUser->getCenterId();
        }
    }

    private function changeArea($centerId)
    {
        // エリアID(センターID)をセッションに保存
        $this->getRequest()->getSession()->write('center_id', $centerId);
        // エリア名をセッションに保存
        if ($centerId === 'all') {
            $centerName = 'エリア未選択';
        } else {
            $centersTable = TableRegistry::getTableLocator()->get('Centers');
            $center= $centersTable->get($centerId);
            $centerName = $center->get('name');
        }
        $this->getRequest()->getSession()->write('center_name', $centerName);
    }
}