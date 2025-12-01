<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2019/04/30
 * Time: 15:45
 */

namespace App\Controller\Component\Lib\Import\Factory;

use App\Controller\Component\Lib\Import\Builder\IchibaTanaDataBuilder;
use App\Controller\Component\Lib\Import\ImportDataLoader;
use App\Controller\Component\Lib\Import\Loader\ExcelLoader;
use App\Controller\Component\Lib\Import\Loader\ImportFileReader;
use App\Controller\Component\Lib\Import\Parser\IchibaTanaDataParser;

class IchibaTanaDataLoaderFactory
{
    public function create($staticData)
    {
        $reader = new ImportFileReader(new ExcelLoader(2), new IchibaTanaDataParser());
        $builder = new IchibaTanaDataBuilder($staticData);

        return new ImportDataLoader($reader, $builder);
    }
}
