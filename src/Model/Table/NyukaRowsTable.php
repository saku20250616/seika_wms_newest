<?php
namespace App\Model\Table;

use ArrayObject;
use Cake\Datasource\EntityInterface;
use Cake\Event\Event;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * NyukaRows Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Centers
 * @property \Cake\ORM\Association\BelongsTo $Origins
 * @property \Cake\ORM\Association\BelongsTo $OrgOrigins
 * @property \Cake\ORM\Association\BelongsTo $NyukaYoteiRows
 *
 * @method \App\Model\Entity\NyukaRow get($primaryKey, $options = [])
 * @method \App\Model\Entity\NyukaRow newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\NyukaRow[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\NyukaRow|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\NyukaRow patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\NyukaRow[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\NyukaRow findOrCreate($search, callable $callback = null, $options = [])
 * @method array filterParams(array $array)
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class NyukaRowsTable extends Table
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

        $this->setTable('t_nyuka_rows');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        // Searchビヘイビアをセット
        $this->addBehavior('Search.Search');

        $this->belongsTo('Centers', [
            'foreignKey' => 'center_id',
            'joinType' => 'LEFT',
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
        $this->belongsTo('Origins', [
            'foreignKey' => 'origin_id',
            'type' => 'LEFT',
        ]);
        $this->belongsTo('Locations', [
            'foreignKey' => 'location_cd',
            'bindingKey' => 'cd',
            'type' => 'LEFT'
        ]);
        $this->belongsTo('NyukaYoteiRows', [
            'foreignKey' => 'nyuka_yotei_row_id',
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
            ->date('nyuka_date')
            ->allowEmptyDate('nyuka_date');

        $validator
            ->requirePresence('vendor_cd', 'create')
            ->notEmptyString('vendor_cd');

        $validator
            ->date('hacchu_date')
            ->requirePresence('hacchu_date', 'create')
            ->notEmptyDate('hacchu_date');

        $validator
            ->integer('seq_no')
            ->requirePresence('seq_no', 'create')
            ->notEmptyString('seq_no');

        $validator
            ->integer('row_no')
            ->requirePresence('row_no', 'create')
            ->notEmptyString('row_no');

        $validator
            ->integer('product_cd')
            ->requirePresence('product_cd', 'create')
            ->notEmptyString('product_cd');

        $validator
            ->decimal('irisuu')
            ->allowEmptyString('irisuu');

        $validator
            ->integer('org_irisuu')
            ->requirePresence('org_irisuu', 'create')
            ->allowEmptyString('org_irisuu');

        $validator
            ->boolean('genryo_flg')
            ->requirePresence('genryo_flg', 'create')
            ->notEmptyString('genryo_flg');

        $validator
            ->boolean('binshitei_flg')
            ->requirePresence('binshitei_flg', 'create')
            ->notEmptyString('binshitei_flg');

        $validator
            ->decimal('quantity')
            ->requirePresence('quantity', 'create')
            ->notEmptyString('quantity');

//        $validator
//            ->requirePresence('note', 'create')
//            ->notEmpty('note');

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
        $rules->add($rules->existsIn(['nyuka_yotei_row_id'], 'NyukaYoteiRows'));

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
//            ->value('hacchu_date')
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
//            ->compare('nyuka_date_from', [
//                'operator' => '>=',
//                'field' => 'nyuka_date',
//            ])
//            ->compare('nyuka_date_to', [
//                'operator' => '<=',
//                'field' => 'nyuka_date',
//            ])
//            ->value('nyuka_date')
//            ->add('stock_date', 'Search.Value', [
//                'field' => 'nyuka_date'
//            ])
//            ->value('checked_flg')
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
//            ]);
//
////        $search->value('staff_id');
//
//        return $search;
//    }

    public function searchManager()
    {
        $searchManager = $this->behaviors()->Search->searchManager();

        $searchManager
            ->value('hacchu_date')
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
            ->compare('nyuka_date_from', [
                'operator' => '>=',
                'fields' => 'nyuka_date',
            ])
            ->compare('nyuka_date_to', [
                'operator' => '<=',
                'fields' => 'nyuka_date',
            ])
            ->value('nyuka_date')
            ->add('stock_date', 'Search.Value', [
                'fields' => 'nyuka_date'
            ])
            ->value('checked_flg')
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
            ]);

        return $searchManager;
    }

    /**
     * 在庫抽出のためのサブクエリ生成
     * @param $conditions
     * @return \Cake\ORM\Query
     */
    public function getStockSubQuery($params)
    {
//        $subquery = $this->find('search', $this->filterParams($params));
        $subquery = $this->find('search', ['search' => $params]);

        $subquery->select([
        	'date' => $this->aliasField('nyuka_date'),
            'center_id' => $this->aliasField('center_id'),
            'location_cd' => $this->aliasField('location_cd'),
            'nyuka_date' => $this->aliasField('nyuka_date'),
            'vendor_cd' => $this->aliasField('vendor_cd'),
            'product_cd' => $this->aliasField('product_cd'),
            'origin_id' => $this->aliasField('origin_id'),
            'irisuu' => $this->aliasField('irisuu'),
            'quantity' => $this->aliasField('quantity')
        ]);

        $subquery->andWhere([ $this->aliasField('checked_flg') => true ]);

        return $subquery;
    }

    /**
     * 入荷検品
     * @param $nyukaYoteiRow
     * @param $data
     * @return mixed
     */
    public function stocked($nyukaYoteiRow, $data)
    {
        $entity = $this->find()
            ->where(['nyuka_yotei_row_id' => $nyukaYoteiRow->id])
            ->first();

        if ($entity) {

            $entity = $this->patchEntity($entity, $data);

        } else {

            $_data = [
                'hacchu_no'          => $nyukaYoteiRow->hacchu_no,
                'vendor_cd'          => $nyukaYoteiRow->vendor_cd,
                'hacchu_date'        => $nyukaYoteiRow->hacchu_date,
                'seq_no'             => $nyukaYoteiRow->seq_no,
                'row_no'             => $nyukaYoteiRow->row_no,
                'center_id'          => $nyukaYoteiRow->center_id,
                'location_cd'        => $nyukaYoteiRow->location_cd,
                'product_cd'         => $nyukaYoteiRow->product_cd,
                'origin_id'          => $data['origin_id'],
                'orig_origin_id'     => $nyukaYoteiRow->origin_id,
                'irisuu'             => $data['irisuu'],
                'orig_irisuu'        => $nyukaYoteiRow->irisuu,
                'genryo_flg'         => $nyukaYoteiRow->genryo_flg,
                'binshite_flg'       => $nyukaYoteiRow->binshitei_flg,
                'quantity'           => $data['quantity'],
                'note'               => '',
                'tanzaku_num'        => $data['tanzaku_num'],
                'nyuka_yotei_row_id' => $nyukaYoteiRow->id,
            ];

            $entity = $this->newEntity($_data);
        }

        return $this->save($entity);
    }

    /**
     * beforeSave
     * @param Event $event
     * @param EntityInterface $entity
     * @param ArrayObject $options
     */
    public function beforeSave(\Cake\Event\EventInterface $event, EntityInterface $entity, ArrayObject $options)
    {
        // 産地が未指定の場合は0をセット
        if (! $entity->origin_id) {
            $entity->origin_id = 0;
        }
        if (! $entity->org_origin_id) {
            $entity->org_origin_id = 0;
        }
    }

}
