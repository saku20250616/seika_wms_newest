<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/08/05
 * Time: 11:55
 */

namespace App\Controller\Component\Lib\Import\Loader;

use PhpOffice\PhpSpreadsheet\Reader\Xlsx as Reader;

class ExcelLoader implements Loader
{
    private $headerRowNum;

    public function __construct($headerRowNum = null)
    {
        $this->headerRowNum = $headerRowNum;
    }

    public function load($filePath)
    {
        $reader = new Reader();

        $spreadsheet = $reader->load($filePath);

        $data = $spreadsheet->getActiveSheet()->toArray(null, true,false, false);

        if ($this->headerRowNum > 0) {
            $data = array_slice($data, (int)$this->headerRowNum);
        }

        return $data;
    }
}
