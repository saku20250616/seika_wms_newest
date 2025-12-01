<?php
namespace App\Model\Behavior;

use Cake\Cache\Cache;
use Cake\Datasource\EntityInterface;
use Cake\Event\Event;
use Cake\ORM\Behavior;
use Cake\ORM\Table;

/**
 * DeleteCache behavior
 */
class DeleteCacheBehavior extends Behavior
{

    /**
     * Default configuration.
     *
     * @var array
     */
    protected $_defaultConfig = [];

    public function afterSave(\Cake\Event\EventInterface $event, EntityInterface $entity, \ArrayObject $options)
    {
        $this->deleteCache();
    }

    public function afterDelete(\Cake\Event\EventInterface $event, EntityInterface $entity, \ArrayObject $options)
    {
        $this->deleteCache();
    }

    /**
     *
     */
    protected function deleteCache()
    {
        Cache::deleteMany([
            'vendors_all_cache',
            'locations_souko_cache'
        ]);
    }
}
