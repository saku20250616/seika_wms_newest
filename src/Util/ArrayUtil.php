<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/07/06
 * Time: 12:06
 */

namespace App\Util;


class ArrayUtil
{
    static function indexOf($array, $closure)
    {
        foreach($array as $i => $data) {
            if ($closure($data)) {
                return $i;
            }
        }
        return -1;
    }
}