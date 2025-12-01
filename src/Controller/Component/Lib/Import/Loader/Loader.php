<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/08/05
 * Time: 11:42
 */

namespace App\Controller\Component\Lib\Import\Loader;

interface Loader
{
    public function __construct($headerRowNum = null);

    public function load($filePath);
}
