<?php
/**
 * Created by PhpStorm.
 * User: soda
 * Date: 2017/10/08
 * Time: 9:57
 */

namespace App\Event\PrintListener;


use App\Controller\Component\Lib\PrintPath\PrintPath;
use Cake\Event\EventListenerInterface;

class IchibanaiSyuhinIdouListPrintListener extends PrintCSV implements EventListenerInterface
{
    protected $headers = [
        'ベンダー名',
        '商品名',
        '等級',
        'サイズ',
        '産地',
        '入数',
        '数量',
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
            'Print.out09' => 'printOut',
        ];
    }

    /**
     * @param $event
     * @param string $centerId センターID
     * @param string $date 入荷予定日
     * @param array $entities 入荷予定行エンティティの配列
     */
    public function printOut($event, $centerId, $file, $entities)
    {
        foreach($entities as $nyukaYoteiRow) {
            foreach($nyukaYoteiRow->nyuka_yotei_uchiwake_rows as $uchiwakeRow) {
                $records[] = [
                    $nyukaYoteiRow->vendor->name,
                    $nyukaYoteiRow->product->name,
                    $uchiwakeRow->grade,
                    $uchiwakeRow->size,
                    $nyukaYoteiRow->origin ? $nyukaYoteiRow->origin->name : '',
                    $nyukaYoteiRow->irisuu,
                    $uchiwakeRow->quantity,
                ];
            }

        }

//        $path =  $this->getOutputDir('out09') . $file;
//        $printPath = new PrintPath($centerId);
        $printPath = PrintPath::create($centerId);
        $path = $printPath->getIchibanaiSyuhinIdouhyouPrintPath() . DS . $file;

        if (!empty($records)) {
            $this->outputCSV($records, $path);
        }
    }
}