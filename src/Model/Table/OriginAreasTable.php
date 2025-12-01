<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * OriginAreas Model
 *
 * @method \App\Model\Entity\OriginArea get($primaryKey, $options = [])
 * @method \App\Model\Entity\OriginArea newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\OriginArea[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\OriginArea|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\OriginArea patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\OriginArea[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\OriginArea findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class OriginAreasTable extends Table
{

    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('m_origin_areas');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->hasMany('Origins', [
            'className' => 'Origins',
            'foreignKey' => 'origin_area_id',
            'dependent' => false,
        ]);

        $this->addBehavior('Timestamp');
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): \Cake\Validation\Validator
    {
        $validator
            ->integer('id')
            ->allowEmpty('id', 'create');

        $validator
            ->requirePresence('name', 'create')
            ->notEmpty('name');

        $validator
            ->integer('order_no')
            ->requirePresence('order_no', 'create')
            ->notEmpty('order_no');

        $validator
            ->dateTime('deleted')
            ->allowEmpty('deleted');

        return $validator;
    }
}
