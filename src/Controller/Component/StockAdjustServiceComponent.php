<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/11/08
 * Time: 12:10
 */

namespace App\Controller\Component;



use Cake\Controller\Component;
//use Cake\Database\Connection;
use Cake\Database\StatementInterface;
//use Cake\Datasource\ConnectionManager;
use Cake\Error\FatalErrorException;
use Cake\I18n\FrozenDate;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\Query;
//use Cake\ORM\TableRegistry;

/**
 * Class StockAdjustCreatorComponent
 * @package App\Controller\Component
 * @property \App\Controller\Component\LocationsServiceComponent $LocationsService
 * @property \App\Model\Table\TanaRowsTable $TanaRows
 * @property \App\Model\Table\NyukaRowsTable $NyukaRows
 * @property \App\Model\Table\SyukkaRowsTable $SyukkaRows
 * @property \App\Model\Table\SyukkaShiziRowsTable $SyukkaShiziRows
 * @property \App\Model\Table\StockRowsTable $StockRows
 */
class StockAdjustServiceComponent extends Component
{
    use LocatorAwareTrait;

    public $components = ['LocationsService'];

    private $locationCd;
    private $stockDate;

    private $_params = [];

    public function initialize(array $config): void
    {
        $this->TanaRows = $this->fetchTable('TanaRows');
        $this->NyukaRows = $this->fetchTable('NyukaRows');
        $this->SyukkaRows = $this->fetchTable('SyukkaRows');
        $this->SyukkaShiziRows = $this->fetchTable('SyukkaShiziRows');
        $this->StockRows = $this->fetchTable('StockRows');
    }


    /**
     * @param string $centerId
     * @param string $locationCd
     * @param string $stockDate
     * @return \Cake\Database\StatementInterface
     */
    public function createRecords(string $centerId, string $locationCd , string $stockDate): StatementInterface
    {
        $this->_params = [
            'center_id' => $centerId,
            'location_cd' => $locationCd,
            'stock_date' => FrozenDate::parse($stockDate)->format('Y-m-d')
        ];

        $selectQuery = $this->_getTheoryStock();

        return $this->StockRows
            ->query()
            ->insert([
                'date',
                'center_id',
                'location_cd',
                'nyuka_date',
                'vendor_cd',
                'product_cd',
                'origin_id',
                'irisuu',
                'theory_stock',
                'actualy_stock',
                'created',
                'modified'
            ])
            ->values($selectQuery)
            ->execute();
    }

    /**
     * @return Query
     */
    protected function _getTheoryStock(): Query
    {
//        /** @var Connection $connection */
//        $connection =  ConnectionManager::get('default');
//
//        /** @var Query $query */
//        $query = $connection->newQuery();

        $query = $this->StockRows->find();

        $query
            ->select([
                'date' => 'T.date',
                'center_id' => 'T.center_id',
                'location_cd' => 'T.location_cd',
                'nyuka_date' => 'T.nyuka_date',
                'vendor_cd' => 'T.vendor_cd',
                'product_cd' => 'T.product_cd',
                'origin_id' => 'T.origin_id',
                'irisuu' => 'T.irisuu',
                'theory_stock' => $query->func()->sum('T.theory_stock'),
                'actualy_stock' => $query->func()->sum('T.actualy_stock'),
                'created' => $query->expr()->add('NOW()'),
                'modified' => $query->expr()->add('NOW()')
            ])
            ->from([
                'T' => $this->_getUnionAllQuery()
            ])
            ->group([
               'T.date',
               'T.center_id',
               'T.location_cd',
               'T.nyuka_date',
               'T.vendor_cd',
               'T.product_cd',
               'T.origin_id',
               'T.irisuu'
            ])
            ->having('theory_stock > 0 OR actualy_stock > 0')
            ->order([
                'T.date',
                'T.center_id',
                'T.location_cd',
                'T.product_cd',
                'T.origin_id',
                'T.irisuu',
                'T.nyuka_date',
                'T.vendor_cd'
            ]);

        return $query;
    }

    /**
     * @return Query
     */
    protected function _getUnionAllQuery(): Query
    {
//        $params = [
//            'location_cd' => $this->locationCd,
//            'date' => $this->stockDate
//        ];
        $params = $this->_params;

        if (isset($params['stock_date'])) {
            $params['date'] = $params['stock_date'];
            unset($params['stock_date']);
        }

//        $params = $this->TanaRows->filterParams($params);

        $query = $this->TanaRows->find('search', ['search' => $params]);

        $query
            ->select([
                'date' => 'TanaRows.date',
                'center_id' => 'TanaRows.center_id',
                'location_cd' => 'TanaRows.location_cd',
                'nyuka_date' => 'TanaRows.nyuka_date',
                'vendor_cd' => 'TanaRows.vendor_cd',
                'product_cd' => 'TanaRows.product_cd',
                'origin_id' => 'TanaRows.origin_id',
                'irisuu' => 'TanaRows.irisuu',
                'theory_stock' => 0,                    // 理論在庫数
                'actualy_stock' => 'TanaRows.quantity'  // 棚卸在庫数
            ]);

        $query
            ->unionAll($this->_getTanaRowsOfDayBeforeInQuery())
            ->unionAll($this->_getNyukaRowsInQuery())
            ->unionAll($this->_getSyukkaRowsOutQuery())
//            ->unionAll($this->_getSyukkaShiziRowsInQuery())
//            ->unionAll($this->_getSyukkaShiziRowsOutQuery());
        ;
        return $query;
    }

