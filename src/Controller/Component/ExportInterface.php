<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/10/08
 * Time: 11:00
 */

namespace App\Controller\Component;


interface ExportInterface
{
    public function output(array $records, $outputPath): void;
}