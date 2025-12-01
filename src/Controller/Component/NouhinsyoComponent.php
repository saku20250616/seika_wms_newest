<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/10/18
 * Time: 13:27
 */

namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\Database\Expression\QueryExpression;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\Query;
use Cake\ORM\TableRegistry;

/**
 * Class NouhinsyoComponent
 * @package App\Controller\Component
 * @property \App\Model\Table\NyukaRowsTable $NyukaRows
 * @property \App\Model\Table\IchibaKenpinRowsTable $IchibaKenpinRows
 * @property \App\Model\Table\NouhinRowsTable $NouhinRows
 */
class NouhinsyoComponent extends Component
{
    use LocatorAwareTrait;

    public function initialize(array $config): void
    {
        $this->NyukaRows = $this->fetchTable('NyukaRows');
        $this->IchibaKenpinRows = $this->fetchTable('IchibaKenpinRows');
        $this->NouhinRows = $this->fetchTable('NouhinRows');
    }

    public function getRows(array $params)
    {
        list($centerId, $nyukaDate, $vendorCd) = $this->parseParams($params);

        $subQuery = $this->getUnionTotalSubQuery($centerId, $nyukaDate, $vendorCd);

        return $this->NouhinRows
            ->find()
            ->from(['NouhinRows' => $subQuery])
            ->select([
                'NouhinRows__id' => 'T1.id',
                'NouhinRows.center_id',
                'NouhinRows.nyuka_date',
                'NouhinRows.vendor_cd',
                'NouhinRows.product_cd',
                'NouhinRows.origin_id',
                'NouhinRows.irisuu',
                'NouhinRows__total' => 'NouhinRows.quantity',
                'NouhinRows__quantity' => 'T1.quantity',
                'NouhinRows__unit_price' => 'T1.unit_price',
                'NouhinRows__note' => 'T1.note',
                'Products.name',
                'Origins.name'
            ])
            ->contain(['Products', 'Origins'])
            ->join([
                    'type' => 'LEFT',
                    'table' => 't_nouhin_rows',
                    'alias' => 'T1',
                    'conditions' => 'NouhinRows.center_id=T1.center_id' .
                        " AND NouhinRows.nyuka_date=T1.nyuka_date" .
                        " AND NouhinRows.vendor_cd=T1.vendor_cd" .
                        " AND NouhinRows.product_cd=T1.product_cd" .
                        " AND NouhinRows.origin_id=T1.origin_id" .
                        " AND NouhinRows.irisuu=T1.irisuu"
            ])
            ->order([
                'NouhinRows.center_id',
                'NouhinRows.nyuka_date',
                'NouhinRows.product_cd',
                'NouhinRows.irisuu',
                'NouhinRows.origin_id',
                'T1.id' => 'asc'
            ])
            ->all();
    }

    protected function parseParams(array $params)
    {
        extract($params);

        if (!isset($center_id, $date_from, $date_to, $vendor_cd)) {
            throw new \InvalidArgumentException('無効なパラメータです');
        }

        return [
            $center_id,
            [
                $date_from,
                $date_to,
            ],
            $vendor_cd
        ];
    }

    protected function getUnionTotalSubQuery($centerId, $nyukaDate, $vendorCd)
    {
        $nyukaSubQuery = $this->getNyukaRowsSubQuery($centerId, $nyukaDate, $vendorCd);
        $ichibaKenpinSubQuery = $this->getIchibaKenpinRowsSubQuery($centerId, $nyukaDate, $vendorCd);

        $nouhinRowsSubQuery = $this->NouhinRows->find();


        $nouhinRowsSubQuery
            ->select([
                'center_id' => 'NouhinRows.center_id',
                'nyuka_date' => 'NouhinRows.nyuka_date',
                'vendor_cd' => 'NouhinRows.vendor_cd',
                'product_cd' => 'NouhinRows.product_cd',
                'origin_id' => 'NouhinRows.origin_id',
                'irisuu' => 'NouhinRows.irisuu',
                'quantity' => '0'
            ])
            ->where([
                'NouhinRows.center_id' => $centerId,
                'NouhinRows.vendor_cd' => $vendorCd
            ])
            ->where(function(QueryExpression $exp, Query $q) use($nyukaDate) {
                return $exp->between('NouhinRows.nyuka_date', $nyukaDate[0], $nyukaDate[1]);
            })
            ->unionAll($nyukaSubQuery)
            ->unionAll($ichibaKenpinSubQuery);


        $query = $this->NouhinRows->find();

        return $query
            ->from(['NouhinRows' => $nouhinRowsSubQuery])
            ->select([
                'center_id' => 'NouhinRows.center_id',
                'nyuka_date' => 'NouhinRows.nyuka_date',
                'vendor_cd' => 'NouhinRows.vendor_cd',
                'product_cd' => 'NouhinRows.product_cd',
                'origin_id' => 'NouhinRows.origin_id',
                'irisuu' => 'NouhinRows.irisuu',
                'quantity' => $query->func()->sum('NouhinRows.quantity'),
            ])
            ->group([
                'NouhinRows.center_id',
                'NouhinRows.nyuka_date',
                'NouhinRows.vendor_cd',
                'NouhinRows.product_cd',
                'NouhinRows.origin_id',
                'NouhinRows.irisuu'
            ]);
    }

