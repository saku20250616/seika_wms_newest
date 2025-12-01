<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FuriwakeAllocations Model
 *
 * @property \Cake\ORM\Association\BelongsTo $FuriwakeRows
 *
 * @method \App\Model\Entity\FuriwakeAllocation get($primaryKey, $options = [])
 * @method \App\Model\Entity\FuriwakeAllocation newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\FuriwakeAllocation[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\FuriwakeAllocation|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\FuriwakeAllocation patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\FuriwakeAllocation[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\FuriwakeAllocation findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FuriwakeAllocationsTable extends Table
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

        $this->setTable('t_furiwake_allocations');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Locations', [
            'foreignKey' => 'location_cd',
            'bindingKey' => 'cd',
            'joinType'   => 'INNER',
        ]);

        $this->belongsTo('FuriwakeRows', [
            'foreignKey' => 'furiwake_row_id',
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
            ->notEmpty('quantity');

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
        $rules->add($rules->existsIn(['furiwake_row_id'], 'FuriwakeRows'));

        return $rules;
    }
}
