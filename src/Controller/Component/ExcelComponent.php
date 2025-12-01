<?php
/**
 * Created by PhpStorm.
 * User: soda
 * Date: 2018/06/22
 * Time: 17:56
 */

namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\Log\Log;
use JetBrains\PhpStorm\NoReturn;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx as Reader;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExcelComponent extends Component
{
    /**
     * エクセルファイルのアクティブシートを読んで配列で取得する
     *
     * @param string $filepath
     * @return array
     * @throws \PhpOffice\PhpSpreadsheet\Reader\Exception
     */
    public function load(string $filepath): array
    {
        $reader = new Reader();
        $spreadsheet = $reader->load($filepath);

        return $spreadsheet->getActiveSheet()->toArray(null, true, true);
    }

    /**
     * エクセルファイルとしてダウンロードさせる
     *
     * @param array $rowArray 配列データ
     * @param string $fileName ダウンロードファイル名
     * @param callable|null $callback シートになにか処理する場合にコールバック関数を指定
     * @throws \PhpOffice\PhpSpreadsheet\Exception
     */
    public function export(array $rowArray, string $fileName, callable $callback = null): void
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->fromArray(
            $rowArray,
            null,
            'A1',
            true
        );

        if ($callback) {
            $callback($sheet);
        }

        $writer = new Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'. $fileName.'"');
        header('Cache-Control: max-age=0');

        // If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');
        // If you're serving to IE over SSL, then the following may be needed
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
        header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header('Pragma: public'); // HTTP/1.0

        $writer->save('php://output');
        exit;
    }
}
