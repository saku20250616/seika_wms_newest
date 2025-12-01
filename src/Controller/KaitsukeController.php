<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/09/20
 * Time: 18:14
 */

namespace App\Controller;

use App\Controller\Component\LocationsServiceComponent;

/**
 * @property LocationsServiceComponent LocationsService
 */
class KaitsukeController extends AppController
{
    public $components = [
        'KaitsukeService',
        'LocationsService'
    ];

    public function initialize(): void
    {
        $this->Centers = $this->loadModel('Centers');
        $this->Vendors = $this->loadModel('Vendors');
        $this->OriginAreas = $this->loadModel('OriginAreas');
        $this->Deliveries = $this->loadModel('Deliveries');
    }

    public function form()
    {
        $centers = $this->Centers->find()->select(['id', 'name']);

        $deliveries = $this->Deliveries->find()->select(['id', 'name']);

        $origins = $this->OriginAreas
            ->find()
            ->select(['OriginAreas.id', 'OriginAreas.name', 'OriginAreas.ja_flg'])
            ->contain('Origins')
            ->order(['OriginAreas.order_no' => 'asc'])
            ->all();

        $vendors = $this->Vendors->find()->select(['cd', 'name'])->all();

        $this->set(compact('centers', 'origins', 'vendors', 'deliveries'));
        $this->set('_serialize', ['centers', 'origins', 'vendors', 'deliveries']);
    }

    /**
     * 欠品発注データ作成画面
     */
    public function keppinForm()
    {
        $this->form();


        $this->set('origins', $origins);
        $this->set('vendors', $vendors);
        $this->set('_serialize', ['centers', 'locations', 'deliveries', 'origins', 'vendors']);
    }
}