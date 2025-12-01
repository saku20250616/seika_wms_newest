<?php

namespace App\Event\Yokomochi;

use App\Controller\Component\Lib\Yokomochi\YokomochiManager;
use App\Model\Entity\SyukkaShiziRow;
use Cake\Event\Event;
use Cake\Log\Log;

class YokomochiListener implements \Cake\Event\EventListenerInterface
{

    /**
     * @inheritDoc
     */
    public function implementedEvents(): array
    {
        return [
            'Model.SyukkaShiziRows.newYokomochi' => 'createNyuykaYoteiRows'
        ];
    }

    /**
     * @param Event $event
     * @param SyukkaShiziRow $syukkaShiziRow
     */
    public function createYokomochiNyukaYoteiRows($event, $syukkaShiziRow)
    {
        $yokomochiManager = new YokomochiManager($syukkaShiziRow);

//        if ($syukkaShiziRow->isNew()) {
//            $yokomochiManager->makeNyukaYoteiRow();
//        } else {
            $yokomochiManager->updateNyukaYoteiRow();
//        }
    }
}