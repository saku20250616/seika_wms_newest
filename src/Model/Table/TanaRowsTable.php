<?php

namespace App\Model\Table;

use App\Exception\AppSaveErrorException;
use Cake\I18n\Date;
use Cake\I18n\FrozenDate;
use Cake\Log\Log;
use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;
use Cake\Validation\Validator;
use Search\Manager;

/**
 * TanaRows Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Tanas
 * @property \Cake\ORM\Association\BelongsTo $Origins
 * @property \Cake\ORM\Association\BelongsTo $Vendors
 * @property \Cake\ORM\Association\BelongsTo $Products
 * @property \Cake\ORM\Association\BelongsTo $Locations
 *
 * @method \App\Model\Entity\TanaRow get($primaryKey, $options = [])
 * @method \App\Model\Entity\TanaRow newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\TanaRow[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\TanaRow|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\TanaRow patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\TanaRow[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\TanaRow findOrCreate($search, callable $callback = null, $options = [])
 * @method array filterParams(array $array)
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class TanaRowsTable extends Table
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

        $this->setTable('t_tana_rows');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->addBehavior('Search.Search');

        $this->belongsTo('Centers', [
            'foreignKey' => 'center_id',
            'joinType' => 'INNER',
        ]);

//        $this->belongsTo('Tanas', [
//            'foreignKey' => 'tana_id',
//            'joinType' => 'INNER'
//        ]);
        $this->belongsTo('Origins', [
            'foreignKey' => 'origin_id',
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
            'joinTYpe' => 'LEFT'
        ]);
        $this->belongsTo('Locations', [
            'foreignKey' => 'location_cd',
            'bindingKey' => 'cd',
            'joinType' => 'LEFT'
        ]);
//        $this->belongsTo('StockRows', [
//        	'foreignKey' => [
//        		'date',
//				'center_id',
//				'location_cd',
//				'nyuka_date',
//				'vendor_cd',
//				'product_cd',
//				'origin_id',
//				'irisuu',
//			],
//			'bindingKey' => [
//				'date',
//				'center_id',
//				'location_cd',
//				'nyuka_date',
//				'vendor_cd',
//				'product_cd',
//				'origin_id',
//				'irisuu'
//			],
//			'joinType' => 'LEFT'
//		]);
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
            ->notBlank('product_cd');

        $validator
            ->integer('irisuu')
            ->requirePresence('irisuu', 'create')
            ->notBlank('irisuu');

        $validator
            ->date('nyuka_date')
            ->requirePresence('nyuka_date', 'create')
            ->notEmptyDate('nyuka_date');

        $validator
            ->requirePresence('vendor_cd', 'create')
            ->notBlank('vendor_cd');

        $validator
            ->integer('quantity')
            ->requirePresence('quantity', 'create')
            ->notBlank('quantity');

        $validator
            ->dateTime('deleted')
            ->allowEmptyString('deleted');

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
//        $rules->add($rules->existsIn(['tana_id'], 'Tanas'));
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
//            ->value('date')
//            ->compare('date_from', [
//                'operator' => '>=',
//                'field' => 'date',
//            ])
//            ->compare('date_to', [
//                'operator' => '<=',
//                'field' => 'date',
//            ])
//            ->value('location_cd')
//            ->value('vendor_cd')
//            ->value('product_cd')
//            ->value('origin_id')
//            ->value('irisuu')
//            ->value('nyuka_date')
//            ->add('q', 'Search.Callback', [
//                'callback' => function ($query, $args, $filter) {
//                    $query->contain(['Products'])
//                        ->andWhere([
//                            'OR' => [
//                                'Products.cd LIKE' => '%' . $args['q'] . '%',
//                                '`Products`.`name` collate utf8_unicode_ci LIKE' => '%' . $args['q'] . '%',
//                            ]
//                        ]);
//                }
//            ])
//            ->add('hacchu_date', 'Search.Callback', [
//                'callback' => function ($query, $args, $filter) {
//                    $query->where(function ($exp, $q) {
//                        return $exp->isNull('id');
//                    });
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
            ->value('date')
            ->compare('date_from', [
                'operator' => '>=',
                'fields' => 'date',
            ])
            ->compare('date_to', [
                'operator' => '<=',
                'fields' => 'date',
            ])
            ->value('location_cd')
            ->value('vendor_cd')
            ->value('product_cd')
            ->value('origin_id')
            ->value('irisuu')
            ->value('nyuka_date')
            ->add('q', 'Search.Callback', [
                'callback' => function ($query, $args, $filter) {
                    $query->contain(['Products'])
                        ->andWhere([
                            'OR' => [
                                'Products.cd LIKE' => '%' . $args['q'] . '%',
                                '`Products`.`name` collate utf8_unicode_ci LIKE' => '%' . $args['q'] . '%',
                            ]
                        ]);
                }
            ])
            ->add('hacchu_date', 'Search.Callback', [
                'callback' => function ($query, $args, $filter) {
                    $query->where(function ($exp, $q) {
                        return $exp->isNull('id');
                    });
                }
            ]);

        return $searchManager;
    }

    /**
     * 仮在庫ファインダー
     * @param Query $query
     * @param array $options
     * @return Query
     */
    public function findTemporaryStock(Query $query, $options = [])
    {
        $nyukaYoteiRows = TableRegistry::getTableLocator()->get('NyukaYoteiRows');
        $syukkaShiziRows = TableRegistry::getTableLocator()->get('SyukkaShiziRows');

        if (!empty($options['stock_date'])) {
            $options['date'] = Date::parse($options['stock_date'])
                ->addDay(-1)
                ->format('Y-m-d');
        }

//        $subquery = $this->find('search', $this->filterParams($options))
        $subquery = $this->find('search', ['search' => $options])
            ->select([
                'center_id' => $this->aliasField('center_id'),
                'location_cd' => $this->aliasField('location_cd'),
                'nyuka_date' => $this->aliasField('nyuka_date'),
                'vendor_cd' => $this->aliasField('vendor_cd'),
                'product_cd' => $this->aliasField('product_cd'),
                'origin_id' => $this->aliasField('origin_id'),
                'irisuu' => $this->aliasField('irisuu'),
//                'hacchu_date' => $query->newExpr()->add('NULL'),
//                'hacchu_seq_no' => $query->newExpr()->add('NULL'),
                'hacchu_no' => $query->expr()->add('NULL'),
                'quantity' => $this->aliasField('quantity'),
                'tana_row_id' => $this->aliasField('id'),
                'nyuka_yotei_row_id' => $query->expr()->add('NULL'),
            ]);

        $subquery
            ->union($nyukaYoteiRows->getTemporaryStockSubQuery($options))
            ->union($syukkaShiziRows->getTemporaryStockOutSubQuery($options))
            ->union($syukkaShiziRows->getTemporaryStockInSubQuery($options));

        $query
            ->select([
                $this->aliasField('center_id'),
                $this->aliasField('location_cd'),
                $this->aliasField('hacchu_no'),
                $this->aliasField('nyuka_date'),
                $this->aliasField('vendor_cd'),
                $this->aliasField('product_cd'),
                $this->aliasField('origin_id'),
                $this->aliasField('irisuu'),
                'stock' => $query->func()->sum($this->aliasField('quantity')),
                $this->aliasField('tana_row_id'),
                $this->aliasField('nyuka_yotei_row_id'),
                $this->Products->aliasField('name'),
                $this->Vendors->aliasField('name'),
                $this->Origins->aliasField('name'),
                $this->Locations->aliasField('name'),
            ])
            ->from([$this->getAlias() => $subquery])
            ->contain(['Products', 'Vendors', 'Origins', 'Locations'])
            ->group([
                $this->aliasField('center_id'),
                $this->aliasField('location_cd'),
                $this->aliasField('hacchu_no'),
                $this->aliasField('nyuka_date'),
                $this->aliasField('vendor_cd'),
                $this->aliasField('product_cd'),
                $this->aliasField('origin_id'),
                $this->aliasField('irisuu') ,
                $this->aliasField('tana_row_id'),
                $this->aliasField('nyuka_yotei_row_id'),
            ])
            ->having([
                'stock >' => 0
            ]);

//        return $groupQuery;
        return $query;
    }

    /**
     * 仮在庫ファインダー(入荷日なしで数量まとめる)
     * @param Query $query
     * @param array $options
     * @return Query
     */
    public function findTemporaryStock2(Query $query, array $options = [])
    {
        $nyukaYoteiRows = TableRegistry::getTableLocator()->get('NyukaYoteiRows');
        $syukkaShiziRows = TableRegistry::getTableLocator()->get('SyukkaShiziRows');

        if (!empty($options['stock_date'])) {
            $options['date'] = FrozenDate::parse($options['stock_date'])
                ->addDay(-1)
                ->format('Y-m-d');
        }

//        $subquery = $this->find('search', $this->filterParams($options))
        $subquery = $this->find('search', ['search' => $options])
            ->select([
                'center_id' => $this->aliasField('center_id'),
                'location_cd' => $this->aliasField('location_cd'),
                'nyuka_date' => $this->aliasField('nyuka_date'),
                'vendor_cd' => $this->aliasField('vendor_cd'),
                'product_cd' => $this->aliasField('product_cd'),
                'origin_id' => $this->aliasField('origin_id'),
                'irisuu' => $this->aliasField('irisuu'),
//				'hacchu_date' => $query->newExpr()->add('NULL'),
//				'hacchu_seq_no' => $query->newExpr()->add('NULL'),
                'hacchu_no' => $query->expr()->add('NULL'),
                'quantity' => $this->aliasField('quantity'),
                'tana_row_id' => $this->aliasField('id'),
                'nyuka_yotei_row_id' => $query->expr()->add('NULL')
            ]);

        $subquery
            ->union($nyukaYoteiRows->getTemporaryStockSubQuery($options))
            ->union($syukkaShiziRows->getTemporaryStockOutSubQuery($options))
            ->union($syukkaShiziRows->getTemporaryStockInSubQuery($options));

        $query
            ->select([
                $this->aliasField('center_id'),
                $this->aliasField('location_cd'),
//				$this->aliasField('hacchu_date'),
//				$this->aliasField('hacchu_seq_no'),
                $this->aliasField('hacchu_no'),
//				$this->alias().'.nyuka_date',
                $this->aliasField('vendor_cd'),
                $this->aliasField('product_cd'),
                $this->aliasField('origin_id'),
                $this->aliasField('irisuu'),
                'stock' => $query->func()->sum($this->aliasField('quantity')),
                $this->Products->aliasField('name'),
                $this->Vendors->aliasField('name'),
                $this->Origins->aliasField('name'),
                $this->Locations->aliasField('name'),
            ])
            ->from([$this->getAlias() => $subquery])
            ->contain(['Products', 'Vendors', 'Origins', 'Locations'])
            ->group([
                $this->aliasField('center_id'),
                $this->aliasField('location_cd'),
//				$this->aliasField('hacchu_date'),
//				$this->aliasField('hacchu_seq_no'),
                $this->aliasField('hacchu_no'),
//				$this->alias().'.nyuka_date',
                $this->aliasField('vendor_cd'),
                $this->aliasField('product_cd'),
                $this->aliasField('origin_id'),
                $this->aliasField('irisuu'),
            ])
            ->having([
                'stock >' => 0
            ]);

        return $query;
    }

    /**
     * 仮在庫ファインダー
     * @param Query $query
     * @param array $options
     * @return Query
     */
    public function findTheoryStock2(Query $query, $options = [])
    {
        $nyukaYoteiRows = TableRegistry::get('NyukaYoteiRows');
        $syukkaRows = TableRegistry::get('SyukkaRows');
        $mochikaeriRows = TableRegistry::get('MochikaeriRows');

        if (!empty($options['stock_date'])) {
            $options['date'] = Date::parse($options['stock_date'])
                ->addDay(-1)
                ->format('Y-m-d');
        }

        // 前日棚卸在庫
//        $subquery = $this->find('search', $this->filterParams($options))
        $subquery = $this->find('search', ['search' => $options])
            ->select([
                'center_id' => $this->aliasField('center_id'),
                'location_cd' => $this->aliasField('location_cd'),
                'nyuka_date' => $this->aliasField('nyuka_date'),
                'vendor_cd' => $this->aliasField('vendor_cd'),
                'product_cd' => $this->aliasField('product_cd'),
                'origin_id' => $this->aliasField('origin_id'),
                'irisuu' => $this->aliasField('irisuu'),
                'quantity' => $this->aliasField('quantity'),
            ]);

        $subquery
            ->union($nyukaYoteiRows->getStockSubQuery($options))
            ->union($syukkaRows->getStockSubQuery($options))
            ->union($mochikaeriRows->getStockSubQuery($options));

//        $groupQuery = $this->find();

//        $groupQuery
        $query
            ->select([
                $this->aliasField('center_id'),
                $this->aliasField('location_cd'),
                $this->aliasField('nyuka_date'),
                $this->aliasField('vendor_cd'),
                $this->aliasField('product_cd'),
                $this->aliasField('origin_id'),
                $this->aliasField('irisuu'),
                'stock' => $query->func()->sum($this->aliasField('quantity')),
                $this->Products->aliasField('name'),
                $this->Vendors->aliasField('name'),
                $this->Origins->aliasField('name'),
                $this->Locations->aliasField('name'),
            ])
            ->from([$this->getAlias() => $subquery])
            ->contain(['Products', 'Vendors', 'Origins', 'Locations'])
            ->group([
                $this->aliasField('center_id'),
                $this->aliasField('location_cd'),
                $this->aliasField('nyuka_date'),
                $this->aliasField('vendor_cd'),
                $this->aliasField('product_cd'),
                $this->aliasField('origin_id'),
                $this->aliasField('irisuu'),
                $this->Products->aliasField('name'),
                $this->Vendors->aliasField('name'),
                $this->Origins->aliasField('name'),
                $this->Locations->aliasField('name'),
            ]);

//        return $groupQuery;
        return $query;
    }

    /**
     * 理論在庫ファインダー
     * @param Query $query
     * @param array $options
     * @return Query
     */
    public function findTheoryStock(Query $query, $options = [])
    {
//        $nyukaRows = TableRegistry::get('NyukaRows');
//        $syukkaShiziRows = TableRegistry::get('SyukkaShiziRows');
//
//        if (!empty($options['stock_date'])) {
//            $options['date'] = Date::parse($options['stock_date'])
//                ->addDay(-1)
//                ->format('Y-m-d');
//        }
//
//        $subquery = $this->find('search', $this->filterParams($options))
//            ->select([
//                'center_id' => $this->alias().'.center_id',
//                'location_cd' => $this->alias().'.location_cd',
//                'nyuka_date' => $this->alias().'.nyuka_date',
//                'vendor_cd' => $this->alias().'.vendor_cd',
//                'product_cd' => $this->alias().'.product_cd',
//                'origin_id'=> $this->alias().'.origin_id',
//                'irisuu' => $this->alias().'.irisuu',
//                'quantity' => $this->alias().'.quantity'
//            ]);
//
//        $subquery
//            ->union($nyukaRows->getStockSubQuery($options))
//            ->union($syukkaShiziRows->getTheoryStockOutSubQuery($options));

        $subquery = $this->_getUnionQuery($options);

        $query
            ->select([
                $this->aliasField('center_id'),
                $this->aliasField('location_cd'),
                $this->aliasField('nyuka_date'),
                $this->aliasField('vendor_cd'),
                $this->aliasField('product_cd'),
                $this->aliasField('origin_id'),
                $this->aliasField('irisuu'),
                'stock' => $query->func()->sum($this->aliasField('quantity')),
                $this->Products->aliasField('name'),
                $this->Vendors->aliasField('name'),
                $this->Origins->aliasField('name'),
                $this->Locations->aliasField('name'),
            ])
            ->from([$this->getAlias() => $subquery])
            ->contain(['Products', 'Vendors', 'Origins', 'Locations'])
            ->group([
                $this->aliasField('center_id'),
                $this->aliasField('location_cd'),
                $this->aliasField('nyuka_date'),
                $this->aliasField('vendor_cd'),
                $this->aliasField('product_cd'),
                $this->aliasField('origin_id'),
                $this->aliasField('irisuu'),
            ]);

//        return $groupQuery;
        return $query;
    }

    /**
     * @param Query $query
     * @param $options
     * @return array|Query
     */
    public function findTanaInput(Query $query, $options)
    {
//        $params = $options['search'];
        $params = $options;
        $params['stock_date'] = $params['date'];
        unset($params['date']);

        $stockQuery = $this->_getStockQuery($params);

        $query->find('search', ['search' => $options])
            ->select([
                'id' => $this->aliasField('id'),
                'date' => $this->aliasField('date'),
                'center_id' => $this->aliasField('center_id'),
                'location_cd' => $this->aliasField('location_cd'),
                'nyuka_date' => $this->aliasField('nyuka_date'),
                'vendor_cd' => $this->aliasField('vendor_cd'),
                'product_cd' => $this->aliasField('product_cd'),
                'origin_id' => $this->aliasField('origin_id'),
                'irisuu' => $this->aliasField('irisuu'),
                'quantity' => $this->aliasField('quantity'),
                'note' => $this->aliasField('note'),
            ]);

        return $this->find()
            ->select([
                $this->aliasField('id'),
                $this->aliasField('date'),
                $this->aliasField('center_id'),
                $this->aliasField('location_cd'),
                $this->aliasField('nyuka_date'),
                $this->aliasField('vendor_cd'),
                $this->aliasField('product_cd'),
                $this->aliasField('origin_id'),
                $this->aliasField('irisuu'),
                $this->aliasField('quantity'),
                $this->aliasField('note'),
                'stock' => 'Stocks.theory_stock',
                'Products__name' => $this->Products->aliasField('name'),
                'Vendors__name' => $this->Vendors->aliasField('name'),
                'Origins__name' => $this->Origins->aliasField('name'),
            ])
            ->from([$this->getAlias() => $query])
            ->contain(['Products', 'Origins', 'Vendors'])
            ->leftJoin(
                ['Stocks' => $stockQuery],
                [
                    $this->aliasField('date') . '=Stocks.date',
                    $this->aliasField('center_id') . '=Stocks.center_id',
                    $this->aliasField('location_cd') . '=Stocks.location_cd',
// 2023-04-19 棚卸レコードと理論在庫数の結合条件から入荷日を外す　
//                    $this->aliasField('nyuka_date') . '=Stocks.nyuka_date',
//                    $this->aliasField('vendor_cd') . '=Stocks.vendor_cd',
                    $this->aliasField('product_cd') . '=Stocks.product_cd',
                    $this->aliasField('origin_id') . '=Stocks.origin_id',
                    $this->aliasField('irisuu') . '=Stocks.irisuu',
                ]
            );
    }

    private function _getUnionQuery($options)
    {
        /** @var NyukaRowsTable $nyukaRows */
        $nyukaRows = TableRegistry::getTableLocator()->get('NyukaRows');
        /** @var SyukkaShiziRowsTable $syukkaShiziRows */
        $syukkaShiziRows = TableRegistry::getTableLocator()->get('SyukkaShiziRows');

        if (!empty($options['stock_date'])) {
            $options['date'] = Date::parse($options['stock_date'])
                ->addDay(-1)
                ->format('Y-m-d');
        }

//        $query = $this->find('search', $this->filterParams($options));
        $query = $this->find('search', ['search' => $options]);
        $query
            ->select([
                'date' => $query->expr()->add("DATE_ADD(" . $this->aliasField('date') . ", INTERVAL 1 DAY)"),
                'center_id' => $this->aliasField('center_id'),
                'location_cd' => $this->aliasField('location_cd'),
                'nyuka_date' => $this->aliasField('nyuka_date'),
                'vendor_cd' => $this->aliasField('vendor_cd'),
                'product_cd' => $this->aliasField('product_cd'),
                'origin_id' => $this->aliasField('origin_id'),
                'irisuu' => $this->aliasField('irisuu'),
                'quantity' => $this->aliasField('quantity')
            ])
            ->unionAll($nyukaRows->getStockSubQuery($options))
            ->unionAll($syukkaShiziRows->getTheoryStockOutSubQuery($options));

        // 集計対象が本部の場合
        if ($this->isHonbu($options['location_cd'])) {
            $options2 = $options;
            $locationCd = $options2['location_cd'];
//            unset($options2['location_cd']);
            // 市場からの持帰出荷分を対象
            $options2['location_cd'] = "1{$options['center_id']}002";

            $query2 = $syukkaShiziRows->find();
            $subQuery2 = $query2
                ->contain(false)
                ->find('search', ['search' => $options2])
//                ->andWhere(['SyukkaShiziRows.from_location_cd <>' => $locationCd])
                ->select([
                    'date' => 'SyukkaShiziRows.syukka_date',
                    'center_id' => 'SyukkaShiziRows.center_id',
                    'location_cd' => $query->expr()->add("'{$locationCd}'"),
                    'nyuka_date' => 'SyukkaShiziRows.nyuka_date',
                    'vendor_cd' => 'SyukkaShiziRows.vendor_cd',
                    'product_cd' => 'SyukkaShiziRows.product_cd',
                    'origin_id' => 'SyukkaShiziRows.origin_id',
                    'irisuu' => 'SyukkaShiziRows.irisuu',
                    'quantity' => $query2->expr()->add('Allocations.quantity * -1')
                ])
                ->matching('Allocations.Locations', function ($q) {
                    return $q->where([
                        'Locations.type' => 2,
                        'Locations.yokomochi_location_cd IS' => NULL
                    ]);
                });

            $query->unionAll($subQuery2);
        }

        return $query;
    }

    /**
     * ロケーションCDが本部であるか？
     * @param $locationCd
     * @return bool
     */
    private function isHonbu($locationCd)
    {
        return !!preg_match('/^\d{4}001$/', $locationCd);
    }

    /**
     * 前日棚卸 + 当日入荷検品 - 当日出荷検品 - 当日出荷指示他倉庫分
     * この集計はセンター倉庫専用
     *
     * @param $options
     * @return Query
     */
    private function _getNyukaSyukkaUnionQuery($options)
    {
        /** @var \App\Model\Table\NyukaRowsTable $NyukaRowsTable */
        $NyukaRowsTable = TableRegistry::get('NyukaRows');
        /** @var \App\Model\Table\SyukkaRowsTable $SyukkaRowsTable */
        $SyukkaRowsTable = TableRegistry::get('SyukkaRows');

        if (!empty($options['stock_date'])) {
            // 前日の棚卸在庫を所得するため当日-1
            $options['date'] = Date::parse($options['stock_date'])
                ->addDay(-1)
                ->format('Y-m-d');
        }

//        $query = $this->find('search', $this->filterParams($options));
        $query = $this->find('search', ['search' => $options]);
        $query
            ->select([
                'date' => $query->expr()->add("DATE_ADD(" . $this->aliasField('date') . ", INTERVAL 1 DAY)"),
                'center_id' => $this->aliasField('center_id'),
                'location_cd' => $this->aliasField('location_cd'),
                'nyuka_date' => $this->aliasField('nyuka_date'),
                'vendor_cd' => $this->aliasField('vendor_cd'),
                'product_cd' => $this->aliasField('product_cd'),
                'origin_id' => $this->aliasField('origin_id'),
                'irisuu' => $this->aliasField('irisuu'),
                'quantity' => $this->aliasField('quantity')
            ])
            ->union($NyukaRowsTable->getStockSubQuery($options))        // 当日入荷検品
            ->union($SyukkaRowsTable->getStockSubQuery($options, true));// 当日出荷検品

        return $query;
    }

    private function _getStockQuery($options)
    {
        $query = $this->find();

        $query
            ->select([
                'date' => $this->aliasField('date'),
                'center_id' => $this->aliasField('center_id'),
                'location_cd' => $this->aliasField('location_cd'),
//                'nyuka_date' => $this->aliasField('nyuka_date'),
//                'vendor_cd' => $this->aliasField('vendor_cd'),
                'product_cd' => $this->aliasField('product_cd'),
                'origin_id' => $this->aliasField('origin_id'),
                'irisuu' => $this->aliasField('irisuu'),
                'theory_stock' => $query->func()->sum('quantity'),
                'actualy_stock' => 0,
            ])
            ->from([$this->getAlias() => $this->_getUnionQuery($options)])
            ->group([
                $this->aliasField('date'),
                $this->aliasField('center_id'),
                $this->aliasField('location_cd'),
// 2023-04-19 入荷日を古いもので丸める仕様の場合、棚卸としては入荷日はグルーピング条件から外す
//                $this->aliasField('nyuka_date'),
//                $this->aliasField('vendor_cd'),
                $this->aliasField('product_cd'),
                $this->aliasField('origin_id'),
                $this->aliasField('irisuu'),
            ]);

        return $query;
    }

    /**
     * 前日在庫、入荷履歴、出荷履歴から理論在庫求めるサブクエリ(センター倉庫専用)
     * @param $options
     * @return Query
     */
    private function _getRealStockQuery($options)
    {
        $query = $this->find();

        $query
            ->select([
                'date' => $this->aliasField('date'),
                'center_id' => $this->aliasField('center_id'),
                'location_cd' => $this->aliasField('location_cd'),
                'nyuka_date' => $this->aliasField('nyuka_date'),
                'vendor_cd' => $this->aliasField('vendor_cd'),
                'product_cd' => $this->aliasField('product_cd'),
                'origin_id' => $this->aliasField('origin_id'),
                'irisuu' => $this->aliasField('irisuu'),
                'theory_stock' => $query->func()->sum('quantity'),
                'actualy_stock' => 0,
            ])
            ->from([$this->alias() => $this->_getNyukaSyukkaUnionQuery($options)])
            ->group([
                $this->aliasField('center_id'),
                $this->aliasField('location_cd'),
                $this->aliasField('nyuka_date'),
                $this->aliasField('vendor_cd'),
                $this->aliasField('product_cd'),
                $this->aliasField('origin_id'),
                $this->aliasField('irisuu'),
            ]);

        return $query;
    }

