<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/10/08
 * Time: 10:56
 */

namespace App\Controller\Component\Lib\Jisseki;


use App\Controller\Component\ExportInterface;

interface JissekiOutput
{
    public function __construct(ExportInterface $exporter);

    public function output(string $centerId, string $outputDate): void;
}