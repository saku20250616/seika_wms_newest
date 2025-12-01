<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * StoreOrderAllocations Model
 *
 * @property \App\Model\Table\StoreOrdersTable&\Cake\ORM\Association\BelongsTo $StoreOrders
 *
 * @method \App\Model\Entity\StoreOrderAllocation get($primaryKey, $options = [])
 * @method \App\Model\Entity\StoreOrderAllocation newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\StoreOrderAllocation[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\StoreOrderAllocation|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\StoreOrderAllocation saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\StoreOrderAllocation patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\StoreOrderAllocation[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\StoreOrderAllocation findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class StoreOrderAllocationsTable extends Table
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

        $this->setTable('t_store_order_allocations');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('StoreOrders', [
            'foreignKey' => 'store_order_id',
            'joinType' => 'INNER',
        ]);

        $this->belongsTo('Locations', [
            'foreignKey' => 'location_cd',
            'bindingKey' => 'cd',
            'joinType' => 'LEFT'
        ]);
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
            ->allowEmptyString('id', null, 'create');

        $validator
            ->integer('store_no')
            ->notEmptyString('store_no');

        $validator
            ->scalar('location_cd')
            ->maxLength('location_cd', 7)
            ->notEmptyString('location_cd');

        $validator
            ->integer('quantity')
            ->notEmptyString('quantity');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['store_order_id'], 'StoreOrders'));

        return $rules;
    }
}
