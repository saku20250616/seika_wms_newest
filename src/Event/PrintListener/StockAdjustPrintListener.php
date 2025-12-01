<?php
/**
 * Created by PhpStorm.
 * User: soda
 * Date: 2017/10/08
 * Time: 9:57
 */

namespace App\Event\PrintListener;


use Cake\Event\EventListenerInterface;

class StockAdjustPrintListener extends PrintCSV implements EventListenerInterface
{
    protected $headers = [
        '棚卸日',
        'ベンダー名',
        '入荷日',
        '商品名',
        '産地',
        '入数',
        '在庫数',
        '棚卸数',
        '差異数',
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
            'Print.out11' => 'printOut',
        ];
    }

    /**
     * @param $event
     * @param string $date 入荷予定日
     * @param array $entities 入荷予定行エンティティの配列
     */
    public function printOut($event, $file, $entities)
    {
        foreach($entities as $stock) {
            $records[] = [
                $stock->date->i18nFormat('yyyyMMdd'),
                $stock->vendor->name,
                $stock->nyuka_date->i18nFormat('yyyyMMdd'),
                $stock->product ? $stock->product->name : '',
                $stock->origin ? $stock->origin->name : '',
                $stock->irisuu,
                $stock->theory_stock,
                $stock->actualy_stock,
                $stock->theory_stock - $stock->actualy_stock,
            ];
        }

        $path =  $this->getOutputDir('out11') . $file;

        if (!empty($records)) {
            $this->outputCSV($records, $path);
        }
    }
}