//    /**
//     * 在庫調整用クエリ
//     * @param Query $query
//     * @param array $options
//     * @return Query
//     */
//    public function findStockAdjust(Query $query, $options = [])
//    {
//        $this->attachStockRowsAssoc();
//
//        $params = $options;
//        $params['date'] = $params['stock_date'];
//        unset($params['stock_date']);
//
//        $subquery = $this->find('search', $this->filterParams($params))
//            ->select([
//                'date' => $this->aliasField('date'),
//                'center_id' => $this->aliasField('center_id'),
//                'location_cd' => $this->aliasField('location_cd'),
//                'nyuka_date' => $this->aliasField('nyuka_date'),
//                'vendor_cd' => $this->aliasField('vendor_cd'),
//                'product_cd' => $this->aliasField('product_cd'),
//                'origin_id' => $this->aliasField('origin_id'),
//                'irisuu' => $this->aliasField('irisuu'),
//                'theory_stock' => 0,
//                'actualy_stock' => $this->aliasField('quantity')
//            ]);
//
//        $query
//            ->select([
//                'id' => $subquery->func()->min($this->StockRows->aliasField('id')),
////				'date' => $subquery->func()->max($this->aliasField('date')),
//                $this->aliasField('date'),
//                $this->aliasField('center_id'),
//                $this->aliasField('location_cd'),
//                $this->aliasField('nyuka_date'),
//                $this->aliasField('vendor_cd'),
//                $this->aliasField('product_cd'),
//                $this->aliasField('origin_id'),
//                $this->aliasField('irisuu'),
//                'theory_stock' => $subquery->func()->sum($this->aliasField('theory_stock')),
//                'actualy_stock' => $subquery->func()->sum($this->aliasField('actualy_stock')),
//                'reason_id' => $subquery->func()->min($this->StockRows->aliasField('reason_id')),
//                'Products__name' => $subquery->func()->min($this->Products->aliasField('name')),
//                'Origins__name' => $subquery->func()->min($this->Origins->aliasField('name')),
//                'Locations__name' => $subquery->func()->min($this->Locations->aliasField('name')),
//                'Vendors__name' => $subquery->func()->min($this->Vendors->aliasField('name')),
//            ])
//            ->from([$this->alias() => $subquery->union($this->_getRealStockQuery($options))])
//            ->contain(['Products', 'Origins', 'Locations', 'Vendors', 'StockRows'])
//            ->group([
//                $this->aliasField('date'),
//                $this->aliasField('center_id'),
//                $this->aliasField('location_cd'),
//                $this->aliasField('nyuka_date'),
//                $this->aliasField('vendor_cd'),
//                $this->aliasField('product_cd'),
//                $this->aliasField('origin_id'),
//                $this->aliasField('irisuu'),
//            ])
//            ->order([
//                $this->aliasField('date'),
//                $this->aliasField('center_id'),
//                $this->aliasField('location_cd'),
//                $this->aliasField('product_cd'),
//                $this->aliasField('origin_id'),
//                $this->aliasField('irisuu'),
//                $this->aliasField('nyuka_date'),
//                $this->aliasField('vendor_cd')
//            ]);
//
//        return $query;
//    }
//
//    public function attachStockRowsAssoc()
//    {
//        $this->belongsTo('StockRows', [
//            'foreignKey' => [
//                'date',
//                'center_id',
//                'location_cd',
//                'nyuka_date',
//                'vendor_cd',
//                'product_cd',
//                'origin_id',
//                'irisuu',
//            ],
//            'bindingKey' => [
//                'date',
//                'center_id',
//                'location_cd',
//                'nyuka_date',
//                'vendor_cd',
//                'product_cd',
//                'origin_id',
//                'irisuu'
//            ],
//            'joinType' => 'LEFT'
//        ]);
//    }

