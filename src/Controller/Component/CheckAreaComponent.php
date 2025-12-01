<?php

namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\Event\Event;

class CheckAreaComponent extends Component
{
    /**
     * @var array
     */
    private $config;

    public function initialize(array $config): void
    {
        $this->config = $config;
    }
    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        $action = $this->getController()->getRequest()->getParam('action');
        if ($this->isTargetAction($action)
            && $this->isSelectedArea() === false) {
            $this->redirectToTop();
        }
    }

    /**
     * @param $action
     * @return bool
     */
    private function isTargetAction($action): bool
    {
        return in_array($action , $this->config['action']);
    }

    /**
     * @return void
     */
    private function redirectToTop()
    {
        $this->getController()->redirect(['controller' => 'Top', 'action' => 'index']);
    }

    /**
     * エリアが選択済か
     * @return bool
     */
    private function isSelectedArea()
    {
        $centerId = $this->getController()->getRequest()->getSession()->read('center_id');
        return $centerId !== 'all' && $centerId;
    }
}
