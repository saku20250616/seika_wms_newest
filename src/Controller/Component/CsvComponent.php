<?php
namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\Log\Log;
use League\Csv\CannotInsertRecord;
use League\Csv\CharsetConverter;
use League\Csv\Exception;
use League\Csv\Reader;
use League\Csv\UnavailableStream;
use League\Csv\Writer;
use SplTempFileObject;

class CsvComponent extends Component implements ExportInterface
{
    /**
     * @param array $records
     * @param string $outputPath
     * @return void
     * @throws \Exception
     */
    public function output(array $records, $outputPath): void
    {
        try {
            $writer = Writer::createFromPath($outputPath, 'w+');
            $encoder = (new CharsetConverter())
                ->inputEncoding('UTF-8')
                ->outputEncoding('SJIS-win');
            $writer->addFormatter($encoder);
            $writer->insertAll($records);
            $writer = null;

            // 権限変更
            chmod($outputPath, 0777);
        } catch (CannotInsertRecord | UnavailableStream | Exception $e) {
            Log::write('error', 'CSV出力エラー');
            Log::write('error', $e->getMessage());
            throw new \Exception('CSVデータ出力でエラーが発生しました', 500, $e);
        }
    }

    /**
     * CSVを読み込んで配列で返す
     * @param $file
     * @return array
     * @throws \Exception
     */
    public function load($file): array
    {
        $reader = Reader::createFromPath($file, 'r');
        CharsetConverter::addTo($reader, 'SJIS-win', 'UTF-8');

        $reader->setHeaderOffset(0);
        $records = $reader->getRecords();

        return iterator_to_array($records);
    }

//    /**
//     * CSVファイルをUTF-8に変換したものを一時ファイルオブジェクトで返す
//     * @param $file
//     * @return SplTempFileObject
//     */
//    private function getFileObject($file)
//    {
//        $locale = setlocale(LC_ALL, '0');
//        setlocale(LC_ALL, 'ja_JP.UTF-8');
//
//        $fileObject = new SplTempFileObject();
//        $fileObject->fwrite(mb_convert_encoding(file_get_contents($file), 'UTF-8', 'SJIS-win, SJIS'));
//
//        setlocale(LC_ALL, $locale);
//
//        $fileObject->rewind();
//
//        return $fileObject;
//    }

    /**
     * @param array $records
     * @param $fileName
     * @return void
     * @throws \League\Csv\CannotInsertRecord
     * @throws \League\Csv\Exception
     */
    public function download(array $records, $fileName): void
    {
        $encoder = (new CharsetConverter())
            ->inputEncoding('UTF-8')
            ->outputEncoding('SJIS-win');

        $writer = Writer::createFromFileObject(new SplTempFileObject());
        $writer->addFormatter($encoder);

        $writer->insertAll($records);

        $writer->download($fileName);
        exit;
    }
}