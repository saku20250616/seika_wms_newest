<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use Search\Manager;

/**
 * FuriwakeRows Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Centers
 * @property \Cake\ORM\Association\BelongsTo $Deliveries
 * @property \Cake\ORM\Association\BelongsTo $Origins
 *
 * @method \App\Model\Entity\FuriwakeRow get($primaryKey, $options = [])
 * @method \App\Model\Entity\FuriwakeRow newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\FuriwakeRow[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\FuriwakeRow|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\FuriwakeRow patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\FuriwakeRow[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\FuriwakeRow findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FuriwakeRowsTable extends Table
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

        $this->setTable('t_furiwake_rows');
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
        $this->belongsTo('Products', [
            'foreignKey' => 'product_cd',
            'bindingKey' => 'cd',
            'joinType' => 'LEFT',
        ]);

        $this->hasMany('FuriwakeAllocations', [
            'foreignKey' => 'furiwake_row_id',
            'dependent' => true,
        ]);

        $this->hasMany('SyukkaShiziRows', [
            'foreignKey' => 'furiwake_row_id',
            'dependent' => false,
        ]);

        $this->addBehavior('Search.Search');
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
            ->requirePresence('product_cd', 'create')
            ->notEmpty('product_cd');

        $validator
            ->integer('staff_cd')
            ->requirePresence('staff_cd', 'create')
            ->notEmpty('staff_cd');

//        $validator
//            ->integer('kakou_kbn')
//            ->requirePresence('kakou_kbn', 'create')
//            ->notEmpty('kakou_kbn');

//        $validator
//            ->requirePresence('shipping_cd', 'create')
//            ->notEmpty('shipping_cd');

        $validator
            ->date('syukka_date')
            ->requirePresence('syukka_date', 'create')
            ->notEmpty('syukka_date');

        $validator
            ->integer('irisuu')
            ->requirePresence('irisuu', 'create')
            ->notEmpty('irisuu');

//        $validator
//            ->requirePresence('irisuu_unit', 'create')
//            ->notEmpty('irisuu_unit');

        $validator
            ->integer('stock_quantity');
//            ->requirePresence('stock_quantity', 'create')
//            ->notEmpty('stock_quantity');

        $validator
            ->integer('order_quantity')
            ->requirePresence('order_quantity', 'create')
            ->allowEmpty('order_quantity');

//        $validator
//            ->requirePresence('origin_name', 'create')
//            ->allowEmpty('origin_name');

        $validator
            ->dateTime('processed')
            ->allowEmpty('processed');

        $validator
            ->dateTime('deleted')
            ->allowEmpty('deleted');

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

        return $rules;
    }

//    /**
//     * 検索パラメーター設定
//     * @return Manager
//     */
//    public function searchConfiguration()
//    {
//        $search = new Manager($this);
//
//        $search
//            ->value('center_id')
//            ->value('syukka_date')
//            ->value('product_cd')
//            ->value('origin_id')
//            ->value('irisuu')
//            ->value('delivery_id')
//            ->value('staff_id')
//            ->value('keppin_flg')
//            ->add('unprocessed', 'Search.Callback', [
//                'callback' => function($query, $args, $filter) {
//                    if (!empty($args['unprocessed'])) {
//                        $query->where(['processed IS' => null]);
//                    }
//                }
//            ])
//            ->add('empty_origin_id', 'Search.Callback', [
//                'callback' => function($query, $args, $filter) {
//                    $query->where([
//                        'OR' => [
//                            ['origin_id' => $args['empty_origin_id']],
//                            ['origin_id' => 0]
//                        ]
//                    ]);
//                }
//            ]);
//
//        return $search;
//    }

    public function searchManager()
    {
        $searchManager = $this->behaviors()->Search->searchManager();

        $searchManager
            ->value('center_id')
            ->value('syukka_date')
            ->value('product_cd')
            ->value('origin_id')
            ->value('irisuu')
            ->value('delivery_id')
            ->value('staff_id')
            ->value('keppin_flg')
            ->add('unprocessed', 'Search.Callback', [
                'callback' => function($query, $args, $filter) {
                    if (!empty($args['unprocessed'])) {
                        $query->where(['processed IS' => null]);
                    }
                }
            ])
            ->add('empty_origin_id', 'Search.Callback', [
                'callback' => function($query, $args, $filter) {
                    $query->where([
                        'OR' => [
                            ['origin_id' => $args['empty_origin_id']],
                            ['origin_id' => 0]
                        ]
                    ]);
                }
            ]);

        return $searchManager;
    }
}
