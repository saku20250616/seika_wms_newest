<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * KeppinAllocations Model
 *
 * @property \Cake\ORM\Association\BelongsTo $KeppinRows
 *
 * @method \App\Model\Entity\KeppinAllocation get($primaryKey, $options = [])
 * @method \App\Model\Entity\KeppinAllocation newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\KeppinAllocation[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\KeppinAllocation|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\KeppinAllocation patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\KeppinAllocation[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\KeppinAllocation findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class KeppinAllocationsTable extends Table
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

        $this->setTable('t_keppin_allocations');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('KeppinRows', [
            'foreignKey' => 'keppin_row_id',
            'joinType' => 'INNER'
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
            ->allowEmpty('id', 'create');

        $validator
            ->integer('store_no')
            ->requirePresence('store_no', 'create')
            ->notEmpty('store_no');

        $validator
            ->integer('quantity')
            ->requirePresence('quantity', 'create')
            ->allowEmpty('quantity');

        $validator
            ->requirePresence('location_cd', 'create')
            ->notEmpty('location_cd');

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
        $rules->add($rules->existsIn(['keppin_row_id'], 'KeppinRows'));

        return $rules;
    }
}
