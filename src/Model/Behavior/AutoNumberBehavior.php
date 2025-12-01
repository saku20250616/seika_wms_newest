<?php
namespace App\Model\Behavior;

use Cake\Datasource\EntityInterface;
use Cake\Event\Event;
use Cake\ORM\Behavior;
use Cake\ORM\Entity;

/**
 * AutoNumber behavior
 */
class AutoNumberBehavior extends Behavior
{

    /**
     * Default configuration.
     *
     * @var array
     */
    protected $_defaultConfig = [
        'field' => '',
        'group' => ''
    ];

    /**
     * @param Entity $entity
     */
    private function increment(Entity $entity)
    {
        $config = $this->config();

        if (!empty($config['field'])) {

            $query = $this->_table->find('all', ['withDeleted' => true]);

            $query->select([$config['field'] => $query->func()->max($config['field'])]);

            if (!empty($config['group'])) {
                foreach((array)$config['group'] as $_field) {
                    $query->where([$_field => $entity->get($_field)]);
                }
            }

            $result = $query->first()->get($config['field']);

            $entity->set($config['field'], $result ? $result + 1 : 1);
        }
    }

    /**
     * @param Event $event
     * @param EntityInterface $entity
     */
    public function beforeSave(\Cake\Event\EventInterface $event, EntityInterface $entity)
    {
        $config = $this->config();

        // 新規保存で、対象フィールドに値がセットされていない場合
        if ($entity->isNew() && ! $entity->get($config['field'])) {
            $this->increment($entity);
        }
    }
}
