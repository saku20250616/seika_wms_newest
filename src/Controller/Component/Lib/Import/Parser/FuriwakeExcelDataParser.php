<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/08/05
 * Time: 16:17
 */

namespace App\Controller\Component\Lib\Import\Parser;


class FuriwakeExcelDataParser extends FuriwakeDataParser
{

    protected function convertDate($dateStr)
    {
        // YYYYMMDD を YYYY-MM-DDに変換
        return preg_replace('/^(\d{4})(\d{2})(\d{2})$/', '${1}-${2}-${3}', $dateStr);
    }
}