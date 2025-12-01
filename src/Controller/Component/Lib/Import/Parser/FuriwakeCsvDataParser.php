<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/08/05
 * Time: 16:16
 */

namespace App\Controller\Component\Lib\Import\Parser;

use App\Controller\Component\Lib\Common\DateConv;

class FuriwakeCsvDataParser extends FuriwakeDataParser
{

    protected function convertDate($dateStr)
    {
        // 昭和年換算のYYMMDDを西暦のYYYY-MM-DD形式に変換
        return DateConv::syouwaToGregorio($dateStr);
    }
}