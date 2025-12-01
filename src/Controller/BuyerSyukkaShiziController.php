<?php

namespace App\Controller;

use App\Controller\Component\LocationsServiceComponent;
use App\Libs\Repository\BuyerFuriwakeRepository;
use App\Libs\Repository\FuriwakeShiziRepository;
use Cake\ORM\TableRegistry;

/**
 * @property LocationsServiceComponent $LocationsService
 */
class BuyerSyukkaShiziController extends AppController
{
    /**
     * 初期化
     * @throws \Exception
     */
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('CheckArea', [
            'action' => ['form']
        ]);
    }

    /**
     * 新バイヤー出荷指示
     */
    public function form()
    {
        $staffsTable = TableRegistry::getTableLocator()->get('Staffs');

        $staffs = $staffsTable
            ->find()
            ->select(['id', 'name'])
            ->all();

//        $login_user = $this->Auth->user();

        $this->set([
            'staffs' => $staffs,
            'login_user' => $this->CurrentUser->getUser()
        ]);
    }

    /**
     * @throws \Exception
     */
    public function api_index()
    {
        $options = [
            'center_id' => 341,
            'syukka_date' => '2021-09-02'
        ];

        $buyerFuriwakeRepository = new BuyerFuriwakeRepository();
        $storeOrders = $buyerFuriwakeRepository->getRows($options['center_id'], $options['syukka_date']);
    }

}