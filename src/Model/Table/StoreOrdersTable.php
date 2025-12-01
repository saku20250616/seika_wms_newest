<?php

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * StoreOrders Model
 *
 * @property \App\Model\Table\CentersTable&\Cake\ORM\Association\BelongsTo $Centers
 *
 * @method \App\Model\Entity\StoreOrder get($primaryKey, $options = [])
 * @method \App\Model\Entity\StoreOrder newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\StoreOrder[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\StoreOrder|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\StoreOrder saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\StoreOrder patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\StoreOrder[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\StoreOrder findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class StoreOrdersTable extends Table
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

        $this->setTable('t_store_orders');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Centers', [
            'foreignKey' => 'center_id',
            'joinType' => 'INNER',
        ]);

        $this->belongsTo('Products', [
            'foreignKey' => 'product_cd',
            'bindingKey' => 'cd',
            'joinType' => 'LEFT',
        ]);

        $this->hasMany('StoreOrderAllocations', [
            'foreignKey' => 'store_order_id',
//            'joinType' => 'INNER',
//            'dependent' => true,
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
            ->date('syukka_date')
            ->requirePresence('syukka_date', 'create')
            ->notEmptyDate('syukka_date');

        $validator
            ->scalar('product_cd')
            ->maxLength('product_cd', 6)
            ->requirePresence('product_cd', 'create')
            ->notEmptyString('product_cd');

        $validator
            ->integer('irisuu')
            ->notEmptyString('irisuu');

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
        $rules->add($rules->existsIn(['center_id'], 'Centers'));

        return $rules;
    }

    /**
     * センターおよび出荷日指定で店舗発注データ取得する
     * @param Query $query
     * @param array $options
     * @return Query
     */
    public function findOrders(Query $query , array $options)
    {
        return $query->where([
            'center_id' => $options['center_id'],
            'syukka_date' => $options['syukka_date']
        ]);
    }
}
