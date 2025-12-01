<?php

namespace App\Controller\Component\Lib\Import\Factory;

use App\Controller\Component\Lib\Import\Builder\StoreOrderDataBuilder;
use App\Controller\Component\Lib\Import\ImportDataLoader;
use App\Controller\Component\Lib\Import\Loader\CsvLoader;
use App\Controller\Component\Lib\Import\Loader\ImportFileReader;
use App\Controller\Component\Lib\Import\Parser\StoreOrderDataParser;
use App\Controller\Component\LocationsServiceComponent;

class StoreOrderDataLoaderFactory
{
    /**
     * @var LocationsServiceComponent
     */
    private $locationsService;

    /**
     * コンストラクタ
     */
    public function __construct(LocationsServiceComponent $locationsService)
    {
        $this->locationsService = $locationsService;
    }

    /**
     * @param string $centerId
     * @param string $syukkaDate 出荷日
     * @return ImportDataLoader
     */
    public function create(string $centerId, string $syukkaDate): ImportDataLoader
    {
        $reader = new ImportFileReader(new CsvLoader(), new StoreOrderDataParser());
        $builder = new StoreOrderDataBuilder($this->locationsService);

        $builder->setOptions([
            'center_id' => $centerId,
            'syukka_date' => $syukkaDate,
        ]);

        return new ImportDataLoader($reader, $builder);
    }
}