//    /**
//     * 在庫調整用クエリ
//     * @param Query $query
//     * @param array $options
//     * @return Query
//     */
//    public function findStock(Query $query, $options = [])
//    {
//        $this->attachStockRowsAssoc();
//
//        $params = $options;
//        $params['date'] = $params['stock_date'];
//        unset($params['stock_date']);
//
//        // 指定条件の棚卸レコード取得クエリ
//        $subquery = $this->find('search', $this->filterParams($params))
//            ->select([
//                'date' => $this->aliasField('date'),
//                'center_id' => $this->aliasField('center_id'),
//                'location_cd' => $this->aliasField('location_cd'),
//                'nyuka_date' => $this->aliasField('nyuka_date'),
//                'vendor_cd' => $this->aliasField('vendor_cd'),
//                'product_cd' => $this->aliasField('product_cd'),
//                'origin_id' => $this->aliasField('origin_id'),
//                'irisuu' => $this->aliasField('irisuu'),
//                'theory_stock' => 0,                                    // 理論在庫数
//                'actualy_stock' => $this->aliasField('quantity')  // 棚卸在庫数
//            ]);
//
//        $query
//            ->select([
//                $this->aliasField('date'),
//                $this->aliasField('center_id'),
//                $this->aliasField('location_cd'),
//                $this->aliasField('nyuka_date'),
//                $this->aliasField('vendor_cd'),
//                $this->aliasField('product_cd'),
//                $this->aliasField('origin_id'),
//                $this->aliasField('irisuu'),
//                'theory_stock' => $subquery->func()->sum($this->aliasField('theory_stock')),
//                'actualy_stock' => $subquery->func()->sum($this->aliasField('actualy_stock')),
//                'created' => $subquery->newExpr()->add('NOW()'),
//                'modified' => $subquery->newExpr()->add('NOW()')
//            ])
//            ->from([$this->alias() => $subquery->union($this->_getRealStockQuery($options))])
//            ->contain(['Products', 'Origins', 'Locations', 'Vendors'])
//            ->group([
//                $this->aliasField('date'),
//                $this->aliasField('center_id'),
//                $this->aliasField('location_cd'),
//                $this->aliasField('nyuka_date'),
//                $this->aliasField('vendor_cd'),
//                $this->aliasField('product_cd'),
//                $this->aliasField('origin_id'),
//                $this->aliasField('irisuu'),
//            ])
//            ->order([
//                $this->aliasField('date'),
//                $this->aliasField('center_id'),
//                $this->aliasField('location_cd'),
//                $this->aliasField('product_cd'),
//                $this->aliasField('origin_id'),
//                $this->aliasField('irisuu'),
//                $this->aliasField('nyuka_date'),
//                $this->aliasField('vendor_cd')
//            ]);
//
//        return $query;
//    }

    public function findRemaining(Query $query, $options)
    {
        $query->select([
            'id' => $this->aliasField('id'),
            'center_id' => $this->aliasField('center_id'),
            'date' => $this->aliasField('date'),
            'location_cd' => $this->aliasField('location_cd'),
            'product_cd' => $this->aliasField('product_cd'),
            'irisuu' => $this->aliasField('irisuu'),
            'origin_id' => $this->aliasField('origin_id'),
            'nyuka_date' => $this->aliasField('nyuka_date'),
            'vendor_cd' => $this->aliasField('vendor_cd'),
            'stock' => $this->aliasField('stock'),
            'quantity' => $this->aliasField('quantity'),
        ]);

        return $this->find()
            ->select([
                'TanaRows.id',
                'TanaRows.center_id',
                'TanaRows.date',
                'TanaRows.location_cd',
                'TanaRows.product_cd',
                'TanaRows.irisuu',
                'TanaRows.origin_id',
                'TanaRows.nyuka_date',
                'TanaRows.vendor_cd',
                'TanaRows.stock',
                'TanaRows.quantity',
                'TanaRows__remaining' => $query->expr()->add('TanaRows.quantity-SUM(IFNULL(SyukkaShiziRows.total,0))'),
            ])
            ->from(['TanaRows' => $query])
            ->leftJoin(
                ['SyukkaShiziRows' => 't_syukka_shizi_rows'],
                [
                    'TanaRows.center_id=SyukkaShiziRows.center_id',
                    'TanaRows.location_cd=SyukkaShiziRows.from_location_cd',
                    'TanaRows.nyuka_date=SyukkaShiziRows.nyuka_date',
                    'TanaRows.product_cd=SyukkaShiziRows.product_cd',
                    'TanaRows.origin_id=SyukkaShiziRows.origin_id',
                    'TanaRows.irisuu=SyukkaShiziRows.irisuu',
                    'DATE_ADD(TanaRows.date, INTERVAL 1 DAY)=SyukkaShiziRows.syukka_date',
                    'SyukkaShiziRows.hacchu_no IS NULL',
//                    'SyukkaShiziRows.delivery_id <=' => $options['delivery_id'],
                ]
            )
            ->group([
                'TanaRows.id',
                'TanaRows.center_id',
                'TanaRows.date',
                'TanaRows.location_cd',
                'TanaRows.product_cd',
                'TanaRows.irisuu',
                'TanaRows.origin_id',
                'TanaRows.nyuka_date',
                'TanaRows.vendor_cd',
                'TanaRows.stock',
                'TanaRows.quantity',
            ])
            ->having([
                'TanaRows__remaining >' => 0
            ]);
    }

    public function generateTanaRows($locationCd, $stockDate)
    {
        $this->getConnection()->transactional(function () use ($locationCd, $stockDate) {

            $this->deleteAll([
                'location_cd' => $locationCd,
                'date' => $stockDate,
                'generated_flg' => true
            ]);

            $this->generateInventoryRecords($locationCd, $stockDate);
        });
    }

    /**
     * 市場、加工場用の棚卸レコード生成
     * @param string $locationCd
     * @param string $stockDate
     * @return true
     * @throws \App\Exception\AppSaveErrorException
     */
    public function generateInventoryRecords(string $locationCd, string $stockDate): true
    {
//        $nyukaYoteiRows = TableRegistry::get('NyukaYoteiRows');
//        $syukkaShiziRows = TableRegistry::get('SyukkaShiziRows');
//        $mochikaeriRows = TableRegistry::get('MochikaeriRows');
//
//        // 当日入荷予定
//        $nyukaYoteiSubQuery = $nyukaYoteiRows->find()
//            ->select([
//                'center_id' => $nyukaYoteiRows->aliasField('center_id'),
//                'location_cd' => $nyukaYoteiRows->aliasField('location_cd'),
//                'nyuka_date' => $nyukaYoteiRows->aliasField('nyuka_yotei_date'),
//                'vendor_cd' => $nyukaYoteiRows->aliasField('vendor_cd'),
//                'product_cd' => $nyukaYoteiRows->aliasField('product_cd'),
//                'origin_id' => $nyukaYoteiRows->aliasField('origin_id'),
//                'irisuu' => $nyukaYoteiRows->aliasField('irisuu'),
//                'stock' => $nyukaYoteiRows->aliasField('quantity'),
//            ])
//            ->where([
//                'location_cd' => $locationCd,
//                'nyuka_yotei_date' => $stockDate,
//            ]);
//        // 当日出荷指示で
//        $syukkaShiziSubQuery = $syukkaShiziRows->getTemporaryStockInSubQuery([
//                'location_cd' => $locationCd,
//                'stock_date' => $stockDate,
//            ])
//            ->select([
//                'center_id' => $syukkaShiziRows->aliasField('center_id'),
//                'location_cd' => $syukkaShiziRows->Allocations->aliasField('location_cd'),
//                'nyuka_date' => $syukkaShiziRows->aliasField('nyuka_date'),
//                'vendor_cd' => $syukkaShiziRows->aliasField('vendor_cd'),
//                'product_cd' => $syukkaShiziRows->aliasField('product_cd'),
//                'origin_id' => $syukkaShiziRows->aliasField('origin_id'),
//                'irisuu' => $syukkaShiziRows->aliasField('irisuu'),
//                'stock' => $syukkaShiziRows->Allocations->aliasField('quantity'),
//            ], true);
//        // 持帰検品
//        $mochikaeriSubQuery = $mochikaeriRows->find();
//        $mochikaeriSubQuery
//            ->select([
//                'center_id'   => $mochikaeriRows->aliasField('center_id'),
//                'location_cd' => $mochikaeriRows->aliasField('from_location_cd'),
//                'nyuka_date'  => $mochikaeriRows->aliasField('nyuka_date'),
//                'vendor_cd'   => $mochikaeriRows->aliasField('vendor_cd'),
//                'product_cd'  => $mochikaeriRows->aliasField('product_cd'),
//                'origin_id'   => $mochikaeriRows->aliasField('origin_id'),
//                'irisuu'      => $mochikaeriRows->aliasField('irisuu'),
//                'stock'       => $mochikaeriSubQuery->newExpr()->add(
//                    $mochikaeriRows->aliasField('quantity') . '* -1'),
//            ]);
//
//        // 前日棚卸在庫
//        $tanaSubQuery = $this->find()
//            ->select([
//                'center_id'   => $this->aliasField('center_id'),
//                'location_cd' => $this->aliasField('location_cd'),
//                'nyuka_date'  => $this->aliasField('nyuka_date'),
//                'vendor_cd'   => $this->aliasField('vendor_cd'),
//                'product_cd'  => $this->aliasField('product_cd'),
//                'origin_id'   => $this->aliasField('origin_id'),
//                'irisuu'      => $this->aliasField('irisuu'),
//                'stock'       => $this->aliasField('quantity'),
//            ])
//            ->where([
//                'location_cd' => $locationCd,
//                'date'        => Date::parse($stockDate)->addDay(-1)->format('Y-m-d')
//            ]);
//
//        $unionQuery = $tanaSubQuery
//            ->union($nyukaYoteiSubQuery)
//            ->union($syukkaShiziSubQuery)
//            ->union($mochikaeriSubQuery);
//
//
//        $selectQuery = $this->find();
//        $selectQuery
//            ->from(['Stocks' => $unionQuery])
//            ->select([
//                'center_id'   => 'Stocks.center_id',
//                'date'        => "'".Date::parse($stockDate)->format('Y-m-d')."'",
//                'location_cd' => 'Stocks.location_cd',
//                'nyuka_date'  => 'Stocks.nyuka_date',
//                'vendor_cd'   => 'Stocks.vendor_cd',
//                'product_cd'  => 'Stocks.product_cd',
//                'origin_id'   => 'Stocks.origin_id',
//                'irisuu'      => 'Stocks.irisuu',
//                'stock'       => $selectQuery->func()->sum('Stocks.stock'),
//                'quantity'    => $selectQuery->newExpr()->add('0'),
//                'generated_flg' => $selectQuery->newExpr()->add('1'),
//                'created'     => $selectQuery->newExpr()->add("NOW()"),
//                'modified'     => $selectQuery->newExpr()->add("NOW()"),
//            ])
//            ->group([
//                'center_id',
//                'location_cd',
//                'nyuka_date',
//                'vendor_cd',
//                'origin_id',
//                'irisuu'
//            ])
//            ->leftJoin(['TanaRows' => 't_tana_rows'], [
//                'Stocks.center_id = TanaRows.center_id',
//                'Stocks.location_cd = TanaRows.location_cd',
//                'Stocks.nyuka_date = TanaRows.nyuka_date',
//                'Stocks.vendor_cd = TanaRows.vendor_cd',
//                'Stocks.origin_id = TanaRows.origin_id',
//                'Stocks.irisuu = TanaRows.irisuu',
//                'TanaRows.date' => Date::parse($stockDate)->format('Y-m-d')
//            ])
//            ->where([
//                'TanaRows.id IS NULL'
//            ])
//            ->order(['Stocks.product_cd' => 'ASC'])
//            ->having(['stock >' => 0]);

        $selectQuery1 = $this->_stockSelectQuery($locationCd, $stockDate);

        $selectQuery1
            ->leftJoin(['TanaRows' => 't_tana_rows'], [
                'Stocks.center_id = TanaRows.center_id',
                'Stocks.location_cd = TanaRows.location_cd',
                'Stocks.nyuka_date = TanaRows.nyuka_date',
                'Stocks.vendor_cd = TanaRows.vendor_cd',
                'Stocks.origin_id = TanaRows.origin_id',
                'Stocks.irisuu = TanaRows.irisuu',
                'TanaRows.date' => FrozenDate::parse($stockDate)->format('Y-m-d')
            ])
            ->where([
                'TanaRows.id IS NULL'
            ]);

        $insertQuery = $this->query();

        $insertQuery->insert([
            'center_id',
            'date',
            'location_cd',
            'nyuka_date',
            'vendor_cd',
            'product_cd',
            'origin_id',
            'irisuu',
            'stock',
            'quantity',
            'generated_flg',
            'note',
            'created',
            'modified',
        ])
            ->values($selectQuery1)
            ->execute();

        $selectQuery2 = $this->_stockSelectQuery($locationCd, $stockDate);

        $alreadyTanaRows = $this->find()
            ->select([
                'TanaRows.id',
                'TanaRows.location_cd',
                'TanaRows.nyuka_date',
                'TanaRows.vendor_cd',
                'TanaRows.origin_id',
                'TanaRows.irisuu',
                'TanaRows.date',
                'TanaRows__stock' => 'Stocks.stock'
            ])
            ->innerJoin(['Stocks' => $selectQuery2], [
                'TanaRows.center_id = Stocks.center_id',
                'TanaRows.location_cd = Stocks.location_cd',
                'TanaRows.nyuka_date = Stocks.nyuka_date',
                'TanaRows.vendor_cd = Stocks.vendor_cd',
                'TanaRows.origin_id = Stocks.origin_id',
                'TanaRows.irisuu = Stocks.irisuu',
                'TanaRows.date = Stocks.date'
            ]);

//        Log::write('debug', $alreadyTanaRows);

        foreach ($alreadyTanaRows as $tanaRow) {
            $this->get($tanaRow->id, ['contain' => false]);
            $tanaRow = $this->patchEntity($tanaRow, ['stock' => $tanaRow->stock]);
            if ($this->save($tanaRow) === false) {
                throw new AppSaveErrorException('棚卸レコードの保存でエラーが発生しました', $tanaRow->getErrors(), 500);
            };
        }

        return true;
    }

    protected function _stockSelectQuery($locationCd, $stockDate)
    {
        $nyukaYoteiRows = TableRegistry::getTableLocator()->get('NyukaYoteiRows');
        $syukkaShiziRows = TableRegistry::getTableLocator()->get('SyukkaShiziRows');
        $mochikaeriRows = TableRegistry::getTableLocator()->get('MochikaeriRows');

        // 当日入荷予定
        $nyukaYoteiSubQuery = $nyukaYoteiRows->find()
            ->select([
                'center_id' => $nyukaYoteiRows->aliasField('center_id'),
                'location_cd' => $nyukaYoteiRows->aliasField('location_cd'),
                'nyuka_date' => $nyukaYoteiRows->aliasField('nyuka_yotei_date'),
                'vendor_cd' => $nyukaYoteiRows->aliasField('vendor_cd'),
                'product_cd' => $nyukaYoteiRows->aliasField('product_cd'),
                'origin_id' => $nyukaYoteiRows->aliasField('origin_id'),
                'irisuu' => $nyukaYoteiRows->aliasField('irisuu'),
                'stock' => $nyukaYoteiRows->aliasField('quantity'),
            ])
            ->where([
                'location_cd' => $locationCd,
                'nyuka_yotei_date' => $stockDate,
            ]);
        // 当日出荷指示で倉庫に移動ではいる分
        $syukkaShiziSubQuery = $syukkaShiziRows
            ->getTemporaryStockInSubQuery([
                'location_cd' => $locationCd,
                'stock_date' => $stockDate,
            ])
            ->select([
                'center_id' => $syukkaShiziRows->aliasField('center_id'),
                'location_cd' => $syukkaShiziRows->Allocations->aliasField('location_cd'),
                'nyuka_date' => $syukkaShiziRows->aliasField('nyuka_date'),
                'vendor_cd' => $syukkaShiziRows->aliasField('vendor_cd'),
                'product_cd' => $syukkaShiziRows->aliasField('product_cd'),
                'origin_id' => $syukkaShiziRows->aliasField('origin_id'),
                'irisuu' => $syukkaShiziRows->aliasField('irisuu'),
                'stock' => $syukkaShiziRows->Allocations->aliasField('quantity'),
            ], true);

        if ((int)substr($locationCd, -2) === LocationsTable::LOCATION_NO_ICHIBA) {
            // 持帰検品した数分をマイナス
            $mochikaeriSubQuery = $mochikaeriRows->find();
            $mochikaeriSubQuery
                ->select([
                    'center_id' => $mochikaeriRows->aliasField('center_id'),
                    'location_cd' => $mochikaeriRows->aliasField('from_location_cd'),
                    'nyuka_date' => $mochikaeriRows->aliasField('nyuka_date'),
                    'vendor_cd' => $mochikaeriRows->aliasField('vendor_cd'),
                    'product_cd' => $mochikaeriRows->aliasField('product_cd'),
                    'origin_id' => $mochikaeriRows->aliasField('origin_id'),
                    'irisuu' => $mochikaeriRows->aliasField('irisuu'),
                    'stock' => $mochikaeriSubQuery->expr()->add(
                        $mochikaeriRows->aliasField('quantity') . '* -1'),
                ]);
        } else {
            // 出荷指示の数量分をマイナス
        }

        // 前日棚卸在庫
        $tanaSubQuery = $this->find()
            ->select([
                'center_id' => $this->aliasField('center_id'),
                'location_cd' => $this->aliasField('location_cd'),
                'nyuka_date' => $this->aliasField('nyuka_date'),
                'vendor_cd' => $this->aliasField('vendor_cd'),
                'product_cd' => $this->aliasField('product_cd'),
                'origin_id' => $this->aliasField('origin_id'),
                'irisuu' => $this->aliasField('irisuu'),
                'stock' => $this->aliasField('quantity'),
            ])
            ->where([
                'location_cd' => $locationCd,
                'date' => Date::parse($stockDate)->addDay(-1)->format('Y-m-d')
            ]);

        $unionQuery = $tanaSubQuery
            ->union($nyukaYoteiSubQuery)
            ->union($syukkaShiziSubQuery)
            ->union($mochikaeriSubQuery);


        $selectQuery = $this->find();
        $selectQuery
            ->from(['Stocks' => $unionQuery])
            ->select([
                'center_id' => 'Stocks.center_id',
                'date' => "'" . FrozenDate::parse($stockDate)->format('Y-m-d') . "'",
                'location_cd' => 'Stocks.location_cd',
                'nyuka_date' => 'Stocks.nyuka_date',
                'vendor_cd' => 'Stocks.vendor_cd',
                'product_cd' => 'Stocks.product_cd',
                'origin_id' => 'Stocks.origin_id',
                'irisuu' => 'Stocks.irisuu',
                'stock' => $selectQuery->func()->sum('Stocks.stock'),
                'quantity' => $selectQuery->expr()->add('0'),
                'generated_flg' => $selectQuery->expr()->add('1'),
                'note' => $selectQuery->expr()->add("''"),
                'created' => $selectQuery->expr()->add("NOW()"),
                'modified' => $selectQuery->expr()->add("NOW()"),
            ])
            ->group([
                'center_id',
                'location_cd',
                'nyuka_date',
                'vendor_cd',
                'origin_id',
                'irisuu'
            ])
            ->order(['Stocks.product_cd' => 'ASC'])
            ->having(['stock >' => 0]);

        return $selectQuery;
    }

    public function findTemporaryStockQuery(Query $query, array $options = [])
    {
        $query
            ->select([
                'center_id' => $this->aliasField('center_id'),
                'location_cd' => $this->aliasField('location_cd'),
                'nyuka_date' => $this->aliasField('nyuka_date'),
                'vendor_cd' => $this->aliasField('vendor_cd'),
                'product_cd' => $this->aliasField('product_cd'),
                'origin_id' => $this->aliasField('origin_id'),
                'irisuu' => $this->aliasField('irisuu'),
                'hacchu_no' => $query->expr()->add('NULL'),
                'quantity' => $this->aliasField('quantity'),
                'tana_row_id' => $this->aliasField('id'),
                'nyuka_yotei_row_id' => $query->expr()->add('NULL'),
            ]);

        return $query;
    }
}