    protected function getNyukaRowsSubQuery($centerId, $nyukaDate, $vendorCd)
    {
        $subQuery = $this->NyukaRows->find();

        return $subQuery
            ->select([
                'center_id' => 'NyukaRows.center_id',
                'nyuka_date' => 'NyukaRows.nyuka_date',
                'vendor_cd' => 'NyukaRows.vendor_cd',
                'product_cd' => 'NyukaRows.product_cd',
                'origin_id' => 'NyukaRows.origin_id',
                'irisuu' => 'NyukaRows.irisuu',
                'quantity' => $subQuery->func()->sum('NyukaRows.quantity'),
            ])
            ->where([
                'NyukaRows.center_id' => $centerId,
//                'NyukaRows.nyuka_date ? AND ?' => $nyukaDate,
                'NyukaRows.vendor_cd' => $vendorCd,
                'NyukaRows.hacchu_no NOT LIKE' => '9999%'   // ToDo 持ち帰り分を省くための条件だが本来は入荷予定の倉庫が市場でないにすべき？
            ])
            ->where(function(QueryExpression $exp, Query $q) use($nyukaDate) {
                return $exp->between('NyukaRows.nyuka_date', $nyukaDate[0], $nyukaDate[1]);
            })
            ->group([
                'NyukaRows.center_id',
                'NyukaRows.nyuka_date',
                'NyukaRows.vendor_cd',
                'NyukaRows.product_cd',
                'NyukaRows.origin_id',
                'NyukaRows.irisuu'
            ]);
    }

    protected function getIchibaKenpinRowsSubQuery($centerId, $nyukaDate, $vendorCd)
    {
        $subQuery = $this->IchibaKenpinRows->find();

        return $subQuery
            ->select([
                'center_id' => 'IchibaKenpinRows.center_id',
                'nyuka_date' => 'IchibaKenpinRows.syukka_date',
                'vendor_cd' => 'IchibaKenpinRows.vendor_cd',
                'product_cd' => 'IchibaKenpinRows.product_cd',
                'origin_id' => 'IchibaKenpinRows.origin_id',
                'irisuu' => 'IchibaKenpinRows.irisuu',
                'quantity' => $subQuery->func()->sum('IchibaKenpinRows.quantity'),
            ])
            ->where([
                'IchibaKenpinRows.center_id' => $centerId,
//                'IchibaKenpinRows.syukka_date BETWEEN ? AND ?' => $nyukaDate,
                'IchibaKenpinRows.vendor_cd' => $vendorCd,
                'IchibaKenpinRows.nyuka_yotei_flg' => 1
            ])
            ->where(function(QueryExpression $exp, Query $q) use($nyukaDate) {
                return $exp->between('IchibaKenpinRows.nyuka_date', $nyukaDate[0], $nyukaDate[1]);
            })
            ->group([
                'IchibaKenpinRows.center_id',
                'IchibaKenpinRows.nyuka_date',
                'IchibaKenpinRows.vendor_cd',
                'IchibaKenpinRows.product_cd',
                'IchibaKenpinRows.origin_id',
                'IchibaKenpinRows.irisuu'
            ]);
    }
}
