<?php
namespace App\Controller\Component;

use App\Model\Entity\SyukkaShiziRow;
use App\Model\Table\LocationsTable;
use Cake\Controller\Component;
use Cake\Log\Log;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\Query;
//use Cake\ORM\TableRegistry;

/**
 * PrintNidashihyoServiceComponent component
 */
class PrintNidashihyoServiceComponent extends Component
{
    use LocatorAwareTrait;

    /**
     * Default configuration.
     *
     * @var array
     */
    protected $_defaultConfig = [];

    /**
     * @param array $params
     * @return callable|false|mixed
     * @throws \Exception
     */
    public function createNidashihyoData(array $params)
    {
        try {
            return $this->fetchTable('SyukkaShiziRows')->getConnection()->transactional(function () use ($params) {
                $syukkaShiziRowsEntities = $this->getSyukkaShiziRows($params);
                $data =  $this->convertToPrintData($syukkaShiziRowsEntities);
                // 出荷指示行エンティティに新たな行番号が指定されているので、保存
                $this->fetchTable('SyukkaShiziRows')->saveMany($syukkaShiziRowsEntities);

                return $data;
            });
        } catch (\Exception $e) {
            Log::error($e);
            throw new \Exception('荷出表データの生成時にエラーが発生しました。');
        }
    }

//    /**
//     * 出荷指示テーブル取得
//     *
//     * @return \Cake\ORM\Table
//     */
//    private function getSyukkaShiziRowsTable()
//    {
//        return TableRegistry::getTableLocator()
//            ->get('SyukkaShiziRows');
//    }

    /**
     * 荷出表の元になる出荷指示を取得
     *
     * @param array $params
     * @return array|Query
     */
    private function getSyukkaShiziRows(array $params)
    {
        $syukkaShiziRowsTable = $this->fetchTable('SyukkaShiziRows');

        $query = $syukkaShiziRowsTable
            ->find();

        return $query
            ->find('search', ['search' => $params])
            ->enableAutoFields(true)
            ->select([
                'SyukkaShiziRows__type' => $query->expr()
                    ->case()
                    ->when($query->expr()->add(['SyukkaShiziRows.hacchu_no IS' => null]))
                    ->then(1)
                    ->else(2)
            ])
            ->where(['SyukkaShiziRows.delivery_id <>' => 0])
            ->contain([
                'Products',
                'Vendors',
                'Origins',
                'Allocations' => function (Query $q) {
                    // 店舗の割り当て分のみを取得
                    return $q->matching('Locations', function (Query $q) {
                        return $q->where(['Locations.type' => LocationsTable::LOCATION_TYPE_TENPO]);
                    });
                }
            ])
            ->order([
                'SyukkaShiziRows.delivery_id' => 'ASC',
                'SyukkaShiziRows.from_location_cd' => 'ASC',
                'SyukkaShiziRows__type' => 'ASC',    // 在庫、予定順,
                'SyukkaShiziRows.vendor_cd' => 'ASC',
//                'SyukkaShiziRows.delivery_id' => 'ASC',
                'SyukkaShiziRows.product_cd' => 'ASC',
                'SyukkaShiziRows.irisuu' => 'ASC',
                'SyukkaShiziRows.origin_id' => 'ASC'
            ]);
    }

    /**
     * @param $entities
     * @return array
     */
    private function convertToPrintData($entities)
    {
        $resultData = [];

        // 2018-10-26 リフト出荷指示の番号順と同じになるように番号付け変更
        $no = 1;
        /**
         * @var  int $i
         * @var  SyukkaShiziRow $entity
         */
        foreach ($entities as $i => $entity) {
            $total = $this->calculateTotalQuantity($entity->allocations);
            if ($total > 0) {
                $binName = $this->binName($entity->delivery_id);
                $resultData[$binName][] = [
                    'bin' => $this->binName($entity->delivery_id),
                    'syukka_date' => $entity->syukka_date->i18nFormat('yyyyMMdd'),
                    'no' => $no,
                    'zaiko_kubun' => $entity->zaikoKubunName(),
                    'vendor' => $entity->vendor ? $entity->vendor->name : '',
                    'product' => $entity->product ? $entity->product->name : '',
                    'origin' => $entity->has('origin') ? $entity->origin->name : '',
                    'irisu' => $entity->irisuu,
                    'qty' => $total,
                    'bikou' => $entity->nyuka_date->i18nFormat('yyyyMMdd'),
                ];
                // 印刷行番号をセット
                $entity->print_row_no = $no;
                $no++;
            }
        }

        return $resultData;
    }

    private function binName(int $deliveryId)
    {
        switch ($deliveryId) {
            case 1: return '早朝便';
            case 2: return '2便';
            case 3: return '3便';
            case 4: return '4便';
            case 5: return 'その他便';
            case 6: return '横便';
            case 99: return '中止';
            default: return '';
        }
    }

    /**
     * 店ごとの振分指示の合計を取得
     * @param $allocations
     * @return int
     */
    private function calculateTotalQuantity($allocations)
    {
        $total = 0;
        foreach ($allocations as $allocation) {
            $total += $allocation->quantity;
        }
        return $total;
    }
}
