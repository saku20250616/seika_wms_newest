<?php

namespace App\Libs\Resources;

use Cake\Datasource\ResultSetInterface;

class StoreOrderConverter
{
    /**
     * @var array 店舗ロケーションリスト
     */
    private $storeLocations;

    /**
     * @param array $storeLocations
     * @return StoreOrderConverter
     */
    public static function create(array $storeLocations): StoreOrderConverter
    {
        return new self($storeLocations);
    }

    public function __construct(array $storeLocations)
    {
        $this->storeLocations = $storeLocations;
    }

    /**
     * 店舗発注レコードのデータを整形した配列にして返す
     * @param ResultSetInterface $storeOrders
     * @return array
     */
    public function convertToArray(ResultSetInterface $storeOrders): array
    {
        $retArray = [];
        foreach($storeOrders as $storeOrder) {
            $arrData = $storeOrder->toArray();
            $arrData['store_order_allocations'] = $this->resetAllocations($arrData['store_order_allocations'], $storeOrder->id);
            $retArray[] = $arrData;
        }
        return $retArray;
    }

    /**
     * 店舗発注の振分配列(allocations)に
     * 発注がない(振分レコードがない)店舗分のレコードを追加して返す
     *
     * @param $allocations
     * @param int $storeOrderId
     * @return array
     */
    private function resetAllocations($allocations, int $storeOrderId): array
    {
        $retArray = [];

        // 特定センターの全店舗を配列で回し、振分がない店舗の分も空データをセットする
        foreach($this->storeLocations as $storeLocation) {
            // ロケーションCDで振分配列からレコードがあるか探す
            $allocation = $this->findAllocation($allocations, $storeLocation->cd);
            // レコードがあればそのレコード、なければ空データ生成して$retArrayに追加
            $retArray[] = $allocation ?: [
                'store_order_id' => $storeOrderId,
                'store_no' => $storeLocation->no,
                'location_cd' => $storeLocation->cd,
                'quantity' => null  // 空値としてnullをセット
            ];
        }
        return $retArray;
    }

    /**
     * @param $allocations
     * @param $locationCd
     * @return mixed
     */
    private function findAllocation($allocations, $locationCd)
    {
        foreach($allocations as $allocation) {
            if ($allocation['location_cd'] === $locationCd) {
                return $allocation;
            }
        }
        return false;
    }
}