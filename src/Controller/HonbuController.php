<?php
namespace App\Controller;

use Cake\ORM\Locator\LocatorAwareTrait;

/**
 * Centers Controller
 *
 * @property \App\Model\Table\CentersTable $Centers
 */
class HonbuController extends AppController
{
    use LocatorAwareTrait;

    public function initialize(): void
    {
        parent::initialize();
        $this->viewBuilder()->setLayout('bootstrap');
        $this->loadComponent('LocationsService');
        $this->loadComponent('Masters', [
            'action' => ['index']
        ]);
    }

//    public function beforeRender(\Cake\Event\EventInterface $event): void
//    {
//        if (!array_key_exists('_serialize', $this->viewVars) &&
//            in_array($this->response->type(), ['application/json', 'application/xml'])
//        ) {
//            $this->set('_serialize', true);
//        }
//    }

    /**
     * 本部iPad版のエントリーポイント
     * @return void
     */
    public function index(): void
    {
        $user = $this->CurrentUser->getUser();
        $this->set([
            'center_id' => $user['profile']['center_id'],
            'location_cd' => $user['profile']['location_cd'],
        ]);
    }

    /**
     * API　ユーザー情報をJSONで取得
     * @return void
     */
    public function prefetch(): void
    {
        // ログインアカウントをもとに市場担当か加工場担当か判定して、ロケーションCDを取得
        $user = $this->CurrentUser->getUser();

        $this->set([
            'center_id' => $user['profile']['center_id'],
            'location_cd' => $user['profile']['location_cd'],
        ]);
        $this->viewBuilder()->setOption('serialize', ['center_id', 'location_cd']);
    }
}