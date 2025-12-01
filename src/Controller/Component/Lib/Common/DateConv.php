<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/08/05
 * Time: 12:06
 */

namespace App\Controller\Component\Lib\Common;


use Cake\Error\FatalErrorException;
use Cake\I18n\Date;

class DateConv
{
    /**
     * 昭和年号換算のYYMMDD形式の日付を西暦のYYYY-MM-DDに変換
     *
     * @param $stringDate
     * @return string
     */
    public static function syouwaToGregorio($stringDate)
    {
        if (!preg_match('/^(\d{2})(\d{2})(\d{2})$/', $stringDate, $m)) {
            throw new FatalErrorException('有効な日付データではありません(' . $stringDate . ')');
        }

        $syouwaYear = $m[1];
        $month = $m[2];
        $day = $m[3];

        // 昭和年 => 西暦
        $year = 2000 + (($syouwaYear + 25) % 100);

        // Date型のオブジェクト
        return Date::create($year, $month, $day)->format('Y-m-d');
    }
}