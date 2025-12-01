<?php

namespace App\Libs\Repository;

use App\Libs\Repository\BuyerFuriwake\Query\NyukaYoteiRowsQuery;
use App\Libs\Repository\BuyerFuriwake\Query\TanaRowsQuery;
use App\Libs\Repository\BuyerFuriwake\RowsRepository;
use App\Model\Entity\StoreOrder;
use Cake\Datasource\EntityInterface;
use Cake\ORM\Locator\LocatorAwareTrait;

class BuyerFuriwakeRepository
{
    use LocatorAwareTrait;

    private $stores = [];

//    public function __construct()
//    {
//    }

    /**
     * バイヤー振分レコード取得
     * 振分・買付指示があった商品および、前日在庫、当日入荷予定のある商品
     *
     * @param array $options
     * @return array
     */
    public function getRows(array $options): array
    {
        // 前日在庫と当日入荷予定を合わせたもの
        $stockRows = array_merge(
            $this->getTanaRows($options),
            $this->getNyukaYoteiRows($options)
        );

        //
        $storeOrders = $this->getStoreOrders($options);

        // 商品CDをキーにしたハッシュに変換
        $storeOrders = array_reduce($storeOrders, function (array $array, $entity) {
            $array[$entity->product_cd] = $entity;
            return $array;
        }, []);

        // 並び順を変更
        $this->sortRows($stockRows);

        // 商品CDごとでグループ化
        $stockRows = array_reduce($stockRows, function (array $groups, $entity) {
            $groups[$entity->product_cd][] = $entity;
            return $groups;
        }, []);

        $productCds = array_unique(array_merge(array_keys($storeOrders), array_keys($stockRows)));

        // 商品CD順で商品CDリストをソート
        asort($productCds);

        // 指定センターの全店舗データを取得してプロパティにセット
        $locationsTable = $this->fetchTable('Locations');
        $this->stores = $locationsTable
            ->find('store', ['center_id' => $options['center_id']])
            ->all()
            ->toArray();

        $resultsArray = [];
        foreach ($productCds as $productCd) {
            $storeOrderArr = $this->makeArray(
                $storeOrders[$productCd] ?? null,
                $stockRows[$productCd] ?? [],
                $options['syukka_date']
            );
            $resultsArray[] = $storeOrderArr;
        }
        return $resultsArray;
    }

    /**
     * 店舗発注リストの配列を生成する
     * @param StoreOrder|null $storeOrder
     * @param array $stockRows
     * @return array
     */
    protected function makeArray(StoreOrder $storeOrder = null, array $stockRows = [], $syukkaDate = null): array
    {
        // 店舗発注がある商品
        if ($storeOrder !== null) {
            $storeOrderArr = [
                'id' => $storeOrder->id,
                'center_id' => $storeOrder->center_id,
                'product_cd' => $storeOrder->product_cd,
                'product_name' => $storeOrder->product->name ?? "(商品名不明:{$storeOrder->product_cd})",
                'product_kana' => $storeOrder->product->kana ?? '',
                'irisuu' => $storeOrder->irisuu,
                'syukka_date' => $storeOrder->syukka_date,
                'store_order_allocations' => $this->makeAllocationsArray($storeOrder->store_order_allocations),
                'stock_rows' => $this->makeStocksArray($stockRows)
            ];
        } else {
            // 店舗発注がなくて、在庫・入荷予定がある商品の場合は
            // 空の店舗発注配列を生成する
            $firstRow = reset($stockRows);
            $storeOrderArr = [
                'center_id' => $firstRow->center_id,
                'product_cd' => $firstRow->product_cd,
                'product_name' => $firstRow->product->name ?? "(商品名不明:{$firstRow->product_cd})",
                'product_kana' => $firstRow->product->kana ?? '',
                'irisuu' => $firstRow->irisuu,
                'syukka_date' => $syukkaDate,
                'store_order_allocations' => $this->makeAllocationsArray([]),
                'stock_rows' => $this->makeStocksArray($stockRows)
            ];
        }
        return $storeOrderArr;
    }

    /**
     * 振分の配列を作成する
     * @param $storeAllocationsEntities
     * @return mixed
     */
    protected function makeAllocationsArray($storeAllocationsEntities): array
    {
        $resultsArray = [];
        foreach($this->stores as $store) {
//            if ($store->no >= 99) continue;
            $entity = null;
            foreach ($storeAllocationsEntities as $allocation) {
                if ($allocation->location_cd === $store->cd) {
                    $entity = $allocation;
                    break;
                }
            }
            $resultsArray[] = [
                'id' => $entity->id ?? null,
                'no' => $store->no,
                'location_cd' => $store->cd,
                'is_store' => !$store->yokomochi_location_cd,
                'quantity' => $entity->quantity ?? 0
            ];
        }
        return $resultsArray;
    }

