<?php
/**
 * Created by PhpStorm.
 * User: soda
 * Date: 2017/08/28
 * Time: 23:31
 */

namespace App\Event\PrintListener;

use App\Controller\Component\Lib\PrintPath\PrintPath;
use Cake\Event\EventListenerInterface;
use Cake\ORM\TableRegistry;

class TanzakuPrintListener extends PrintCSV implements EventListenerInterface
{
    protected $headers = [
        '入荷日',
        'バーコードNo',
        'ベンダー名',
        '品名',
        '産地',
        '入数',
        '数量',
        '備考',
    ];
    private mixed $printerId;

    public function __construct($printerId = null)
    {
        $this->printerId = $printerId;
    }

    /**
     * Returns a list of events this object is implementing. When the class is registered
     * in an event manager, each individual method will be associated with the respective event.
     *
     * ### Example:
     *
     * ```
     *  public function implementedEvents()
     *  {
     *      return [
     *          'Order.complete' => 'sendEmail',
     *          'Article.afterBuy' => 'decrementInventory',
     *          'User.onRegister' => ['callable' => 'logRegistration', 'priority' => 20, 'passParams' => true]
     *      ];
     *  }
     * ```
     *
     * @return array associative array or event key names pointing to the function
     * that should be called in the object when the respective event is fired
     */
    public function implementedEvents(): array
    {
        return [
            'Model.afterSave' => 'printTanzaku'
        ];
    }

    /**
     * @param $event
     * @param $entity
     */
    public function printTanzaku($event, $entity)
    {
        if ($this->printCheck($entity)) {

            $this->printOut($entity);

        }
    }

    public function printCheck($entity)
    {
        return ($entity->isNew() && $entity->getOriginal('checked_flg'))
            || ($entity->get('checked_flg') && !$entity->getOriginal('checked_flg'));
    }

    /**
     * @param $entity
     * @return false|void
     * @throws \Exception
     */
    public function printOut($entity)
    {
        $nyukaRowsTable = TableRegistry::getTableLocator()->get('NyukaRows');
        $entity = $nyukaRowsTable->get($entity->id, [
            'contain' => [
                'Products',
                'Vendors',
                'Origins',
                'NyukaYoteiRows' => ['OriginVendors']
            ]
        ]);

        $records = [
        ];

        $barcode =  $entity->nyuka_date->i18nFormat('yyyyMMdd')
            . $entity->vendor_cd
            . $entity->product_cd
            . sprintf("%03d", $entity->origin_id)
            . sprintf("%03d", $entity->irisuu);

        $loopNum = $entity->tanzaku_num;
        // 2019-08-27 市場持ち帰りの場合の入荷日は、元の市場での入荷日とする
        if ($this->_isMochikaeri($entity)) {
            // ToDo 市場での入荷日を短冊の入荷日とする
            $nyukaDate = $this->_originalNyukaDate($entity);
        } else {
            $nyukaDate = $entity->nyuka_date->i18nFormat('yyyyMMdd');
        }
        // ここまで

        if (! $loopNum ) {
            return false;
        }

        for($i = 0; $i < $loopNum; $i++) {
            // ベンダ名は略称が設定されていれば略称で出力
            $vendor = $entity->has('nyuka_yotei_row') && $entity->nyuka_yotei_row->has('origin_vendor') ?
                $entity->nyuka_yotei_row->origin_vendor : $entity->vendor;
            $records[] = [
                $nyukaDate,
                $barcode,
                $vendor->short_name ?: $vendor->name,
                $entity->product->name,
                $entity->origin ? $entity->origin->name : '',
                $entity->irisuu,
                '',
                $entity->note,
            ];
        }

        $csvName = $entity->nyuka_date->i18nFormat('yyyyMMdd') . $entity->vendor_cd . time() . sprintf("%04d", rand(0, 9999)) . ".csv";

//        $path = $this->getOutputDir('out02') . $csvName;

        /* 2021-09-10 イレギュラー処理　福岡エンター中間での入荷検品時のみ印刷先を中間に */
//        $printPath = new PrintPath($entity->center_id);
        if ($this->printerId) {
            $printPath = PrintPath::createFromPrintId($this->printerId);
        } else {
            $printPath = PrintPath::create($entity->center_id, $entity->location_cd);
        }
        $path = $printPath->getTanzakuPrintPath() . DS . $csvName;

        $this->outputCSV($records, $path);
    }

    /**
     * 市場持ち帰りの入荷エンティティであるか？
     * @param \Cake\Datasource\EntityInterface $entity
     * @return false|int
     */
    private function _isMochikaeri(\Cake\Datasource\EntityInterface $entity)
    {
        return preg_match('/^9999/', $entity->hacchu_no);
    }

    private function _originalNyukaDate(\Cake\Datasource\EntityInterface $entity)
    {
        $tableLocator = TableRegistry::getTableLocator();
        // 持帰入荷予定⇒ 出荷指示 ⇒ 市場入荷予定 と遡り、市場の入荷検品レコード取得
        $nyukaYoteiRowsTable = $tableLocator->get('NyukaYoteiRows');
        $syukkaShiziRowsTable = $tableLocator->get('SyukkaShiziRows');

        $mochikaeriYoteiRow = $nyukaYoteiRowsTable->get($entity->nyuka_yotei_row_id);

        $syukkaShiziRow = $syukkaShiziRowsTable->find()
            ->where(['mochikaeri_yotei_row_id' => $mochikaeriYoteiRow->id])
            ->firstOrFail();

        if ($syukkaShiziRow->nyuka_yotei_row_id) {
            $nyukaYoteiRow = $nyukaYoteiRowsTable->get($syukkaShiziRow->nyuka_yotei_row_id);
            return $nyukaYoteiRow->nyuka_yotei_date->i18nFormat('yyyyMMdd');;
        } elseif ($syukkaShiziRow->tana_row_id) {
            $tanaRowsTable = $tableLocator->get('TanaRows');
            $tanaRow = $tanaRowsTable->get($syukkaShiziRow->tana_row_id);
            return $tanaRow->nyuka_date->i18nFormat('yyyyMMdd');
        }
    }
}
