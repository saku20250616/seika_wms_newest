<?php
/**
 * Created by PhpStorm.
 * User: soda
 * Date: 2017/08/28
 * Time: 18:08
 */

namespace App\Event\PrintListener;


use Cake\Core\Configure;
use Cake\Error\FatalErrorException;
use Cake\Log\Log;
use League\Csv\Writer;

abstract class PrintCSV
{
    protected $headers = [];

    public function outputCSV(array $records, $path)
    {
//        $writer = Writer::createFromPath($path, 'w');
//        $writer->insertAll($records);
        try {
            $writer = Writer::createFromFileObject(new \SplTempFileObject());

            if ($this->headers) {
                $writer->insertOne($this->headers);
            }

            $writer->insertAll($records);

            $file = new \SplFileObject($path, 'w');

            $file->fwrite(mb_convert_encoding($writer->__toString(), 'SJIS-win', 'UTF-8'));

            // 権限変更
            chmod($path, 0777);

        } catch(\RuntimeException $e) {
            Log::write('error', '印刷CSV出力エラー');
            Log::write('error', $e->getMessage());
            throw new FatalErrorException('印刷データの出力でエラーが発生しました');
        }
    }

    public function getOutputDir($type)
    {
        return Configure::read('SeikaSystem.print.path.'.$type);
    }
}