    protected function makeStocksArray(array $stocks): array
    {
        $resultsArray = [];
        foreach ($stocks as $stockRow) {
            $resultsArray[] = [
                'id' => $stockRow->id,
                'row_type' => $stockRow->row_type,
                'hacchu_no' => $stockRow->hacchu_no ?? null,
                'center_id' => $stockRow->center_id,
                'location_cd' => $stockRow->location_cd,
                'product_cd' => $stockRow->product_cd,
                'origin_id' => $stockRow->origin_id,
                'origin_name' => $stockRow->origin->name ?? '',
                'vendor_cd' => $stockRow->vendor_cd,
                'vendor_name' => $stockRow->vendor->name ?? '',
                'irisuu' => $stockRow->irisuu,
                'nyuka_date' => (int)$stockRow->row_type === 1 ? $stockRow->nyuka_date : $stockRow->nyuka_yotei_date,
                'stock' => $stockRow->stock,
                'nyukazumi_flg' => $this->isNyukazumi($stockRow),
                'syukka_shizi_rows' => $this->makeSyukkaShiziArray($stockRow)
            ];
        }
        return $resultsArray;
    }

    /**
     * 入荷予定で入荷済みであるか
     * @param EntityInterface $stockRow
     * @return bool
     */
    private function isNyukazumi(EntityInterface  $stockRow) {
        if ($stockRow->has('nyuka_rows')) {
            foreach($stockRow->nyuka_rows as $nyukaRow) {
                if ($nyukaRow->checked_flg) return true;
            }
        }
        return false;
    }

    /**
     * @param $stockRow
     * @return array
     */
    protected function makeSyukkaShiziArray($stockRow): array
    {
        $resultsArray = [];
        foreach($stockRow->syukka_shizi_rows as $syukkaShiziRow) {
            $resultsArray[] = [
                'id' => $syukkaShiziRow->id ?? null,
                'center_id' => $syukkaShiziRow->center_id,
                'from_location_cd' => $syukkaShiziRow->from_location_cd,
                'hacchu_no' => $syukkaShiziRow->hacchu_no,
                'vendor_cd' => $syukkaShiziRow->vendor_cd,
                'product_cd' => $syukkaShiziRow->product_cd,
                'origin_id' => $syukkaShiziRow->origin_id,
                'irisuu' => $syukkaShiziRow->irisuu,
                'delivery_id' => $syukkaShiziRow->delivery_id,
                'syukka_date' => $syukkaShiziRow->syukka_date,
                'nyuka_date' => $syukkaShiziRow->nyuka_date,
                'tana_row_id' => (int)$stockRow->row_type === 1 ? $stockRow->id : null,
                'nyuka_yotei_row_id' => (int)$stockRow->row_type === 2 ? $stockRow->id : null,
                'is_mochikaeri' => !!$syukkaShiziRow->mochikaeri_yotei_row_id,
                'mochikaeri_nyukazumi_flg' => $this->isMochikaeriNyukazumi($syukkaShiziRow),
                'allocations' => $this->makeAllocationsArray($syukkaShiziRow->allocations)
            ];
        }
        return $resultsArray;
    }

    /**
     * 持帰り入荷予定が入荷済みであるか
     * @param EntityInterface $syukkaShiziRow
     * @return false
     */
    private function isMochikaeriNyukazumi(EntityInterface $syukkaShiziRow) {
        if ($syukkaShiziRow->has('mochikaeri_yotei_row') &&
            $syukkaShiziRow->mochikaeri_yotei_row->has('nyuka_rows') &&
            $syukkaShiziRow->mochikaeri_yotei_row->nyuka_rows) {
            foreach($syukkaShiziRow->mochikaeri_yotei_row->nyuka_rows as $nyukaRow) {
                return $nyukaRow->checked_flg;
            }
        }
        return false;
    }

    /**
     * @param $rows
     * @return array
     */
    protected function sortRows(array &$rows): array
    {
        usort($rows, function ($a, $b) {
            if ($a->product_cd < $b->product_cd) return -1;
            if ($a->product_cd > $b->product_cd) return 1;
            if ($a->nyuka_date < $b->nyuka_date) return -1;
            if ($a->nyuka_date > $b->nyuka_date) return 1;
            if ($a->irisuu < $b->irisuu) return -1;
            if ($a->irisuu > $b->irisuu) return 1;
            if ($a->origin_id < $b->origin_id) return -1;
            if ($a->origin_id > $b->origin_id) return 1;
//            if ($a->row_type > $b->row_type) return -1;
//            if ($a->row_type < $b->row_type) return 1;
            if ($a->location_cd < $b->lcoation_cd) return -1;
            if ($a->location_cd > $b->location_cd) return 1;

            return 0;
        });

        return $rows;
    }

    /**
     * 店舗発注レコードを取得する
     * @param array $options 検索条件
     * @return array
     */
    protected function getStoreOrders(array $options): array
    {
        $storeOrdersTable = $this->fetchTable('StoreOrders');

        return $storeOrdersTable->find()
            ->where($options)
            ->contain(['StoreOrderAllocations', 'Products'])
            ->all()
            ->toArray();
    }

    /**
     * 当日入荷予定に出荷指示を紐づけて取得
     * @param array $options 検索条件
     * @return array
     */
    protected function getTanaRows(array $options): array
    {
        $tanaRowsRepository = RowsRepository::createInstance(new TanaRowsQuery());
        return $tanaRowsRepository->getRows($options);
    }

    /**
     * 前日在庫に出荷指示を紐づけて取得
     * @param array $options 検索条件
     * @return array
     */
    protected function getNyukaYoteiRows(array $options): array
    {
        $nyukaYoteiRowsRepository = RowsRepository::createInstance(new NyukaYoteiRowsQuery());
        return $nyukaYoteiRowsRepository->getRows($options);
    }
}