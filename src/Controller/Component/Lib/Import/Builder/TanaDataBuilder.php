<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/10/14
 * Time: 11:44
 */

namespace App\Controller\Component\Lib\Import\Builder;


use App\Controller\Component\LocationsServiceComponent;
use App\Controller\Component\VendorsServiceComponent;
use Cake\Log\Log;

class TanaDataBuilder implements Builder
{
    /**
     * @var LocationsServiceComponent
     */
    protected $LocationsService;

    /**
     * @var VendorsServiceComponent
     */
    protected $VendorsService;

    /**
     * @var string
     */
    protected $tanaDate;

    public function __construct(LocationsServiceComponent $locationsService, VendorsServiceComponent $vendorsService)
    {
        $this->LocationsService = $locationsService;
        $this->VendorsService = $vendorsService;
    }

    public function setTanaDate($date)
    {
        $this->tanaDate = $date;
    }

    public function build(array $rawDataArray)
    {
        $resultsArray = [];

        // 棚卸日
        $date = $this->tanaDate;

        foreach($rawDataArray as $rawData) {
            if ($rawData['quantity'] > 0) {

                $rawData['location_cd']
                    = $this->LocationsService
                    ->getSoukoLocationCd($rawData['center_id'], $rawData['souko_cd']);

                // 倉庫在庫用ベンダーCD
                $rawData['vendor_cd'] = $this->VendorsService->defaultVendorCd($rawData['location_cd']);

                // 棚卸日
                $rawData['date'] = $date;

                // 入荷日
                $rawData['nyuka_date'] = $date;

                $resultsArray[] = $rawData;
            }
        }

        return $resultsArray;
    }
}