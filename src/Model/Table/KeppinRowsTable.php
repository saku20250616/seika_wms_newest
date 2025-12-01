<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use Search\Manager;

/**
 * KeppinRows Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Centers
 * @property \Cake\ORM\Association\BelongsTo $Deliveries
 * @property \Cake\ORM\Association\BelongsTo $Origins
 * @property \Cake\ORM\Association\BelongsTo $FuriwakeRows
 * @property \Cake\ORM\Association\HasMany $KeppinAllocations
 *
 * @method \App\Model\Entity\KeppinRow get($primaryKey, $options = [])
 * @method \App\Model\Entity\KeppinRow newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\KeppinRow[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\KeppinRow|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\KeppinRow patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\KeppinRow[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\KeppinRow findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class KeppinRowsTable extends Table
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

        $this->setTable('t_keppin_rows');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Centers', [
            'foreignKey' => 'center_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('Deliveries', [
            'foreignKey' => 'delivery_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('Origins', [
            'foreignKey' => 'origin_id',
            'joinType' => 'LEFT'
        ]);
		$this->belongsTo('Vendors', [
			'foreignKey' => 'vendor_cd',
			'bindingKey' => 'cd',
			'joinType' => 'LEFT'
		]);
		$this->belongsTo('Products', [
			'foreignKey' => 'product_cd',
			'bindingKey' => 'cd',
			'joinType' => 'LEFT',
		]);

		$this->hasMany('KeppinAllocations', [
			'foreignKey' => 'keppin_row_id'
		]);

		$this->hasMany('SyukkaShiziRows', [
			'foreignKey' => 'furiwake_row_id',
			'bindingKey' => 'furiwake_row_id',
		]);

        $this->belongsTo('FuriwakeRows', [
            'foreignKey' => 'furiwake_row_id',
            'joinType' => 'INNER'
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
            ->requirePresence('product_cd', 'create')
            ->notEmptyString('product_cd');

        $validator
            ->integer('staff_cd')
            ->requirePresence('staff_cd', 'create')
            ->notEmptyString('staff_cd');

        $validator
            ->date('syukka_date')
            ->requirePresence('syukka_date', 'create')
            ->notEmptyString('syukka_date');

        $validator
            ->integer('irisuu')
            ->requirePresence('irisuu', 'create')
            ->notEmptyString('irisuu');

        $validator
            ->integer('order_quantity')
            ->requirePresence('order_quantity', 'create')
            ->notEmptyString('order_quantity');

        $validator
            ->integer('shortage_quantity')
            ->requirePresence('shortage_quantity', 'create')
            ->notEmptyString('shortage_quantity');

        $validator
            ->dateTime('processed')
            ->allowEmptyDateTime('processed');

//        $validator
//            ->dateTime('deleted')
//            ->allowEmptyDateTime('deleted');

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
        $rules->add($rules->existsIn(['delivery_id'], 'Deliveries'));
//        $rules->add($rules->existsIn(['origin_id'], 'Origins'));
        $rules->add($rules->existsIn(['furiwake_row_id'], 'FuriwakeRows'));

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
//			->value('center_id')
//			->value('syukka_date')
//            ->value('delivery_id')
//			->add('unprocessed', 'Search.Callback', [
//				'callback' => function($query, $args, $filter) {
//					if (!empty($args['unprocessed'])) {
//						$query->where(['processed IS' => null]);
//					}
//				}
//			]);
//
//		return $search;
//	}

    public function setupSearchManager(): void
    {
//        $searchManager = $this->behaviors()->Search->searchManager();

        $this->searchManager()
            ->value('center_id')
            ->value('syukka_date')
            ->value('delivery_id')
            ->add('unprocessed', 'Search.Callback', [
                'callback' => function($query, $args, $filter) {
                    if (!empty($args['unprocessed'])) {
                        $query->where(['processed IS' => null]);
                    }
                }
            ]);

//        return $searchManager;
    }
}
