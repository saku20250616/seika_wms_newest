<?php
/**
 * Created by PhpStorm.
 * User: soda
 * Date: 2017/09/13
 * Time: 18:37
 */

namespace App\Controller\Component;


use App\Model\Table\LocationsTable;
use Cake\Controller\Component;
use Cake\Error\FatalErrorException;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;
use Cake\Utility\Hash;

/**
 * Class LocationsServiceComponent
 * @package App\Controller\Component
 * @property \Cake\ORM\Table $Locations
 */
class LocationsServiceComponent extends Component
{
    private array $locationsMap = [];
    private array $soukoLocationMap = [];

    public Table $Locations;

    public function initialize(array $config): void
    {
        $this->Locations = TableRegistry::getTableLocator()->get('Locations');
    }

    /**
     * 店舗のロケーションCD取得
     * @param int $centerId
     * @param string $storeNo
     * @return string
     */
    public function getStoreLocationCd(int $centerId, string $storeNo): string
    {
        if (!isset($this->locationsMap[$centerId])) {

            $this->_initLocationsMap($centerId);

        }

        if (!isset($this->locationsMap[$centerId][$storeNo])) {

            throw new FatalErrorException("無効な店舗NOです。センターID($centerId), 店舗NO({$storeNo})");

        }

        return $this->locationsMap[$centerId][$storeNo];
    }

    /**
     * 倉庫NOから倉庫のロケーションCDを取得する
     * @param int $centerId センターID
     * @param string $soukoNo  倉庫番号
     * @return string
     */
    public function getSoukoLocationCd(int $centerId, string $soukoNo): string
    {
        if (! isset($this->soukoLocationMap[$centerId])) {

            $this->_initSoukoLocationMap($centerId);

        }

        if (! isset($this->soukoLocationMap[$centerId][$soukoNo]))
        {
            throw new FatalErrorException("無効な倉庫NOです(センターID={$centerId}, 倉庫NO={$soukoNo})");
        }

        return $this->soukoLocationMap[$centerId][$soukoNo];
    }


    /**
     * 倉庫名からロケーションCDを取得する
     * @param int $centerId
     * @param string $soukoName
     * @return string
     */
    public function getSoukoLocationCdByName(int $centerId, string $soukoName): string
    {
        $query = $this->Locations->find();

        $location = $query
            ->select(['Locations.id', 'Locations.cd'])
            ->where([
                'Locations.center_id' => $centerId,
                'name' => $soukoName
            ])
            ->first();

        if (!$location) {
            throw new FatalErrorException("無効な倉庫名です（センターID={$centerId}, 倉庫名={$soukoName}");
        }

        return $location->cd;
    }

    /**
     * 倉庫名からロケーションCDを取得する
     * @param int $centerId
     * @param string $soukoName
     * @return string
     */
    public function getStoreLocationCdByShortName(int $centerId, string $soukoName): string
    {
        $query = $this->Locations->find();

        $location = $query
            ->select(['Locations.id', 'Locations.cd'])
            ->where([
                'Locations.center_id' => $centerId,
                'Locations.short_name' => $soukoName,
                'Locations.type' => LocationsTable::LOCATION_TYPE_TENPO
            ])
            ->first();

        if (!$location) {
            throw new FatalErrorException("無効な倉庫名です（センターID={$centerId}, 倉庫名={$soukoName}");
        }

        return $location->cd;
    }

    /**
     * 本部のロケーションCD取得
     * @param int $centerId
     * @return string
     */
	public function getHonbuLocationCd(int $centerId): string
    {
		return $this->getSoukoLocationCd($centerId, LocationsTable::LOCATION_NO_HONBU);
	}

    /**
     * 市場のロケーションCD取得
     * @param int $centerId
     * @return string
     */
	public function getIchibaLocationCd(int $centerId): string
    {
        return $this->getSoukoLocationCd($centerId, LocationsTable::LOCATION_NO_ICHIBA);
    }

    /**
     * 加工所のロケーションCD取得
     * @param int $centerId
     * @return mixed
     */
    public function getKakoujoLocationCd(int $centerId)
    {
        return $this->getSoukoLocationCd($centerId, LocationsTable::LOCATION_NO_KAKOUJYO);
    }

