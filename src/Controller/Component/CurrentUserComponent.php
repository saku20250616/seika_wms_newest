<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/10/20
 * Time: 13:08
 */

namespace App\Controller\Component;


use Cake\Controller\Component;

class CurrentUserComponent extends Component
{
    public function getUser(?string $key = null)
    {
//        return $this->_registry->getController()->Auth->user($key);
        if ($key !== null) {
            return $this->getController()->Authentication->getIdentityData($key);
        } else {
//            $id = $this->getController()->Authentication->getIdentityData('id');
//            return TableRegistry::getTableLocator()->get('Staffs')->get($id, ['contain' => ['Profiles']]);
            $identity = $this->getController()->Authentication->getIdentity();
            if ($identity) {
                return $identity->getOriginalData();
            }
            return null;
        }
    }

    public function getCenterId()
    {
//        return $this->_registry->getController()
//            ->Auth
//            ->user('profile.center_id');

        return $this->getUser('profile.center_id');
    }

    public function getVendorCd()
    {
        if ($this->isVendor()) {
//            return $this->_registry->getController()
//                ->Auth
//                ->user('profile.vendor_cd');
            $this->getUser('profile.vendor_cd');
        }
        return false;
    }

    public function isAdmin()
    {
        return $this->getStaffKbn() === STAFF_KBN_ADMIN;
    }

    public function isVendor()
    {
        return $this->getStaffKbn() === STAFF_KBN_VENDOR;
    }

    protected function getStaffKbn()
    {
//        return $this->_registry->getController()->Auth->user('staff_kbn');
        return $this->getUser('staff_kbn');
    }

    public function beforeRender(\Cake\Event\EventInterface $event)
    {
        $this->getController()->set('loginUser', $this->getUser());
    }
}