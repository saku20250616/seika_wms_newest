<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/08/05
 * Time: 16:21
 */

namespace App\Controller\Component\Lib\Import\Parser;


interface Parser
{
    public function parse(array $rawData, $index);
}