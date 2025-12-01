<?php
namespace App\Controller;

use App\Controller\AppController;
use App\Controller\Component\MastersComponent;

/**
 * Masters Controller
 *
 * @property MastersComponent $Masters
 */
class MastersController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Masters', [
            'form' => 'json'
        ]);
    }

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function json()
    {
//        $vendors = $this->Masters->getVendors();
//        $origins = $this->Masters->getOrigins();
//        $centers = $this->Masters->getCenters();
//        $deliveries = $this->Masters->getDeliveries();
//        $locations = $this->Masters->getLocations();
    }
}
