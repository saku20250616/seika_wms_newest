<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use Search\Manager;

/**
 * MochikaeriRows Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Centers
 * @property \Cake\ORM\Association\BelongsTo $Origins
 * @property \Cake\ORM\Association\BelongsTo $Deliveries
 * @property \Cake\ORM\Association\BelongsTo $SyukkaShiziRows
 * @property \Cake\ORM\Association\BelongsTo $Staffs
 *
 * @method \App\Model\Entity\MochikaeriRow get($primaryKey, $options = [])
 * @method \App\Model\Entity\MochikaeriRow newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\MochikaeriRow[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\MochikaeriRow|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\MochikaeriRow patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\MochikaeriRow[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\MochikaeriRow findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class MochikaeriRowsTable extends Table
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

        $this->setTable('t_mochikaeri_rows');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Centers', [
            'foreignKey' => 'center_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('Origins', [
            'foreignKey' => 'origin_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('Deliveries', [
            'foreignKey' => 'delivery_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('SyukkaShiziRows', [
            'foreignKey' => 'syukka_shizi_row_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('Staffs', [
            'foreignKey' => 'staff_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('Vendors', [
            'foreignKey' => 'vendor_cd',
            'bindingKey' => 'cd',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('Products', [
            'foreignKey' => 'product_cd',
            'bindingKey' => 'cd',
            'joinType' => 'LEFT'
        ]);


		// Searchビヘイビアをセット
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
            ->date('hacchu_date')
            ->allowEmptyDate('hacchu_date');

        $validator
            ->integer('hacchu_seq_no')
            ->allowEmptyString('hacchu_seq_no');

        $validator
            ->date('syukka_date')
            ->requirePresence('syukka_date', 'create')
            ->notEmptyDate('syukka_date');

        $validator
            ->requirePresence('product_cd', 'create')
            ->notEmptyString('product_cd');

        $validator
            ->integer('irisuu')
            ->requirePresence('irisuu', 'create')
            ->notEmptyString('irisuu');

        $validator
            ->requirePresence('vendor_cd', 'create')
            ->notEmptyString('vendor_cd');

        $validator
            ->requirePresence('from_location_cd', 'create')
            ->notEmptyString('from_location_cd');

        $validator
            ->date('nyuka_date')
            ->requirePresence('nyuka_date', 'create')
            ->notEmptyDate('nyuka_date');

        $validator
            ->integer('total')
            ->requirePresence('total', 'create')
            ->notEmptyString('total');

        $validator
            ->integer('quantity')
            ->requirePresence('quantity', 'create')
            ->notEmptyString('quantity');

        $validator
            ->boolean('collect_flg')
            ->requirePresence('collect_flg', 'create')
            ->notEmptyString('collect_flg');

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
        $rules->add($rules->existsIn(['delivery_id'], 'Deliveries'));
        $rules->add($rules->existsIn(['syukka_shizi_row_id'], 'SyukkaShiziRows'));
        $rules->add($rules->existsIn(['staff_id'], 'Staffs'));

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
//			->value('nyuka_date')
//			->value('hacchu_date')
//			->value('hacchu_seq_no')
//			->add('location_cd', 'Search.Value', [
//				'field' => 'from_location_cd',
//			])
//			->value('vendor_cd')
//			->value('product_cd')
//			->value('origin_id')
//			->value('irisuu')
//			->value('staff_id')
//			->value('delivery_id')
//            ->add('stock_date', 'Search.Value', [
//                'field' => 'syukka_date'
//            ])
//			->add('q', 'Search.Callback', [
//				'callback' => function($query, $args, $filter) {
//					$query->contain(['Products'])
//						->andWhere([
//							'OR' => [
//								'Products.cd LIKE' => '%'.$args['q'].'%',
//								'Products.name LIKE' => '%'.$args['q'].'%',
//							]
//						]);
//				}
//			])
//			->add('hacchu_no', 'Search.Callback', [
//				'callback' => function($query, $args, $filter) {
//					$m = [];
//					if (preg_match('/(\d{4})-(\d{8})-(\d{2})$/', $args['hacchu_no'], $m)) {
//						$query->andWhere([
//							'vendor_cd' => $m[1],
//							'hacchu_date' => Date::createFromFormat('Ymd', $m[2])->format('Y-m-d'),
//							'hacchu_seq_no' => (int)$m[3]
//						]);
//					}
//				}
//			]);
//
//		return $search;
//	}

    public function setupSearchManager(): void
    {
        $this->searchManager()
            ->value('center_id')
            ->value('syukka_date')
            ->value('nyuka_date')
            ->value('hacchu_date')
            ->value('hacchu_seq_no')
            ->add('location_cd', 'Search.Value', [
                'fields' => 'from_location_cd',
            ])
            ->value('vendor_cd')
            ->value('product_cd')
            ->value('origin_id')
            ->value('irisuu')
            ->value('staff_id')
            ->value('delivery_id')
            ->add('stock_date', 'Search.Value', [
                'fields' => 'syukka_date'
            ])
            ->add('q', 'Search.Callback', [
                'callback' => function($query, $args, $filter) {
                    $query->contain(['Products'])
                        ->andWhere([
                            'OR' => [
                                'Products.cd LIKE' => '%'.$args['q'].'%',
                                'Products.name LIKE' => '%'.$args['q'].'%',
                            ]
                        ]);
                }
            ])
            ->add('hacchu_no', 'Search.Callback', [
                'callback' => function($query, $args, $filter) {
                    $m = [];
                    if (preg_match('/(\d{4})-(\d{8})-(\d{2})$/', $args['hacchu_no'], $m)) {
                        $query->andWhere([
                            'vendor_cd' => $m[1],
                            'hacchu_date' => Date::createFromFormat('Ymd', $m[2])->format('Y-m-d'),
                            'hacchu_seq_no' => (int)$m[3]
                        ]);
                    }
                }
            ]);
	}

    /**
     * 在庫抽出用サブクエリ
     * @param $params
     * @return Query
     */
	public function getStockSubQuery($params): Query
    {
        $subquery = $this->find('search', ['search' => $params]);

        $subquery->select([
            'center_id'   => $this->aliasField('center_id'),
            'location_cd' => $this->aliasField('from_location_cd'),
            'nyuka_date'  => $this->aliasField('nyuka_date'),
            'vendor_cd'   => $this->aliasField('vendor_cd'),
            'product_cd'  => $this->aliasField('product_cd'),
            'origin_id'   => $this->aliasField('origin_id'),
            'irisuu'      => $this->aliasField('irisuu'),
            'quantity'    => $subquery->expr()->add($this->aliasField('quantity') . '* -1'),
        ]);

        return $subquery;
    }
}
