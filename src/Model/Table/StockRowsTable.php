<?php

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;
use Cake\Validation\Validator;
use Search\Manager;

/**
 * StockRows Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Centers
 * @property \Cake\ORM\Association\BelongsTo $Origins
 * @property \Cake\ORM\Association\BelongsTo $Reasons
 *
 * @method \App\Model\Entity\StockRow get($primaryKey, $options = [])
 * @method \App\Model\Entity\StockRow newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\StockRow[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\StockRow|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\StockRow patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\StockRow[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\StockRow findOrCreate($search, callable $callback = null, $options = [])
 * @method \Search\Manager searchManager()
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class StockRowsTable extends Table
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

        $this->setTable('t_stock_rows');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Centers', [
            'foreignKey' => 'center_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('Origins', [
            'foreignKey' => 'origin_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('Reasons', [
            'foreignKey' => 'reason_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('Locations', [
            'foreignKey' => 'location_cd',
            'bindingKey' => 'cd',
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
            ->requirePresence('location_cd', 'create')
            ->notEmptyString('location_cd');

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
            ->requirePresence('irisuu', 'create')
            ->notEmptyString('irisuu');

        $validator
            ->integer('theory_stock')
            ->requirePresence('theory_stock', 'create')
            ->notEmptyString('theory_stock');

        $validator
            ->integer('actualy_stock')
            ->requirePresence('actualy_stock', 'create')
            ->notEmptyString('actualy_stock');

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
//        $rules->add($rules->existsIn(['origin_id'], 'Origins'));
//        $rules->add($rules->existsIn(['reason_id'], 'Reasons'));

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
//            ->value('date')
//            ->add('stock_date', 'Search.Value', [
//                'field' => 'date'
//            ])
//            ->value('location_cd')
//            ->value('nyuka_date')
//            ->value('vendor_cd')
//            ->value('product_cd')
//            ->value('origin_id')
//            ->value('irisuu');
//
//        return $search;
//    }

    /**
     * setup search manager
     *
     * @return void
     */
    public function setupSearchManager(): void
    {
        $this->searchManager()
            ->value('center_id')
            ->value('date')
            ->add('stock_date', 'Search.Value', [
                'fields' => 'date'
            ])
            ->value('location_cd')
            ->value('nyuka_date')
            ->value('vendor_cd')
            ->value('product_cd')
            ->value('origin_id')
            ->value('irisuu');
    }

/*
    public function generateAdjustRows($centerId, $locationCd, $stockDate)
    {
        $params = [
            'center_id' => $centerId,
            'location_cd' => $locationCd,
            'stock_date' => $stockDate
        ];

        $TanaRowsTable = TableRegistry::get('TanaRows');

        $selectQuery = $TanaRowsTable->find('stock', $params);

        $insertQuery = $this->query();

        return $insertQuery
            ->insert([
                'date',
                'center_id',
                'location_cd',
                'nyuka_date',
                'vendor_cd',
                'product_cd',
                'origin_id',
                'irisuu',
                'theory_stock',
                'actualy_stock',
                'created',
                'modified'
            ])
            ->values($selectQuery)
            ->execute();
    }
*/
//    public function attachTanaRows()
//    {
//        $this->hasOne('TanaRows', [
//            'foreignKey' => [
//                'date',
//                'center_id',
//                'location_cd',
//                'product_cd',
//                'origin_id',
//                'irisuu',
//                'nyuka_date',
//                'vendor_cd'
//            ],
//            'bindingKey' => [
//                'date',
//                'center_id',
//                'location_cd',
//                'product_cd',
//                'origin_id',
//                'irisuu',
//                'nyuka_date',
//                'vendor_cd'
//            ],
//            'joinType' => 'LEFT',
//            'dependent' => false
//        ]);
//    }
}
