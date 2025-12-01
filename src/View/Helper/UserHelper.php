<?php
/**
 * Created by PhpStorm.
 * User: soda
 * Date: 2017/04/09
 * Time: 23:09
 */

namespace App\View\Helper;


use App\Model\Entity\Staff;
use Cake\View\Helper;

class UserHelper extends Helper
{
	public function isAdmin()
	{
		$user = $this->getUser();

		return $user['staff_kbn'] === Staff::STAFF_KBN_ADMIN;
	}

	private function getUser()
	{
		return $this->_View->get('loginUser');
	}
}
