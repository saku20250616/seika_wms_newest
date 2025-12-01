<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use Search\Manager;

/**
 * IdouRows Model
 *
 * @property \Cake\ORM\Association\BelongsTo $FromCenters
 * @property \Cake\ORM\Association\BelongsTo $ToCenters
 * @property \Cake\ORM\Association\BelongsTo $Origins
 *
 * @method \App\Model\Entity\IdouRow get($primaryKey, $options = [])
 * @method \App\Model\Entity\IdouRow newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\IdouRow[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\IdouRow|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\IdouRow patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\IdouRow[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\IdouRow findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class IdouRowsTable extends Table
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

        $this->setTable('t_idou_rows');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('FromCenters', [
        	'className' => 'Centers',
            'foreignKey' => 'from_center_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('ToCenters', [
        	'className' => 'Centers',
            'foreignKey' => 'to_center_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('FromLocations', [
        	'className' => 'Locations',
			'foreignKey' => 'from_location_cd',
			'bindingKey' => 'cd',
			'joinType' => 'LEFT',
		]);
        $this->belongsTo('ToLocations', [
        	'className' => 'Locations',
			'foreignKey' => 'to_location_cd',
			'bindingKey' => 'cd',
			'joinType' => 'LEFT',
		]);
        $this->belongsTo('Origins', [
            'foreignKey' => 'origin_id',
            'joinType' => 'INNER'
        ]);
		$this->belongsTo('Vendors', [
			'foreignKey' => 'vendor_cd',
			'bindingKey' => 'cd',
			'joinType' => 'LEFT',
		]);
		$this->belongsTo('Products',[
			'foreignKey' => 'product_cd',
			'bindingKey' => 'cd',
			'joinType' => 'LEFT'
		]);

        $this->addBehavior('Search.Search');
        $this->setupSearchManager();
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
            ->date('date')
            ->requirePresence('date', 'create')
            ->notEmptyDate('date');

        $validator
            ->requirePresence('from_location_cd', 'create')
            ->notEmptyString('from_location_cd');

        $validator
            ->requirePresence('to_location_cd', 'create')
            ->notEmptyString('to_location_cd');

        $validator
            ->date('nyuka_date')
            ->requirePresence('nyuka_date', 'create')
            ->notEmptyString('nyuka_date');

        $validator
            ->requirePresence('vendor_cd', 'create')
            ->notEmptyString('vendor_cd');

        $validator
            ->requirePresence('product_cd', 'create')
            ->notEmptyString('product_cd');

        $validator
            ->integer('irisuu')
            ->requirePresence('irisuu', 'create')
            ->notEmptyString('irisuu');

        $validator
            ->integer('stock')
            ->requirePresence('stock', 'create')
            ->notEmptyString('stock');

        $validator
            ->date('syukka_date')
            ->requirePresence('syukka_date', 'create')
            ->notEmptyString('syukka_date');

        $validator
            ->integer('quantity')
            ->requirePresence('quantity', 'create')
            ->notEmptyString('quantity');

        $validator
            ->date('ukeire_date')
            ->requirePresence('ukeire_date', 'create')
            ->notEmptyString('ukeire_date');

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
        $rules->add($rules->existsIn(['from_center_id'], 'FromCenters'));
        $rules->add($rules->existsIn(['from_location_cd'], 'FromLocations'));
        $rules->add($rules->existsIn(['to_center_id'], 'ToCenters'));
		$rules->add($rules->existsIn(['to_location_cd'], 'ToLocations'));
//        $rules->add($rules->existsIn(['origin_id'], 'Origins'));

        return $rules;
    }

//	/**
//	 * 検索パラメーター設定
//	 * @return Manager
//	 */
//	public function searchConfiguration()
//	{
//		$search = new Manager($this);
//
//		$search
//            ->value('from_center_id')
//            ->value('date')
//            ->compare('date_from', [
//                'operator' => '>=',
//                'field' => 'date',
//            ])
//            ->compare('date_to', [
//                'operator' => '<=',
//                'field' => 'date',
//            ]);
//
//		return $search;
//	}

    /**
     * @return void
     */
    public function setupSearchManager(): void
    {
        $this->searchManager()
            ->value('from_center_id')
            ->value('date')
            ->compare('date_from', [
                'operator' => '>=',
                'fields' => 'date',
            ])
            ->compare('date_to', [
                'operator' => '<=',
                'fields' => 'date',
            ]);
	}
}
