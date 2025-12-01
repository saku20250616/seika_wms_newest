<?php

namespace App\Controller\Component;


use Cake\Controller\Component;
use Cake\Core\Configure;

class PageControlComponent extends Component
{
    private $roles = [];

    public function initialize(array $config): void {
        Configure::load('access_control');
        $this->roles = Configure::read('AccessControl.Roles');
    }

    private function getRouteByStaffKbn($staffKbn) {
//        if (isset($this->page[$staffKbn])) {
//            return $this->page[$staffKbn];
//        } else {
//            return $this->page['default'];
//        }

        if (isset($this->roles[$staffKbn])) {
            if ($this->isPC($staffKbn)) {
                $route = '/top';
            } else {
                $route = $this->getRoute($staffKbn);
            }
            return $route;
        }
    }

    private function isPC($staffKbn)
    {
        return strtoupper($this->roles[$staffKbn]['type']) === 'PC';
    }

    private function isMobile($staffKbn)
    {
        return strtoupper($this->roles[$staffKbn]['type']) === 'MOBILE';
    }

    private function isSmartPhone($staffKbn)
    {
        return strtoupper($this->roles[$staffKbn]['type']) === 'SP';
    }

    public function getRoute($staffKbn) {
        if (/*$this->isMobile($staffKbn) && */isset($this->roles[$staffKbn]['route'])) {
            return $this->roles[$staffKbn]['route'];
        } else {
            return '/top';
        }
//        return '/staffs/login';
    }

    public function redirectToTop($staffKbn)
    {
//        $route = $this->getRouteByStaffKbn($staffKbn);
        $route = $this->getRoute($staffKbn);
        $controller = $this->_registry->getController();
        $controller->redirect($route);
    }

    public function staffKbnKeyVal()
    {
        $keyVal = [];
        foreach($this->roles as $staffKbn => $role) {
            $keyVal[$staffKbn] = $role['name'];
        }
        return $keyVal;
    }
}