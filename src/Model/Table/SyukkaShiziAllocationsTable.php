<?php

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * SyukkaShiziAllocations Model
 *
 * @property \Cake\ORM\Association\BelongsTo $SyukkaShiziRows
 *
 * @method \App\Model\Entity\SyukkaShiziAllocation get($primaryKey, $options = [])
 * @method \App\Model\Entity\SyukkaShiziAllocation newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\SyukkaShiziAllocation[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\SyukkaShiziAllocation|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\SyukkaShiziAllocation patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\SyukkaShiziAllocation[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\SyukkaShiziAllocation findOrCreate($search, callable $callback = null, $options = [])
 */
class SyukkaShiziAllocationsTable extends Table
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

        $this->setTable('t_syukka_shizi_allocations');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('SyukkaShiziRows', [
            'foreignKey' => 'syukka_shizi_row_id',
            'joinType' => 'INNER'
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
//        $validator
//            ->integer('id')
//            ->allowEmpty('id', 'create');

        $validator
            ->requirePresence('location_cd', 'create')
            ->notEmptyString('location_cd');

        $validator
            ->integer('quantity')
            ->allowEmptyString('quantity', 'create');
//            ->requirePresence('quantity', 'create')
//            ->notEmpty('quantity');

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
        $rules->add($rules->existsIn(['syukka_shizi_row_id'], 'SyukkaShiziRows'));

        return $rules;
    }

    public function findSyuhinByStore(Query $query, $options)
    {
//        $params = $this->SyukkaShiziRows->filterParams($options);
        $params = $options;

//        $query = $this->find()

        return $query
            ->matching('SyukkaShiziRows', function ($q) use ($params) {
                return $q->find('search', ['search' => $params])
                    ->where(['SyukkaShiziRows.delivery_id >' => 0]);
            })
            ->matching('Locations', function ($q) use ($options) {
                $q->where(['Locations.type' => LocationsTable::LOCATION_TYPE_TENPO]);
                if (!empty($options['store_no_from'])) {
                    $q->where(['Locations.no >=' => $options['store_no_from']]);
                }
                if (!empty($options['store_no_to'])) {
                    $q->where(['Locations.no <=' => $options['store_no_to']]);
                }
                return $q;
            })
            ->where([$this->aliasField('quantity') . ' >' => 0])
            ->contain([
                'SyukkaShiziRows' => ['Vendors', 'Products', 'Origins', 'FromLocations'],
                'Locations'
            ])
            ->order([
                'Locations.no' => 'asc',
                'SyukkaShiziRows.syukka_date' => 'asc',
                'SyukkaShiziRows.delivery_id' => 'asc',
                'SyukkaShiziRows.hacchu_date' => 'asc',
                'SyukkaShiziRows.from_location_cd' => 'asc',
            ]);
//        return $query;
    }
}