    /**
     * 前日棚卸クエリ
     * @return \Cake\ORM\Query
     */
    protected function _getTanaRowsOfDayBeforeInQuery(): Query
    {
        // 前日在庫を抽出
        $params = $this->_params;

        if (isset($params['stock_date'])) {
            $params['date'] = FrozenDate::parse($params['stock_date'])
                ->addDay(-1)
                ->format('Y-m-d');
            unset($params['stock_date']);
        }

        $query = $this->TanaRows->find('search', ['search' => $params]);

        $query
            ->contain(false)
            ->select([
                'date' => $query->expr()->add("DATE_ADD(TanaRows.date, INTERVAL 1 DAY)"),
                'center_id' => 'TanaRows.center_id',
                'location_cd' => 'TanaRows.location_cd',
                'nyuka_date' => 'TanaRows.nyuka_date',
                'vendor_cd' => 'TanaRows.vendor_cd',
                'product_cd' => 'TanaRows.product_cd',
                'origin_id' => 'TanaRows.origin_id',
                'irisuu' => 'TanaRows.irisuu',
                'theory_stock' => 'TanaRows.quantity',
                'actualy_stock' => 0
            ]);

        return $query;
    }

    /**
     * 当日入荷検品済みレコード
     * @return \Cake\ORM\Query
     */
    protected function _getNyukaRowsInQuery(): Query
    {
//        $params = [
//            'nyuka_date' => $this->stockDate,
//            'location_cd' => $this->locationCd,
//            'checked_flg' => 1
//        ];

//        $params = $this->NyukaRows
//            ->filterParams($this->_params);

        $query = $this->NyukaRows
            ->find('search', ['search' => $this->_params]);

        $query
            ->select([
                'date' => 'NyukaRows.nyuka_date',
                'center_id' => 'NyukaRows.center_id',
                'location_cd' => 'NyukaRows.location_cd',
                'nyuka_date' => 'NyukaRows.nyuka_date',
                'vendor_cd' => 'NyukaRows.vendor_cd',
                'product_cd' => 'NyukaRows.product_cd',
                'origin_id' => 'NyukaRows.origin_id',
                'irisuu' => 'NyukaRows.irisuu',
                'theory_stock' => 'NyukaRows.quantity',
                'actualy_stock' => 0
            ])
            ->andWhere(['checked_flg' => 1]);

        return $query;
    }

    /**
     * 当日出荷検品済みレコード
     */
    protected function _getSyukkaRowsOutQuery(): Query
    {
//        $params = [
//            'syukka_date' => $this->stockDate,
//            'from_location_cd' => $this->locationCd,
//            'collect_flg' => 1
//        ];

//        $params = $this->SyukkaRows->filterParams($this->_params);

        $query = $this->SyukkaRows
            ->find('search', ['search' => $this->_params]);

        $query
            ->select([
                'date' => 'SyukkaRows.syukka_date',
                'center_id'   => 'SyukkaRows.center_id',
                'location_cd' => 'SyukkaRows.from_location_cd',
                'nyuka_date' => 'SyukkaRows.nyuka_date',
                'vendor_cd' => 'SyukkaRows.vendor_cd',
                'product_cd' => 'SyukkaRows.product_cd',
                'origin_id' => 'SyukkaRows.origin_id',
                'irisuu' => 'SyukkaRows.irisuu',
                'theory_stock' => $query->expr()->add('SyukkaRows.quantity * -1'),
                'actualy_stock' => 0
            ])
            ->andWhere(['SyukkaRows.collect_flg' => 1]);

        return $query;
    }

//    protected function _params($params) {
//        if (!empty($this->productCd)) {
//            $params['product_cd'] = $this->productCd;
//        }
//        if (!is_null($this->originId)) {
//            $params['origin_id'] = $this->originId;
//        }
//        if (!empty($this->irisuu)) {
//            $params['irisuu'] = $this->irisuu;
//        }
//
//        return $params;
//    }

