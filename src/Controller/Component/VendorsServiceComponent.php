<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/10/14
 * Time: 14:19
 */

namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\Core\Configure;

class VendorsServiceComponent extends Component
{
    private $zaikoVendorCdCache = [];

    public function initialize(array $config): void
    {
        parent::initialize($config);
        Configure::load('seika_system');
    }

    public function defaultVendorCd($locationCd)
    {
        if (! isset($this->zaikoVendorCdCache[$locationCd])) {
            $no = substr($locationCd, -3);
            $cdArray =  Configure::read('SeikaSystem.vendor.zaiko_cd');
            if (isset($cdArray[$no])) {
                $vendorCd =  $cdArray[$no];
            } else {
                $vendorCd = '9999';
            }
            $this->zaikoVendorCdCache[$locationCd] = $vendorCd;
        }

        return $this->zaikoVendorCdCache[$locationCd];
    }
}