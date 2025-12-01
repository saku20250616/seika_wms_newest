<?php
namespace App\Controller\Component;

use App\Controller\Component\Lib\Stock\Factory\StockFactory;
use App\Controller\Component\Lib\Stock\Factory\SyukkaShiziRowFactory;
//use App\Controller\Component\Lib\Stock\StockBuilder;
use App\Model\Table\NyukaYoteiRowsTable;
use App\Model\Table\TanaRowsTable;
use Cake\Chronos\Date;
use Cake\Controller\Component;
use Cake\ORM\TableRegistry;

/**
 * StockService component
 */
class StockServiceComponent extends Component
{

    /**
     * Default configuration.
     *
     * @var array
     */
    protected $_defaultConfig = [];

    /**
     * @var NyukaYoteiRowsTable
     */
    protected $NyukaYoteiRows;

    /**
     * @var TanaRowsTable
     */
    protected $TanaRows;

    /**
     * @param array $config
     */
    public function initialize(array $config): void
    {
        $this->NyukaYoteiRows = TableRegistry::getTableLocator()->get('NyukaYoteiRows');

        $this->TanaRows = TableRegistry::getTableLocator()->get('TanaRows');
    }

    public function getStockSyukkaShiziRows($centerId, $locationCd, $syukkaDate)
    {
        $syukkaShiziFactory = new SyukkaShiziRowFactory($syukkaDate);
        $stockFactory = new StockFactory($syukkaShiziFactory);

        $tanaStockResults = $this->findTanaStock($centerId, $locationCd, $syukkaDate);
        $tanaStockArray = $this->getStockWithSyukkaShiziRows($tanaStockResults, $stockFactory);
        $tanaStockResults = null;

        $nyukaYoteiStockResults = $this->findNyukaYoteiStock($centerId, $locationCd, $syukkaDate);
        $nyukaYoteiStockArray = $this->getStockWithSyukkaShiziRows($nyukaYoteiStockResults, $stockFactory);
        $nyukaYoteiStockResults = null;


        // 棚卸と入荷予定をマージして、商品,産地,入数,入荷日順で並び変える
        $stockArray = array_merge($tanaStockArray, $nyukaYoteiStockArray);

        usort($stockArray, function ($a, $b) {
            if ($a->product_cd < $b->product_cd) return -1;
            if ($a->product_cd > $b->product_cd) return 1;
            if ($a->origin_id < $b->origin_id) return -1;
            if ($a->origin_id > $b->origin_id) return 1;
            if ($a->irisuu < $b->irisuu) return -1;
            if ($a->irisuu > $b->irisuu) return 1;
            if ($a->nyuka_date < $b->nyuka_date) return -1;
            if ($a->nyuka_date > $b->nyuka_date) return 1;
            return 0;
        });

        return $stockArray;
    }

//    public function getStockWithSyukkaShiziRows($resultsSet, StockBuilder $builder, $syukkaDate)
    public function getStockWithSyukkaShiziRows($resultsSet, StockFactory $factory)
    {
        $stockArray = [];

        foreach($resultsSet as $entity) {
            $stockArray[] = $factory->create($entity);
        }

        return $stockArray;
    }


    /**
     * @param $centerId
     * @param $stockDate
     * @return mixed
     */
    public function findTanaStock($centerId, $locationCd, $stockDate)
    {
        // 動的に出荷指示行テーブルとアソシエーションを張る
        $this->TanaRows->hasMany('SyukkaShiziRows', [
            'foreignKey' => 'tana_row_id',
            'conditions' => [
                'SyukkaShiziRows.syukka_date' => $stockDate,
                'SyukkaShiziRows.from_location_cd' => $locationCd,
            ],
            'dependent' => false,
            'sort' => ['SyukkaShiziRows.delivery_id' => 'ASC'],
        ]);

        // 前日棚卸クエリオブジェクト

//        $tanaSearchParams = $this->TanaRows->filterParams([
//            'center_id' => $centerId,
//            'location_cd' => $locationCd,
//            'date' => Date::parse($stockDate)->addDay(-1)
//        ]);

        $tanaSearchParams = [
            'center_id' => $centerId,
            'location_cd' => $locationCd,
            'date' => Date::parse($stockDate)->addDay(-1)
        ];

        $tanaRowsResults = $this->TanaRows
            ->find('search', ['search' => $tanaSearchParams])
            ->contain([
                'Products',
                'Vendors',
                'Origins',
                'SyukkaShiziRows' => ['Allocations']
            ]);

        return $tanaRowsResults;
    }

    /**
     * @param $centerId
     * @param $locationCd
     * @param $stockDate
     * @return mixed
     */
    public function findNyukaYoteiStock($centerId, $locationCd, $stockDate)
    {
        // 動的に出荷指示行テーブルとアソシエーションを張る
        $this->NyukaYoteiRows->hasMany('SyukkaShiziRows', [
            'foreignKey' => 'nyuka_yotei_row_id',
            'conditions' => [
                'SyukkaShiziRows.syukka_date' => $stockDate,
                'SyukkaShiziRows.from_location_cd' => $locationCd,
            ],
            'dependent' => false,
            'sort' => ['SyukkaShiziRows.delivery_id' => 'ASC'],
        ]);

//        $nyukaYoteiSearchParams = $this->NyukaYoteiRows->filterParams([
//            'center_id' => $centerId,
//            'location_cd' => $locationCd,
//            'nyuka_yotei_date' => Date::parse($stockDate)
//        ]);

        $nyukaYoteiSearchParams = [
            'center_id' => $centerId,
            'location_cd' => $locationCd,
            'nyuka_yotei_date' => Date::parse($stockDate)
        ];

        $nyukaYoteiRowsResults = $this->NyukaYoteiRows
            ->find('search', ['search' => $nyukaYoteiSearchParams])
            ->contain([
                'Products',
                'Vendors',
                'Origins',
                'SyukkaShiziRows' => ['Allocations']
            ]);

        return $nyukaYoteiRowsResults;
    }
}
