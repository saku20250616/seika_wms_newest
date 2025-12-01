<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/10/19
 * Time: 0:47
 */

namespace App\Controller\Component;


use Cake\Controller\Component;
use Cake\ORM\TableRegistry;

/**
 * Class MastersComponent
 * @package App\Controller\Component
 * @property \App\Controller\Component\CurrentUserComponent $CurrentUserComponent
 */
class MastersComponent extends Component
{
    protected $config = [];

    public $components = ['CurrentUser'];

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->config = $config;
    }

    public function beforeRender(\Cake\Event\EventInterface $event): void
    {
        if (!empty($this->config['action'])) {
            $actions = (array)$this->config['action'];
            $request = $this->getController()->getRequest();

            if (! in_array($request->getParam('action'), $actions)) {
                return;
            }
        }

        $this->setTemplateVars();

        $this->setSerializeTmplVars();
    }

    public function setTemplateVars(): void
    {
        $tmplVars = [
            'center_id' => $this->CurrentUser->getCenterId(),
            'centers' => $this->getCenters(),
            'locations' => $this->getLocations(),
            'origins' => $this->getOrigins(),
            'vendors' => $this->getVendors(),
            'deliveries' => $this->getDeliveries(),
            'printers' => $this->getPrinters(),
        ];

        $this->getController()->set($tmplVars);
    }

    protected function setSerializeTmplVars($defaults = []): void
    {
        $varNames = [
            'center_id',
            'centers',
            'locations',
            'origins',
            'vendors',
            'deliveries',
            'printers',
        ];

        $_serialize = $this->getAlreadySetSerialize();
        $serialize = array_merge($_serialize, $varNames);

        $this->getController()->viewBuilder()->setOption('serialize', $serialize);
    }

    private function getAlreadySetSerialize(): array
    {
        return (array)$this->getController()->viewBuilder()->getVar('serialize');
    }

    public function getLocations(): \Cake\ORM\Query
    {
        return TableRegistry::getTableLocator()
            ->get('Locations')
            ->find()
            ->select([
                'id',
                'cd',
                'type',
                'center_id',
                'no',
                'name',
                'short_name',
                'yokomochi_location_cd',
                'yokomochi_vendor_cd',
                'order_no'
            ])
            ->where(['disable_flg' => 0])
            ->contain(false)
            ->order([
                'center_id' => 'asc',
                'type' => 'asc',
                'order_no' => 'asc',
                'no' => 'asc'
            ]);
    }

    public function getOrigins(): \Cake\ORM\Query
    {
        return TableRegistry::getTableLocator()
            ->get('OriginAreas')
            ->find()
            ->select(['OriginAreas.id', 'OriginAreas.name', 'OriginAreas.ja_flg'])
            ->contain([
                'Origins' => [
                    'fields' => ['Origins.id', 'Origins.name', 'Origins.origin_area_id']
                ]
            ])
            ->order(['OriginAreas.order_no' => 'asc']);
    }

    public function getVendors(): \Cake\ORM\Query
    {
        return TableRegistry::getTableLocator()
            ->get('Vendors')
            ->find()
            ->select([
                'cd', 'name', 'short_name', 'general_flg1', 'general_flg2'
            ])
            ->where(['disable_flg' => 0])
            ->order(['cd' => 'asc']);
    }

    public function getCenters(): \Cake\ORM\Query
    {
        return TableRegistry::getTableLocator()
            ->get('Centers')
            ->find()
            ->select(['id', 'name'])
            ->where(['disable_flg' => 0])
            ->order(['id' => 'asc']);
    }

    public function getDeliveries(): \Cake\ORM\Query
    {
        return TableRegistry::getTableLocator()
            ->get('Deliveries')
            ->find()
            ->select([
                'id',
                'name'
            ])
            ->order(['id' => 'asc']);
    }

    public function getPrinters()
    {
        return TableRegistry::getTableLocator()
            ->get('Printers')
            ->find()
            ->select(['id', 'name', 'center_id']);
    }
}