    /**
     * 加工場からの出荷指示で移動してくる分
     */
    protected function _getSyukkaShiziRowsInQuery(): Query
    {
        // 本部以外の倉庫から出荷指示にて本部に移動してくる分
        $syukkaDate = $this->_params['stock_date'];
        $honbuLocationCd = $this->_params['location_cd'];
        $centerId = $this->_params['center_id'];

        $ichibaLocationCd = '';
        try {
            $ichibaLocationCd = $this->LocationsService->getIchibaLocationCd($centerId);
        } catch (FatalErrorException $e) {
        }


        $query = $this->SyukkaShiziRows->find();

        $query
            ->select([
                'date' => 'SyukkaShiziRows.syukka_date',
                'center_id' => 'SyukkaShiziRows.center_id',
                'location_cd' => $query->expr()->add("'{$honbuLocationCd}'"),
                'nyuka_date' => 'SyukkaShiziRows.nyuka_date',
                'vendor_cd' => 'SyukkaShiziRows.vendor_cd',
                'product_cd' => 'SyukkaShiziRows.product_cd',
                'origin_id' => 'SyukkaShiziRows.origin_id',
                'irisuu' => 'SyukkaShiziRows.irisuu',
                'theory_stock' => 'Allocations.quantity',
                'actualy_stock' => 0
            ])
            ->where([
                'SyukkaShiziRows.syukka_date' => $syukkaDate,
                'SyukkaShiziRows.center_id' => $centerId,
                'SyukkaShiziRows.from_location_cd NOT IN' => array_filter([$honbuLocationCd, $ichibaLocationCd], 'strlen'), // array_filterは空値除去
//                'SyukkaShiziRows.delivery_id IN' => [1, 2, 3, 4],
                'SyukkaShiziRows.delivery_id <>' => 0
            ])
            ->matching('Allocations', function ($q) use ($honbuLocationCd) {
                return $q->where([
                    'Allocations.location_cd' => $honbuLocationCd,
                    'Allocations.quantity >' => 0
                ]);
            });

        return $query;
    }

    protected function _getSyukkaShiziRowsOutQuery(): Query
    {
        // 本部から他倉庫（市場、加工場）に移動する在庫分をマイナス
        $centerId = $this->_params['center_id'];
        $syukkaDate = $this->_params['stock_date'];
        $honbuLocationCd = $this->_params['location_cd'];

        // 本部以外のロケーションCDの配列を生成する
        $soukoLocations = $this->LocationsService->getSoukoLocations($centerId);
        $otherLocations = array_filter($soukoLocations, function($location) use($honbuLocationCd) {
            return $location->cd !== $honbuLocationCd;
        });
        $otherLocationCds = array_map(function($location) {
            return $location->cd;
        }, $otherLocations);

        // 本部から他倉庫に移動になる分をマイナスするためのクエリを生成
        $query = $this->SyukkaShiziRows->find();

        $query
            ->select([
                'date' => 'SyukkaShiziRows.syukka_date',
                'center_id' => 'SyukkaShiziRows.center_id',
                'location_cd' => 'SyukkaShiziRows.from_location_cd',
                'nyuka_date' => 'SyukkaShiziRows.nyuka_date',
                'vendor_cd' => 'SyukkaShiziRows.vendor_cd',
                'product_cd' => 'SyukkaShiziRows.product_cd',
                'origin_id' => 'SyukkaShiziRows.origin_id',
                'irisuu' => 'SyukkaShiziRows.irisuu',
                'theory_stock' => $query->expr()->add('Allocations.quantity * -1'),
                'actualy_stock' => 0
            ])
            ->where([
                'SyukkaShiziRows.syukka_date' => $syukkaDate,
                'SyukkaShiziRows.center_id' => $centerId,
                'SyukkaShiziRows.from_location_cd' => $honbuLocationCd,
//                'SyukkaShiziRows.delivery_id IN' => [1, 2, 3, 4],
                'SyukkaShiziRows.delivery_id <>' => 0
            ])
            ->matching('Allocations', function ($q) use ($otherLocationCds) {
                return $q->where([
                    'Allocations.location_cd IN' => $otherLocationCds,
                    'Allocations.quantity >' => 0
                ]);
            });

        return $query;
    }


    /**
     * 商品・倉庫・消費・入荷日・ベンダー・産地・入数ごとの理論在庫数の算出クエリ
     * @param array $params
     * @return Query
     */
    public function getTheoryStocksQuery(array $params): Query
    {
        $this->_params = $params;

        $unionQuery =
            $this->_getTanaRowsOfDayBeforeInQuery()
            ->unionAll($this->_getNyukaRowsInQuery())
            ->unionAll($this->_getSyukkaRowsOutQuery());

        $query = $this->StockRows->find();

        return $query
            ->select([
//                $this->StockRows->aliasField('date'),
                $this->StockRows->aliasField('center_id'),
                $this->StockRows->aliasField('location_cd'),
                $this->StockRows->aliasField('nyuka_date'),
                $this->StockRows->aliasField('vendor_cd'),
                $this->StockRows->aliasField('product_cd'),
                $this->StockRows->aliasField('origin_id'),
                $this->StockRows->aliasField('irisuu'),
                'StockRows__theory_stock' => $query->func()->sum($this->StockRows->aliasField('theory_stock'))
            ])
            ->from([
                'StockRows' => $unionQuery
            ])
//            ->contain([
//                'Products' => ['fields' => ['name']],
//                'Origins' => ['fields' => ['name']],
//                'Vendors' => ['fields' => ['name']]
//            ])
            ->group([
                $this->StockRows->aliasField('center_id'),
                $this->StockRows->aliasField('location_cd'),
                $this->StockRows->aliasField('nyuka_date'),
                $this->StockRows->aliasField('vendor_cd'),
                $this->StockRows->aliasField('product_cd'),
                $this->StockRows->aliasField('origin_id'),
                $this->StockRows->aliasField('irisuu'),
            ]);
    }
}
