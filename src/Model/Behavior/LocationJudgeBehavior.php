<?php
namespace App\Model\Behavior;

use App\Model\Table\LocationsTable;
use App\Model\Table\VendorsTable;
use Cake\Datasource\EntityInterface;
use Cake\Error\FatalErrorException;
use Cake\Event\Event;
use Cake\ORM\Behavior;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;

/**
 * Class LocationJudgeBehavior
 * @package App\Model\Behavior
 * @property VendorsTable $Vendors
 * @property LocationsTable $Locations
 */
class LocationJudgeBehavior extends Behavior
{
    private $Vendors;
    private $Locations;

    public function __construct(Table $table, array $config = [])
    {
        parent::__construct($table, $config);

        $this->Vendors = TableRegistry::getTableLocator()->get('Vendors');

        $this->Locations = TableRegistry::getTableLocator()->get('Locations');
    }

    /**
     * @param Event $event
     * @param EntityInterface $entity
     */
    public function beforeSave(\Cake\Event\EventInterface $event, EntityInterface $entity)
    {
        /** 2021-09-10 新規でかつ配送先倉庫が設定されてない場合のみ自動判定 */
        if ($entity->isNew() && empty($entity->location_cd)) {
            $this->setLocationCd($entity);
        }
    }

    private function setLocationCd($entity)
    {
        // 持帰り分の場合、ロケーションは変更しない
        if ($this->_isMochikaeriNyukaYoteiRow($entity)) {
            return;
        }

        // ベンダーに市場フラグが立っていれば市場
        // それ以外は本部
        $no = $this->_judgeSoukoNo($entity);

        $locationCd = $this->_getLocationCd($entity->center_id, $no);
        if ($locationCd === false &&
            $no !== LocationsTable::LOCATION_NO_HONBU) {
            $locationCd = $this->_getLocationCd($entity->center_id, LocationsTable::LOCATION_NO_HONBU);
        }

        if ($locationCd === false) {
            throw new FatalErrorException('本部倉庫のロケーションCDが不明です');
        }

        $entity->location_cd = $locationCd;
    }

    protected function _isMochikaeriNyukaYoteiRow($entity)
    {
        return !empty($entity->syukka_shizi_row_id);
    }

    protected function _judgeSoukoNo($entity)
    {
        if ($this->isIchibaKeiyu($entity)) {
            return LocationsTable::LOCATION_NO_ICHIBA;
//      } elseif ($entity->genryo_flg) {
//          return LocationsTable::LOCATION_NO_KAKOUJYO;
        } else {
            return LocationsTable::LOCATION_NO_HONBU;
        }
    }

    protected function isIchibaKeiyu($entity)
    {
        $vendor = $this->Vendors->find()
            ->contain(false)
            ->where([
                'disable_flg' => 0
            ])
            ->cache('vendors_all_cache')
            ->firstMatch([
                'cd' => $entity->vendor_cd
            ]);

        return $vendor ? $vendor->isIchibaKeiyu() : false;
    }

    protected function _getLocationCd($centerId, $no)
    {
        $location = $this->Locations->find()
            ->contain(false)
            ->where([
                'type' => LocationsTable::LOCATION_TYPE_SOUKO,
                'disable_flg' => 0
            ])
            ->cache('locations_souko_all')
            ->firstMatch([
                'center_id' => $centerId,
                'no' => $no
            ]);

        return $location ? $location->cd : false;
    }
}