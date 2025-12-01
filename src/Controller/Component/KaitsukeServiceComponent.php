<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/09/20
 * Time: 12:01
 */

namespace App\Controller\Component;


use App\Exception\AppSaveErrorException;
use App\Model\Entity\KeppinRow;
use App\Model\Table\HacchuRowsTable;
use App\Model\Table\KaitsukeAssociationsTable;
use App\Model\Table\KeppinRowsTable;
use Cake\Controller\Component;
use Cake\Core\Exception\Exception;
use Cake\Error\FatalErrorException;
use Cake\ORM\TableRegistry;

/**
 * Class KaitsukeServiceComponent
 * @property KeppinRowsTable KeppinRows
 * @property HacchuRowsTable HacchuRows
 * @property KaitsukeAssociationsTable KaitsukeAssociations
 * @package App\Controller\Component
 */
class KaitsukeServiceComponent extends Component
{
    public function initialize(array $config): void
    {
        $this->KeppinRows = TableRegistry::getTableLocator()->get('KeppinRows');
        $this->HacchuRows = TableRegistry::getTableLocator()->get('HacchuRows');
        $this->KaitsukeAssociations = TableRegistry::getTableLocator()->get('KaitsukeAssociations');
    }

    /**
     * @param array $formData
     * @throws \Exception
     */
    public function commitHacchu(array $formData)
    {
        $this->HacchuRows->getConnection()->transactional(function () use ($formData) {
            foreach ($formData as $rowData) {
                $keppinRow = $this->KeppinRows
                    ->find()
                    ->contain(false)
                    ->where(['id' => $rowData['id']])
                    ->firstOrFail();
                $hacchuRow = $this->createHacchuRowByKeppinRow($keppinRow);
                $this->KaitsukeAssociations->associateKeppinRowAndHacchuRow($keppinRow, $hacchuRow);
            }
            return true;
        });
    }

    /**
     * 欠品エンティティから発注レコード保存
     * @param KeppinRow $keppinRow
     * @return \App\Model\Entity\HacchuRow
     */
    private function createHacchuRowByKeppinRow(KeppinRow $keppinRow)
    {
        $hacchuRow = $this->HacchuRows->newEntity();
        $hacchuRow->center_id = $keppinRow->center_id;
        $hacchuRow->vendor_cd = $keppinRow->vendor_cd;
        $hacchuRow->hacchu_date = $keppinRow->syukka_date;
        $hacchuRow->nyuka_yotei_date = $keppinRow->syukka_date;
        $hacchuRow->product_cd = $keppinRow->product_cd;
        $hacchuRow->origin_id = $keppinRow->origin_id;
        $hacchuRow->irisuu = $keppinRow->irisuu;
        $hacchuRow->quantity = $keppinRow->order_quantity;

        if (!$this->HacchuRows->save($hacchuRow)) {
            throw new AppSaveErrorException('発注レコードの生成エラー', $hacchuRow->errors());
        }

        return $hacchuRow;
    }
}