    /**
     * 倉庫データ
     * @param int $centerId
     */
	private function _initSoukoLocationMap(int $centerId): void
    {
        $locations = $this->Locations
            ->find('list', [
                'keyField' => 'no',
                'valueField' => 'cd',
            ])
            ->where([
                'center_id' => $centerId,
                'type' => LocationsTable::LOCATION_TYPE_SOUKO,
                'disable_flg' => 0
            ])
            ->contain(false)
            ->order(['no' => 'asc'])
            ->toArray();

        $this->soukoLocationMap[$centerId] = $locations;
    }

    /**
     * 在庫を引き当て対象倉庫のロケーションCDを配列で返す
     * @param int $centerId センターID
     * @param int $deliveryId 振分指示での配送便ID
     * @return array
     */
	public function getStockLocationCds(int $centerId, int $deliveryId): array
    {
        $ret = [
            $this->getHonbuLocationCd($centerId)
        ];

        // 指定便が早朝か1便の場合は、市場も含める
        if ($deliveryId <= 2) {
            $ret[] = $this->getIchibaLocationCd($centerId);
        }

        return $ret;
    }

    /**
     *
     * @param $centerId
     */
    private function _initLocationsMap($centerId): void
    {
        $map = $this->Locations
            ->find('list', [
                'keyField' => 'no',
                'valueField' => 'cd'
            ])
            ->where([
                'center_id' => $centerId,
                'type' => LocationsTable::LOCATION_TYPE_TENPO,
                'disable_flg' => 0
            ])
            ->toArray();

        $this->locationsMap[$centerId] = $map;
    }

    /**
     * @param string $locationCd
     * @param int $centerId
     * @return bool
     */
    public function isIchiba(string $locationCd, int $centerId): bool
    {
        try {
            return $locationCd === $this->getIchibaLocationCd($centerId);
        } catch (FatalErrorException $e) {
            return false;
        }
    }

	/**
	 * @param int $centerId
	 * @return array
	 */
    public function getLocations(int $centerId): array
    {
		$stores =  $this->getStoreLocations($centerId);

		$soukos = $this->getSoukoLocations($centerId);

		return array_merge($stores, $soukos);
	}

    /**
     * @param int $centerId
     * @return array
     */
	public function getStoreLocations(int $centerId): array
    {
        return $this->Locations
            ->find()
            ->contain(false)
            ->where([
                'center_id' => $centerId,
                'type' => LocationsTable::LOCATION_TYPE_TENPO,
                'disable_flg' => 0,
            ])
            ->order([
                'order_no' => 'asc',
                'no' => 'asc'
            ])
            ->all()
            ->toArray();
    }

    public function getSoukoLocations($centerId): array
    {
        return $this->Locations
            ->find()
            ->contain(false)
            ->where([
                'center_id' => $centerId,
                'type' => LocationsTable::LOCATION_TYPE_SOUKO,
                'no <>' => LocationsTable::LOCATION_NO_ICHIBA,
                'disable_flg' => 0,
            ])
            ->all()
            ->toArray();
    }

    public function getList(): \Cake\Datasource\ResultSetInterface
    {
        return $this->Locations
            ->find()
            ->select([
                'id',
                'cd',
                'type',
                'center_id',
                'no',
                'name'
            ])
            ->contain(false)
            ->order([
                'center_id' => 'asc',
                'type' => 'asc',
                'order_no' => 'asc',
                'no' => 'asc'
            ])
            ->all();
    }

    /**
     * @param string $locationCd
     * @return bool
     */
    public function isHonbu(string $locationCd): bool
    {
        return (int)substr($locationCd, -3) === LocationsTable::LOCATION_NO_HONBU;
    }

    /**
     * 指定センターの全倉庫のロケーションCDをorder_no順の配列で返す
     * @param int $centerId
     * @return array
     */
    public function getAllSoukoLocationCds(int $centerId): array
    {
        $locations = $this->Locations
            ->find()
            ->contain(false)
            ->where([
                'center_id' => $centerId,
                'type' => LocationsTable::LOCATION_TYPE_SOUKO,
                'disable_flg' => 0
            ])
            ->orderAsc('order_no')
            ->toArray();

        return Hash::extract($locations, '{n}.cd');
    }
}
