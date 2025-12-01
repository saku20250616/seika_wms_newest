<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;
use Cake\Validation\Validator;
use Search\Manager;

/**
 * ShiharaiRows Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Centers
 * @property \Cake\ORM\Association\BelongsTo $Origins
 * @property \Cake\ORM\Association\BelongsTo $Staffs
 *
 * @method \App\Model\Entity\ShiharaiRow get($primaryKey, $options = [])
 * @method \App\Model\Entity\ShiharaiRow newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\ShiharaiRow[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ShiharaiRow|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ShiharaiRow patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\ShiharaiRow[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\ShiharaiRow findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ShiharaiRowsTable extends Table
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

        $this->setTable('t_shiharai_rows');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Centers', [
            'foreignKey' => 'center_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('Origins', [
            'foreignKey' => 'origin_id',
            'joinType' => 'LEFT',
        ]);
        $this->belongsTo('Staffs', [
            'foreignKey' => 'staff_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('Products', [
            'foreignKey' => 'product_cd',
            'bindingKey' => 'cd',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('Vendors', [
            'foreignKey' => 'vendor_cd',
            'bindingKey' => 'cd',
            'joinType' => 'LEFT',
        ]);

        // Searchビヘイビアをセット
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
            ->requirePresence('vendor_cd', 'create')
            ->notEmpty('vendor_cd');

        $validator
            ->date('hacchu_date')
            ->requirePresence('hacchu_date', 'create')
            ->notEmpty('hacchu_date');

        $validator
            ->integer('seq_no')
            ->requirePresence('seq_no', 'create')
            ->notEmpty('seq_no');

        $validator
            ->date('nyuka_yotei_date')
            ->allowEmpty('nyuka_yotei_date');

//        $validator
//            ->integer('row_no')
//            ->requirePresence('row_no', 'create')
//            ->notEmpty('row_no');

        $validator
            ->requirePresence('location_cd', 'create')
            ->notEmpty('location_cd');

        $validator
            ->integer('product_cd')
            ->requirePresence('product_cd', 'create')
            ->notEmpty('product_cd');

        $validator
            ->decimal('irisuu')
            ->allowEmpty('irisuu');

        $validator
            ->decimal('quantity')
            ->requirePresence('quantity', 'create')
            ->notEmpty('quantity');

        $validator
            ->decimal('unit_cost')
            ->allowEmpty('unit_cost');

//        $validator
//            ->requirePresence('note', 'create')
//            ->notEmpty('note');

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
        $rules->add($rules->existsIn(['origin_id'], 'Origins'));
        $rules->add($rules->existsIn(['staff_id'], 'Staffs'));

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
////        $products = $this->Products;
//
//        $search
//            ->value('hacchu_date')
//            ->compare('hacchu_date_from', [
//                'operator' => '>=',
//                'field' => 'hacchu_date',
//            ])
//            ->compare('hacchu_date_to', [
//                'operator' => '<=',
//                'field' => 'hacchu_date',
//            ])
//            ->value('seq_no')
//            ->value('center_id')
//            ->value('location_cd')
//            ->value('vendor_cd')
//            ->value('product_cd')
//            ->value('origin_id')
//            ->value('irisuu')
//            ->add('group_cd', 'Search.Callback', [
//                'callback' => function($query, $args, $filter) {
//                    $query
//                        ->contain(['Products'])
//                        ->where(['Products.group_cd' => $args['group_cd']]);
//                }
//            ])
//            ->value('nyuka_yotei_date')
//            ->compare('nyuka_yotei_date_from', [
//                'operator' => '>=',
//                'field' => 'nyuka_yotei_date',
//            ])
//            ->compare('nyuka_yotei_date_to', [
//                'operator' => '<=',
//                'field' => 'nyuka_yotei_date',
//            ])
//            ->add('hacchu_no', 'Search.Callback', [
//                'callback' => function($query, $args, $filter) {
//                    $m = [];
//                    if (preg_match('/(\d{4})-(\d{8})-(\d{2})$/', $args['hacchu_no'], $m)) {
//                        $query->andWhere([
//                            'vendor_cd' => $m[1],
//                            'hacchu_date' => Date::createFromFormat('Ymd', $m[2])->format('Y-m-d'),
//                            'seq_no' => (int)$m[3]
//                        ]);
//                    }
//                }
//            ])
//            ->add('q', 'Search.Callback', [
//                'callback' => function($query, $args, $filter) {
//                    $query->contain(['Products'])
//                        ->andWhere([
//                            'OR' => [
//                                'Products.cd LIKE' => '%'.$args['q'].'%',
//                                'Products.name LIKE' => '%'.$args['q'].'%',
//                            ]]);
//                }
//            ]);
//
//        return $search;
//    }

    public function searchManager()
    {
        $searchManager = $this->behaviors()->Search->searchManager();

        $searchManager
            ->value('hacchu_date')
            ->compare('hacchu_date_from', [
                'operator' => '>=',
                'field' => 'hacchu_date',
            ])
            ->compare('hacchu_date_to', [
                'operator' => '<=',
                'field' => 'hacchu_date',
            ])
            ->value('seq_no')
            ->value('center_id')
            ->value('location_cd')
            ->value('vendor_cd')
            ->value('product_cd')
            ->value('origin_id')
            ->value('irisuu')
            ->add('group_cd', 'Search.Callback', [
                'callback' => function($query, $args, $filter) {
                    $query
                        ->contain(['Products'])
                        ->where(['Products.group_cd' => $args['group_cd']]);
                }
            ])
            ->value('nyuka_yotei_date')
            ->compare('nyuka_yotei_date_from', [
                'operator' => '>=',
                'field' => 'nyuka_yotei_date',
            ])
            ->compare('nyuka_yotei_date_to', [
                'operator' => '<=',
                'field' => 'nyuka_yotei_date',
            ])
            ->add('hacchu_no', 'Search.Callback', [
                'callback' => function($query, $args, $filter) {
                    $m = [];
                    if (preg_match('/(\d{4})-(\d{8})-(\d{2})$/', $args['hacchu_no'], $m)) {
                        $query->andWhere([
                            'vendor_cd' => $m[1],
                            'hacchu_date' => Date::createFromFormat('Ymd', $m[2])->format('Y-m-d'),
                            'seq_no' => (int)$m[3]
                        ]);
                    }
                }
            ])
            ->add('q', 'Search.Callback', [
                'callback' => function($query, $args, $filter) {
                    $query->contain(['Products'])
                        ->andWhere([
                            'OR' => [
                                'Products.cd LIKE' => '%'.$args['q'].'%',
                                'Products.name LIKE' => '%'.$args['q'].'%',
                            ]]);
                }
            ]);

        return $searchManager;
    }

    public function findDenpyou(Query $query, $options)
    {
//        $params = $this->filterParams($options);
        $params = $options;

        $subquery1 = $this->find();

        $subquery1
            ->find('search', ['search' => $params])
            ->select([
                'id' => $this->aliasField('id'),
                'nyuka_yotei_row_id' => $subquery1->expr()->add('null'),
                'center_id' => $this->aliasField('center_id'),
                'location_cd' => $this->aliasField('location_cd'),
                'vendor_cd' => $this->aliasField('vendor_cd'),
                'hacchu_date' => $this->aliasField('hacchu_date'),
                'seq_no' => $this->aliasField('seq_no'),
                'nyuka_yotei_date' => $this->aliasField('nyuka_yotei_date'),
                'product_cd' => $this->aliasField('product_cd'),
                'origin_id' => $this->aliasField('origin_id'),
                'irisuu' => $this->aliasField('irisuu'),
                'quantity' => $this->aliasField('quantity'),
                'unit_cost' => $this->aliasField('unit_cost'),
                'note' => $this->aliasField('note')
            ]);

        $nyukaYoteiRows = TableRegistry::get('NyukaYoteiRows');
//        $params = $nyukaYoteiRows->filterParams($options);
        $subquery2 = $nyukaYoteiRows->find('search', ['search' => $params]);
        $subquery2
            ->select([
                'id' => $subquery2->expr()->add('null'),
                'nyuka_yotei_row_id' => $nyukaYoteiRows->aliasField('id'),
                'center_id' => $nyukaYoteiRows->aliasField('center_id'),
                'location_cd' => $nyukaYoteiRows->aliasField('location_cd'),
                'vendor_cd' => $nyukaYoteiRows->aliasField('vendor_cd'),
                'hacchu_date' => $nyukaYoteiRows->aliasField('hacchu_date'),
                'seq_no' => $nyukaYoteiRows->aliasField('seq_no'),
                'nyuka_yotei_date' => $nyukaYoteiRows->aliasField('nyuka_yotei_date'),
                'product_cd' => $nyukaYoteiRows->aliasField('product_cd'),
                'origin_id' => $nyukaYoteiRows->aliasField('origin_id'),
                'irisuu' => $nyukaYoteiRows->aliasField('irisuu'),
                'quantity' => $subquery2->func()->sum('quantity'),
                'unit_cost' => $subquery2->expr()->add('null'),
                'note' => $subquery2->expr()->add("''"),
            ])
            ->group([
                'center_id',
                'location_cd',
                'vendor_cd',
                'hacchu_date',
                'seq_no',
                'nyuka_yotei_date',
                'product_cd',
                'origin_id',
                'irisuu',
            ]);

        $query
            ->select([
                'id' => $query->func()->max($this->aliasField('id')),
                'nyuka_yotei_row_id' => $query->func()->max($this->aliasField('nyuka_yotei_row_id')),
                'center_id' => $this->aliasField('center_id'),
                'location_cd' => $this->aliasField('location_cd'),
                'vendor_cd' => $this->aliasField('vendor_cd'),
                'hacchu_date' => $this->aliasField('hacchu_date'),
                'seq_no' => $this->aliasField('seq_no'),
                'nyuka_yotei_date' => $this->aliasField('nyuka_yotei_date'),
                'product_cd' => $this->aliasField('product_cd'),
                'origin_id' => $this->aliasField('origin_id'),
                'irisuu' => $this->aliasField('irisuu'),
                'quantity' => $query->func()->max($this->aliasField('quantity')),
                'unit_cost' => $query->func()->max($this->aliasField('unit_cost')),
                'note' => $query->func()->max($this->aliasField('note')),
                'Products__name' => $query->func()->min($this->Products->aliasField('name')),
                'Origins__name' => $query->func()->min($this->Origins->aliasField('name')),
            ])
            ->from([
                $this->alias() => $subquery1->union($subquery2)
            ])
            ->contain(['Products', 'Origins'])
            ->group([
                'center_id',
                'location_cd',
                'vendor_cd',
                'hacchu_date',
                'seq_no',
                'nyuka_yotei_date',
                'product_cd',
                'origin_id',
                'irisuu',
            ])
            ->order([
//                'center_id',
//                'location_cd',
                'vendor_cd',
                'hacchu_date',
                'seq_no',
                'nyuka_yotei_date',
                'product_cd',
                'origin_id',
                'irisuu',
            ]);

        return $query;
    }
}
