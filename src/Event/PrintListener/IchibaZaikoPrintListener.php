<?php
/**
 * Created by PhpStorm.
 * User: soda
 * Date: 2017/10/09
 * Time: 20:41
 */

namespace App\Event\PrintListener;

use Cake\Event\EventListenerInterface;

class IchibaZaikoPrintListener extends PrintCSV implements EventListenerInterface
{
    protected $headers = [
        '棚卸日',
        'ベンダー名',
        '入荷日',
        '商品名',
        '産地',
        '入数',
        '数量',
        '備考',
        'バーコードNo'
    ];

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
            'Print.out10' => 'printOut',
        ];
    }

    /**
     * @param $event
     * @param $file
     * @param $tanaDate 棚卸日8桁数値
     * @param $entities レコード行配列
     */
    public function printOut($event, $file, $tanaDate, $entities)
    {
        foreach($entities as $entity) {
            $barcode = $entity->nyuka_date->i18nFormat('yyyyMMdd')
                . $entity->vendor_cd
                . $entity->product_cd
                . sprintf("%02d", $entity->origin_id)
                . sprintf("%02d", $entity->irisuu);

            $records[] = [
                $tanaDate,
                $entity->vendor->name,
                $entity->nyuka_date->i18nFormat('yyyyMMdd'),
                $entity->product->name,
                $entity->origin ? $entity->origin->name : '',
                $entity->irisuu,
                $entity->stock,
                '',
                $barcode,
            ];
        }

        $path =  $this->getOutputDir('out10') . $file;

        if (!empty($records)) {
            $this->outputCSV($records, $path);
        }
    }
}