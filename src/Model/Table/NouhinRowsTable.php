<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * NouhinRows Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Centers
 * @property \Cake\ORM\Association\BelongsTo $Origins
 * @property \Cake\ORM\Association\BelongsTo $Staffs
 *
 * @method \App\Model\Entity\NouhinRow get($primaryKey, $options = [])
 * @method \App\Model\Entity\NouhinRow newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\NouhinRow[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\NouhinRow|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\NouhinRow patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\NouhinRow[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\NouhinRow findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class NouhinRowsTable extends Table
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

        $this->setTable('t_nouhin_rows');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Centers', [
            'foreignKey' => 'center_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('Products', [
            'foreignKey' => 'product_cd',
            'bindingKey' => 'cd',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('Origins', [
            'foreignKey' => 'origin_id'
        ]);
        $this->belongsTo('Staffs', [
            'foreignKey' => 'staff_id',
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
//        $validator
//            ->integer('id')
//            ->allowEmpty('id', 'create');

        $validator
            ->date('nyuka_date')
            ->requirePresence('nyuka_date', 'create')
            ->notEmptyDate('nyuka_date');

        $validator
            ->requirePresence('vendor_cd', 'create')
            ->notEmptyString('vendor_cd');

        $validator
            ->requirePresence('product_cd', 'create')
            ->notEmptyString('product_cd');

        $validator
            ->integer('irisuu')
            ->allowEmptyString('irisuu');

        $validator
            ->integer('quantity')
            ->requirePresence('quantity', 'create')
            ->notEmptyString('quantity');

        $validator
            ->decimal('unit_price')
            ->allowEmptyString('unit_price');

        $validator
            ->requirePresence('note', 'create')
            ->allowEmptyString('note');

        $validator
            ->dateTime('deleted')
            ->allowEmptyDateTime('deleted');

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
//        $rules->add($rules->existsIn(['origin_id'], 'Origins'));
//        $rules->add($rules->existsIn(['staff_id'], 'Staffs'));

        return $rules;
    }
}
