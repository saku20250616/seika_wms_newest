<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/10/14
 * Time: 2:30
 */

namespace App\Controller\Component\Lib\Import\Builder;


interface Builder
{
    public function build(array $rawDataArray);
}