<?php
/**
 * CakePHP(tm) : Rapid Development Framework (http://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 * @link      http://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   http://www.opensource.org/licenses/mit-license.php MIT License
 */
namespace App\Controller;

use App\Controller\Component\CurrentUserComponent;
//use Cake\Controller\Component\AuthComponent;
use Cake\Controller\Component\FlashComponent;
use Cake\Controller\Component\RequestHandlerComponent;
use Cake\Controller\Controller;
use Cake\I18n\FrozenDate;
use Cake\I18n\FrozenTime;

/**
 * Application Controller
 *
 * Add your application-wide methods in the class below, your controllers
 * will inherit them.
 *
 * @link http://book.cakephp.org/3.0/en/controllers.html#the-app-controller
 * @property RequestHandlerComponent $RequestHandler
 * @property FlashComponent $Flash
// * @property AuthComponent $Auth
 * @property CurrentUserComponent $CurrentUser
 */
class AppController extends Controller
{

    /**
     * Initialization hook method.
     *
     * Use this method to add common initialization code like loading components.
     *
     * e.g. `$this->loadComponent('Security');`
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('RequestHandler');
        $this->loadComponent('Flash');
//        $this->loadComponent('Auth', [
//            'authenticate' => [
//                'Form' => [
//                    'userModel' => 'Staffs',
//                    'fields' => [
//                        'username' => 'username',
//                        'password' => 'password'
//                    ],
//                    'finder' => 'auth'
//                ],
//            ],
//            'loginAction' => [
//                'controller' => 'Staffs',
//                'action' => 'login',
//                'prefix' => false
//            ],
//            'loginRedirect' => [
//                'controller' => 'Hacchu',
//                'action' => 'input',
//                'prefix' => false
//            ],
//            'logoutRedirect' => [
//                'controller' => 'Staffs',
//                'action' => 'login',
//                'prefix' => false
//            ],
//            'authError' => 'ログインが必要です。'
//        ]);

        $this->loadComponent('CurrentUser');

        $this->loadComponent('Authentication.Authentication');

        /*
         * Enable the following components for recommended CakePHP security settings.
         * see http://book.cakephp.org/3.0/en/controllers/components/security.html
         */
        //$this->loadComponent('Security');
        //$this->loadComponent('Csrf');

        // レイアウトファイルセット
        $this->viewBuilder()->setLayout('admin-lte');

        FrozenDate::setJsonEncodeFormat('yyyy/MM/dd');
        FrozenTime::setJsonEncodeFormat('yyyy-MM-dd HH:mm:ss');
    }

    /**
     * Before render callback.
     *
     * @param \Cake\Event\Event $event The beforeRender event.
     * @return \Cake\Network\Response|null|void
     */
    public function beforeRender(\Cake\Event\EventInterface $event)
    {
//        if (!array_key_exists('_serialize', $this->viewVars) &&
//            in_array($this->response->getType(), ['application/json', 'application/xml'])
//        ) {
//            $this->set('_serialize', true);
//        }
//        $this->set('theme', Configure::read('Theme'));
        $this->viewBuilder()->setTheme('AdminLTE');
    }
}
