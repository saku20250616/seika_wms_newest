<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/08/05
 * Time: 11:41
 */

namespace App\Controller\Component\Lib\Import\Loader;

use League\Csv\CharsetConverter;
use League\Csv\Reader;

class CsvLoader implements Loader
{
    private $headerRowNum;

    public function __construct($headerRowNum = null)
    {
        $this->headerRowNum = $headerRowNum;
    }

    /**
     * CSVを読み込んで配列で返す
     * @param string $filePath
     * @return array
     * @throws \League\Csv\Exception
     * @throws \League\Csv\UnavailableStream
     */
    public function load($filePath): array
    {
        $reader = Reader::createFromPath($filePath);
        CharsetConverter::addTo($reader, 'SJIS-win', 'UTF-8');

        if ($this->headerRowNum) {
            $reader->setHeaderOffset($this->headerRowNum - 1);
        }
        return iterator_to_array($reader->getRecords());
    }
}
