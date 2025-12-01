<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/10/14
 * Time: 13:50
 */

namespace App\Controller\Component\Lib\Import\Factory;

use App\Controller\Component\Lib\Import\Builder\TanaDataBuilder;
use App\Controller\Component\Lib\Import\ImportDataLoader;
use App\Controller\Component\Lib\Import\Loader\CsvLoader;
use App\Controller\Component\Lib\Import\Loader\ImportFileReader;
use App\Controller\Component\Lib\Import\Parser\TanaDataParser;
use App\Controller\Component\LocationsServiceComponent;
use App\Controller\Component\VendorsServiceComponent;

class TanaDataLoaderFactory
{
    /**
     * @var LocationsServiceComponent
     */
    protected $LocationsService;

    /**
     * @var VendorsServiceComponent
     */
    protected $VendorsService;

    public function __construct(LocationsServiceComponent $locationsService, VendorsServiceComponent $vendorsService)
    {
        $this->LocationsService = $locationsService;
        $this->VendorsService = $vendorsService;
    }

    public function create($tanaDate = null)
    {
        $reader = new ImportFileReader(new CsvLoader(), new TanaDataParser());
        $builder = new TanaDataBuilder($this->LocationsService, $this->VendorsService);

        if (! $tanaDate) {
            $tanaDate = date('Y-m-d');
        }

        $builder->setTanaDate($tanaDate);

        return new ImportDataLoader($reader, $builder);
    }
}