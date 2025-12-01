<?php

namespace App\Controller\Component;

use App\Controller\Component\Lib\PrintPath\PrintPath;
use Cake\Controller\Component;
use Cake\Core\Configure;

/**
 * @property \App\Controller\Component\CsvComponent $Csv
 */
class PrintTanzakuServiceComponent extends Component
{
    public $components = ['Csv'];

    /**
     * @param $dataRows
     * @param $options
     * @return void
     * @throws \Exception
     */
    public function printOut($dataRows, $options): void
    {
        $headerRow = [
            '入荷日',
            'バーコードNo',
            'ベンダー名',
            '品名',
            '産地',
            '入数',
            '数量',
            '備考',
        ];

        $csvFileName = time() . ".csv";
//        $path = Configure::read('SeikaSystem.print.path.out03');

        /* 2021-09-10 福岡中間への印刷対応 */
        $centerId = $options['center_id'];
        $locationCd = $options['location_cd'] ?? null;
//        $printPath = new PrintPath($centerId);
        // 印刷先（CSVファイル出力先）
        if (!empty($options['printer_id'])) {
            $printPath = PrintPath::createFromPrintId($options['printer_id']);
        } else {
            $printPath = PrintPath::create($centerId, $locationCd);
        }
        $path = $printPath->getTanaTanzakuPrintPath();

        $csvData = array_merge([ $headerRow ], $dataRows);

        $this->Csv->output($csvData, $path . DS . $csvFileName);
    }
}