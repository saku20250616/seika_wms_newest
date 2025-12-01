<?php
namespace App\Controller;

use App\Controller\AppController;
use Picqer\Barcode\BarcodeGeneratorPNG;

/**
 * Centers Controller
 *
 * @property \App\Model\Table\CentersTable $Centers
 */
class BarcodeController extends AppController
{
    function code128($code) {
        $generator = new BarcodeGeneratorPNG();

        $this->autoRender = false;

        $this->response->type('png');
        $this->response->body($generator->getBarcode($code, $generator::TYPE_CODE_128, 1, 80));
    }
}