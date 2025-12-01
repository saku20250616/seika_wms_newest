<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/10/08
 * Time: 9:51
 */

namespace App\Controller\Component\Lib\Jisseki;

use App\Controller\Component\ExportInterface;
use App\Controller\Component\Lib\UploadPath\UploadPath;
use Cake\ORM\Query;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;

/**
 * Class TanaJissekiData
 * @package App\Controller\Component\Lib\Jisseki
 * @property ExportInterface $exporter
 * @property Table $TanaRows
 */
class TanaJissekiData implements JissekiOutput
{
    protected ExportInterface $exporter;

    protected Table $TanaRows;

    protected array $headerColumns = [
        'エリアコード',
        '倉庫コード',
        '商品コード',
        '品名',
        '産地',
        '産地名',
        '入数',
        '棚卸ケース数',
        '区分',
        '入荷日'
    ];

    public function __construct(ExportInterface $exporter)
    {
        $this->exporter = $exporter;
        $this->TanaRows = TableRegistry::getTableLocator()->get('TanaRows');
    }

    /**
     * @param string $centerId
     * @param string $tanaDate
     * @return array
     */
    public function getData(string $centerId, string $tanaDate): array
    {
//        return array_merge(
//            [ $this->headerColumns ],
//            $this->getBody($centerId, $tanaDate)
//        );
        return $this->getBody($centerId, $tanaDate);
    }

    /**
     * @param string $centerId
     * @param string $tanaDate
     * @return array
     */
    public function getBody(string $centerId, string $tanaDate): array
    {
        $query = $this->getQuery($centerId, $tanaDate);

        return $query
            ->map(function($entity) {
                return [
                    sprintf('%03d', $entity->center_id),
                    sprintf('%03d', $entity->location->no),
                    $entity->product_cd,
                    $entity->has('product') ? $entity->product->name : '',
                    $entity->origin_id,
                    $entity->has('origin') ? $entity->origin->name : '',
                    $entity->irisuu,
                    $entity->quantity,
                    0,
                    $entity->nyuka_date->i18nFormat('yyyyMMdd'),
                ];
            })
            ->toArray();
    }

    /**
     * @param $centerId
     * @param $tanaDate
     * @return \Cake\ORM\Query
     */
    public function getQuery($centerId, $tanaDate): Query
    {
        $subQuery = $this
            ->TanaRows
            ->find()
            ->select([
                'center_id' => 'TanaRows.center_id',
                'location_cd' => 'TanaRows.location_cd',
                'product_cd' => 'TanaRows.product_cd',
                'origin_id' => 'TanaRows.origin_id',
                'irisuu' => 'TanaRows.irisuu',
                'quantity' => 'TanaRows.quantity',
                'nyuka_date' => 'TanaRows.nyuka_date',
            ])
            ->contain(false)
            ->where([
                'TanaRows.center_id' => $centerId,
                'TanaRows.date' => $tanaDate
            ]);

        $query = $this->TanaRows->find();

        return $query
            ->select([
                'TanaRows.center_id',
                'Locations.no',
                'TanaRows.product_cd',
                'Products.name',
                'TanaRows.origin_id',
                'Origins.name',
                'TanaRows.irisuu',
                'TanaRows.nyuka_date',
                'TanaRows__quantity' => $query->func()->sum('TanaRows.quantity'),
            ])
            ->from([
                'TanaRows' => $subQuery
            ])
            ->contain(['Products', 'Origins', 'Locations'])
            ->group([
                'TanaRows.center_id',
                'Locations.no',
                'TanaRows.product_cd',
                'Products.name',
                'TanaRows.origin_id',
                'Origins.name',
                'TanaRows.irisuu',
                'TanaRows.nyuka_date',
            ])
            ->order([
                'TanaRows.center_id',
                'TanaRows.location_cd',
                'TanaRows.product_cd',
                'TanaRows.origin_id',
                'TanaRows.irisuu',
                'TanaRows.nyuka_date'
            ]);
    }


    /**
     * 棚卸実績ファイル出力
     * @param string $centerId
     * @param string $outputDate
     * @return void
     * @throws \Exception
     */
    public function output(string $centerId, string $outputDate): void
    {
        $this->exporter->output(
            $this->getData($centerId, $outputDate),
            $this->getOutputPath($centerId)
        );
    }

    /**
     * 棚卸実績ファイルの出力先フルパス
     * @param string $centerId
     * @return string
     * @throws \Exception
     */
    protected function getOutputPath(string $centerId): string
    {
        $uploadPath = new UploadPath($centerId);
        return $uploadPath->getTanaJissekiDataFilePath();
    }
}
