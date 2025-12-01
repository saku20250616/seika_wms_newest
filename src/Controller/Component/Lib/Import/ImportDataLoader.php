<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/10/14
 * Time: 2:25
 */

namespace App\Controller\Component\Lib\Import;


use App\Controller\Component\Lib\Import\Builder\Builder;
use App\Controller\Component\Lib\Import\Loader\ImportFileReader;

class ImportDataLoader
{
    /**
     * @var ImportFileReader
     */
    protected $reader;

    /**
     * @var Builder
     */
    protected $builder;

    public function __construct(ImportFileReader $reader, Builder $builder)
    {
        $this->reader = $reader;
        $this->builder = $builder;
    }

    public function load($csvPath)
    {
        $rawDataArray = $this->reader->toArray($csvPath);
        return $this->builder->build($rawDataArray);
    }
}