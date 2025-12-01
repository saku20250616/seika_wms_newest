<?php
/**
 * Created by PhpStorm.
 * User: soda
 * Date: 2017/08/28
 * Time: 18:10
 */

namespace App\Event\PrintListener;


use App\Controller\Component\Lib\PrintPath\PrintPath;
use Cake\Event\EventListenerInterface;
use Cake\Log\Log;

class HacchusyoPrintListener extends PrintCSV implements EventListenerInterface
{
    protected $headers = [
        'ベンダー名',
        'バーコード',
        '発注日',
        '入荷予定日',
        'No',
        '商品コード',
        '商品名',
        '等級',
        '産地',
        '入数',
        '数量',
        '備考',
    ];

    public function implementedEvents(): array
    {
        return [
            'Print.out01' => 'printOut',
        ];
    }

    /**
     * @param $event
     * @param string $centerId センターID
     * @param string $hacchuNo 発注書NO
     * @param array $entities 入荷予定行エンティティの配列
     */
    public function printOut($event, $centerId, $hacchuNo, $entities)
    {
        $records = [];
        foreach($entities as $nyukaYoteiRow) {
            if ($nyukaYoteiRow->vendor->fax) {
                $records[] = [
                    $nyukaYoteiRow->vendor->name,
                    $nyukaYoteiRow->hacchu_no,
                    $nyukaYoteiRow->hacchu_date->i18nFormat('yyyyMMdd'),
                    $nyukaYoteiRow->nyuka_yotei_date ? $nyukaYoteiRow->nyuka_yotei_date->i18nFormat('yyyyMMdd') : '',
                    $nyukaYoteiRow->vendor_cd,
                    $nyukaYoteiRow->product_cd,
                    $nyukaYoteiRow->product->name,
                    '',
                    $nyukaYoteiRow->origin ? $nyukaYoteiRow->origin->name : '',
                    $nyukaYoteiRow->irisuu,
                    $nyukaYoteiRow->quantity,
                    $nyukaYoteiRow->note,
                ];
            }
        }

//        $path =  $this->getOutputDir('out01') . $hacchuNo . '.csv';
//        $printPath = new PrintPath($centerId);
        $printPath = PrintPath::create($centerId);
        $path = $printPath->getHacchushoPrintPath() . DS . $hacchuNo . '.csv';

//        Log::debug($path);
//        Log::debug($records);

        if (!empty($records)) {
            $this->outputCSV($records, $path);
        }
    }
}