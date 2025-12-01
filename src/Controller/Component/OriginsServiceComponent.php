<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/09/21
 * Time: 22:13
 */

namespace App\Controller\Component;


use Cake\Controller\Component;
use Cake\ORM\TableRegistry;

class OriginsServiceComponent extends Component
{
    public function initialize(array $config): void
    {
        $this->OriginAreas = TableRegistry::getTableLocator()->get('OriginAreas');
    }

    public function getListGroup() {
        $query = $this->OriginAreas->find();

        return $query
            ->select(['OriginAreas.id', 'OriginAreas.name', 'OriginAreas.ja_flg'])
            ->contain([
                'Origins' => [
                    'fields' => ['Origins.id', 'Origins.name', 'Origins.origin_area_id']
                ]
            ])
            ->order(['OriginAreas.order_no' => 'asc'])
            ->all();
    }
}