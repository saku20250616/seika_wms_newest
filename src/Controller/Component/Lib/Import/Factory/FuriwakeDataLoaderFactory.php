<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/10/14
 * Time: 2:53
 */

namespace App\Controller\Component\Lib\Import\Factory;

use App\Controller\Component\Lib\Import\Builder\FuriwakeDataBuilder;
use App\Controller\Component\Lib\Import\Builder\KaitsukeDataBuilder;
use App\Controller\Component\Lib\Import\Loader\CsvLoader;
use App\Controller\Component\Lib\Import\Loader\ImportFileReader;
use App\Controller\Component\Lib\Import\Parser\FuriwakeDataPreParser;
use App\Controller\Component\Lib\Import\ImportDataLoader;
use App\Controller\Component\Lib\Import\Parser\KaitsukeDataPreParser;
use App\Controller\Component\LocationsServiceComponent;

class FuriwakeDataLoaderFactory
{
    /**
     * @var LocationsServiceComponent
     */
    protected $LocationsService;

    public function __construct(LocationsServiceComponent $locationsService)
    {
        $this->LocationsService = $locationsService;
    }

    public function create($type)
    {
        $loader = new CsvLoader();
        $parser = self::makeParser($type);
        $reader = new ImportFileReader($loader, $parser);
        $builder = self::makeBuilder($type);

        return new ImportDataLoader($reader, $builder);
    }

    protected function makeBuilder($type)
    {
        if ($this->isKaitsukeData($type)) {
            return new KaitsukeDataBuilder($this->LocationsService);
        } else {
            return new FuriwakeDataBuilder($this->LocationsService);
        }
    }

    protected function makeParser($type)
    {
        if ($this->isKaitsukeData($type)) {
            return new KaitsukeDataPreParser();
        } else {
            return new FuriwakeDataPreParser();
        }
    }

    protected function isKaitsukeData($type)
    {
        return $type === 'kaitsuke';
    }
}