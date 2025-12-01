<?php

namespace App\Model\Table;

use App\Model\Entity\Location;
use App\Model\Entity\SyukkaShiziRow;
use Cake\Datasource\EntityInterface;
use Cake\ORM\Association\BelongsTo;
use Cake\ORM\Association\HasMany;
use Cake\ORM\Association\HasOne;
use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;
use Cake\Validation\Validator;

/**
 * SyukkaShiziRows Model
 *
 * @property BelongsTo $Centers
 * @property BelongsTo $Deliveries
 * @property BelongsTo $FromLocations
 * @property BelongsTo $HacchuRows
 * @property BelongsTo $MochikaeriYoteiRows
 * @property BelongsTo $NyukaYoteiRows
 * @property BelongsTo $Origins
 * @property BelongsTo $Products
 * @property BelongsTo $Staffs
 * @property BelongsTo $TanaRows
 * @property BelongsTo $Vendors
 * @property HasOne $SyukkaRows
 * @property HasOne $MochikaeriRows
 * @property HasMany $Allocations
 *
 * @method SyukkaShiziRow get($primaryKey, $options = [])
 * @method SyukkaShiziRow newEntity($data = null, array $options = [])
 * @method SyukkaShiziRow[] newEntities(array $data, array $options = [])
 * @method SyukkaShiziRow|bool save(EntityInterface $entity, $options = [])
 * @method SyukkaShiziRow patchEntity(EntityInterface $entity, array $data, array $options = [])
 * @method SyukkaShiziRow[] patchEntities($entities, array $data, array $options = [])
 * @method SyukkaShiziRow findOrCreate($search, callable $callback = null, $options = [])
 * @method filterParams(array $array)
 * @method \Search\Manager searchManager()
 */
class SyukkaShiziRowsTable extends Table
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

        $this->setTable('t_syukka_shizi_rows');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        // Searchビヘイビアをセット
        $this->addBehavior('Search.Search');
        $this->setupSearchManager();

        $this->belongsTo('Centers', [
            'foreignKey' => 'center_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('Staffs', [
            'foreignKey' => 'staff_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('Origins', [
            'foreignKey' => 'origin_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('Vendors', [
            'foreignKey' => 'vendor_cd',
            'bindingKey' => 'cd',
            'joinType' => 'LEFT',
        ]);
        $this->hasMany('Allocations', [
            'className' => 'SyukkaShiziAllocations',
            'foreignKey' => 'syukka_shizi_row_id',
            'joinType' => 'INNER',
            'dependent' => true,
            //            'sort' => [
            //                'Locations.type' => 'desc',
            //                'Locations.center_id' => 'asc',
            //                'Locations.no' => 'asc'
            //            ]
        ]);
        $this->belongsTo('Deliveries', [
            'foreignKey' => 'delivery_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('FromLocations', [
            'className' => 'Locations',
            'foreignKey' => 'from_location_cd',
            'bindingKey' => 'cd',
        ]);
        $this->belongsTo('Products', [
            'foreignKey' => 'product_cd',
            'bindingKey' => 'cd',
            'joinType' => 'LEFT',
        ]);
        $this->hasOne('SyukkaRows', [
            'foreignKey' => 'syukka_shizi_row_id',
            'joinType' => 'LEFT'
        ]);
        $this->hasOne('MochikaeriRows', [
            'foreignKey' => 'syukka_shizi_row_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('HacchuRows', [
            'foreignKey' => 'hacchu_row_id',
        ]);
        $this->belongsTo('NyukaYoteiRows', [
            'foreignKey' => 'nyuka_yotei_row_id',
            'joinType' => 'LEFT',
        ]);
        $this->belongsTo('MochikaeriYoteiRows', [
            'className' => 'NyukaYoteiRows',
            'foreignKey' => 'mochikaeri_yotei_row_id',
            'joinType' => 'LEFT',
        ]);
        $this->belongsTo('TanaRows', [
            'className' => 'TanaRows',
            'foreignKey' => 'tana_row_id',
            'joinType' => 'LEFT'
        ]);

        $this->addBehavior('Timestamp');
    }

    /**
     * Default validation rules.
     *
     * @param Validator $validator Validator instance.
     * @return Validator
     */
    public function validationDefault(Validator $validator): \Cake\Validation\Validator
    {
        $validator
            ->date('syukka_date')
            ->requirePresence('syukka_date', 'create')
            ->notEmptyString('syukka_date');

        $validator
            ->requirePresence('product_cd', 'create')
            ->notEmptyString('product_cd');

        $validator
            ->integer('irisuu')
            ->requirePresence('irisuu', 'create')
            ->notEmptyString('irisuu');

        $validator
            ->date('nyuka_date')
            ->requirePresence('nyuka_date', 'create')
            ->notEmptyString('nyuka_date');

        //        $validator
        //            ->integer('bin_no')
        //            ->requirePresence('bin_no', 'create')
        //            ->notEmpty('bin_no');

        $validator
            ->requirePresence('vendor_cd', 'create')
            ->notEmptyString('vendor_cd');

        $validator
            ->integer('total')
            ->requirePresence('total', 'create')
            ->notEmptyString('total');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param RulesChecker $rules The rules object to be modified.
     * @return RulesChecker
     */
    public function buildRules(RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        //        $rules->add($rules->existsIn(['center_id'], 'Centers'));
        //        $rules->add($rules->existsIn(['staff_id'], 'Staffs'));
        //        $rules->add($rules->existsIn(['origin_id'], 'Origins'));

        return $rules;
    }

    /**
     * @return mixed
     */
    public function setupSearchManager(): void
    {
        $this->searchManager()
            ->value('center_id')
            ->value('syukka_date')
            ->compare('syukka_date_from', [
                'operator' => '>=',
                'fields' => 'syukka_date',
            ])
            ->compare('syukka_date_to', [
                'operator' => '<=',
                'fields' => 'syukka_date',
            ])
            ->value('nyuka_date')
            ->value('from_location_cd')
            ->add('location_cd', 'Search.Value', [
                'fields' => 'from_location_cd',
            ])
            ->add('location_no', 'Search.Callback', [
                'callback' => function ($query, $args, $filter) {
                    $query->matching('FromLocations', function ($q) use ($args) {
                        return $q->where([
                            'FromLocations.center_id' => $args['center_id'],
                            'FromLocations.no' => $args['location_no'],
                        ]);
                    });
                }
            ])
            ->value('vendor_cd')
            ->value('product_cd')
            ->value('origin_id')
            ->value('irisuu')
            ->value('staff_id')
            ->value('delivery_id')
            ->value('nyuka_yotei_row_id')
            ->value('checked_flg')
            ->add('stock_date', 'Search.Value', [
                'fields' => 'syukka_date'
            ])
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
            ->value('hacchu_no')
            ->add('mochikaeri_hacchu_no', 'Search.Callback', [
                'callback' => function ($query, $args, $filter) {
                    $query->matching('MochikaeriYoteiRows', function ($q) use ($args) {
                        return $q->where([
                            'MochikaeriYoteiRows.hacchu_no' => $args['mochikaeri_hacchu_no']
                        ]);
                    });
                }
            ])
            ->value('furiwake_row_id');
    }

    /**
     * @param $event
     * @param $entity
     * @param $options
     * @return void
     */
    public function afterDelete(\Cake\Event\EventInterface $event, $entity, $options): void
    {
        /** @var Location $fromLocation */
        if ($entity->from_location) {
            $fromLocation = $entity->from_location;
        } else {
            $fromLocation = $this->FromLocations
                ->find('byCd', ['cd' => $entity->from_location_cd])
                ->first();
        }

        // 市場持ち替えり指示で生成された入荷予定レコードを削除する
        $NyukaYoteiRowsTable = TableRegistry::getTableLocator()->get('NyukaYoteiRows');
        if ($fromLocation->isIchiba()) {
            $nyukaYoteiRow = $NyukaYoteiRowsTable->find()
                ->contain(false)
                ->where(['syukka_shizi_row_id' => $entity->id])
                ->first();

            if ($nyukaYoteiRow) {
                $NyukaYoteiRowsTable->delete($nyukaYoteiRow);
            }
        }

        // 横持ち入荷予定レコードを削除する
        $yokomochiNyukaYoteiRow = $NyukaYoteiRowsTable
            ->find()
            ->where(['yokomochi_syukka_shizi_row_id' => $entity->id])
            ->first();
        if ($yokomochiNyukaYoteiRow) {
            $NyukaYoteiRowsTable->delete($yokomochiNyukaYoteiRow);
        }
    }

    /**
     * 棚卸サブクエリ
     * @param array $conditions 条件
     * @return Query サブクエリ
     */
    public function getTemporaryStockOutSubQuery($params): Query
    {
        //        $subquery =  $this->find()->contain(false);
//        $subquery = $this->find('search', $this->filterParams($params));
        $subquery = $this->find('search', ['search' => $params]);

        $subquery
            ->contain(false)
            ->select([
                'center_id' => $this->aliasField('center_id'),
                'location_cd' => $this->aliasField('from_location_cd'),
                'nyuka_date' => $this->aliasField('nyuka_date'),
                'vendor_cd' => $this->aliasField('vendor_cd'),
                'product_cd' => $this->aliasField('product_cd'),
                'origin_id' => $this->aliasField('origin_id'),
                'irisuu' => $this->aliasField('irisuu'),
                'hacchu_no' => $this->aliasField('hacchu_no'),
                'quantity' => $subquery->expr()->add($this->aliasField('total') . ' * -1'),
                'tana_row_id' => $this->aliasField('tana_row_id'),
                'nyuka_yotei_row_id' => $this->aliasField('nyuka_yotei_row_id'),
            ]);

        // 出荷停止は除外
        $subquery->andWhere(['delivery_id <>' => 0]);

        return $subquery;
    }

    /**
     * 出荷指示をから、倉庫への入荷数を算出するサブクエリ
     * @param $params
     * @return Query
     */
    public function getTemporaryStockInSubQuery($params): Query
    {
        $this->hasOne('NyukaYoteiRows', [
            'foreignKey' => 'syukka_shizi_row_id'
        ]);

        // 本部割り当て分
        $_params = $params;
        if (!empty($_params['location_cd'])) {
            unset($_params['location_cd']);
        }

//        $subquery = $this->find('search', $this->filterParams($_params));
        $subquery = $this->find('search', ['search' => $_params]);

        // CASE WHENで発注NOの表示を場合分け
        // 持ち帰りの場合は、発注NOは持帰り入荷予定の発注NOを返す
        // それ以外は元（出荷指示側）の発注NO
        $mochikaeriCase = $subquery->expr()
            ->case()
            ->when($subquery->expr()->add(['`NyukaYoteiRows`.`hacchu_no` IS NOT' => null]))
            ->then($subquery->expr()->add('NyukaYoteiRows.hacchu_no'))
            ->else($subquery->expr()->add('SyukkaShiziRows.hacchu_no'));
//            ->addCase(
//                [$subquery->expr()->add(['`NyukaYoteiRows`.`hacchu_no` IS NOT' => null])],
//                [
//                    $subquery->expr()->add('NyukaYoteiRows.hacchu_no'),
//                    $subquery->expr()->add('SyukkaShiziRows.hacchu_no')
//                ]
//            );

        $subquery
            ->contain('NyukaYoteiRows')
            ->select([
                'center_id'         => $this->aliasField('center_id'),
                'location_cd'       => $this->Allocations->aliasField('location_cd'),
                'nyuka_date'        => $this->aliasField('nyuka_date'),
                'vendor_cd'         => $this->aliasField('vendor_cd'),
                'product_cd'        => $this->aliasField('product_cd'),
                'origin_id'         => $this->aliasField('origin_id'),
                'irisuu'            => $this->aliasField('irisuu'),
                'hacchu_no'         => $mochikaeriCase,
                'quantity'          => $this->Allocations->aliasField('quantity'),
                'tana_row_id'       => $this->aliasField('tana_row_id'),
                'nyuka_yotei_row_id' => $this->aliasField('nyuka_yotei_row_id')
            ])
            ->matching(
                'Allocations.Locations',
                function ($q) use ($params) {
                    $conditions = [
                        'Locations.type' => LocationsTable::LOCATION_TYPE_SOUKO,
                        //                        'Locations.no' => 1
                    ];

                    if (!empty($params['center_id'])) {
                        $conditions['Locations.center_id'] = $params['center_id'];
                    }

                    return $q->where($conditions);
                }
            )
            ->where(['delivery_id <>' => 0]);

        if (!empty($params['location_cd'])) {
            $subquery->andWhere([$this->Allocations->aliasField('location_cd') => $params['location_cd']]);
        }

        $subquery->andWhere([$this->Allocations->aliasField('quantity') . ' IS NOT' => null]);

        return $subquery;
    }

    /**
     * 棚卸サブクエリ
     * @param array $params 条件
     * @return Query サブクエリ
     */
    public function getTheoryStockOutSubQuery($params): Query
    {
        $subquery = $this->find('search', ['search' => $params]);

        $subquery
            ->contain(false)
            ->select([
                'date' => $this->aliasField('syukka_date'),
                'center_id' => $this->aliasField('center_id'),
                'location_cd' => $this->aliasField('from_location_cd'),
                'nyuka_date' => $this->aliasField('nyuka_date'),
                'vendor_cd' => $this->aliasField('vendor_cd'),
                'product_cd' => $this->aliasField('product_cd'),
                'origin_id' => $this->aliasField('origin_id'),
                'irisuu' => $this->aliasField('irisuu'),
                'quantity' => $subquery->expr()->add($this->Allocations->aliasField('quantity') . ' * -1')
            ])
//            ->matching( // 店舗に出荷する分
//                'Allocations.Locations',
//                function ($q) use ($params) {
//                    $conditions = [
//                        'Locations.type' => LocationsTable::LOCATION_TYPE_TENPO,
//                    ];
//
//                    return $q->where($conditions);
//                }
//            );
            ->matching('Allocations');

        // 出荷停止は除外
        $subquery->andWhere(['delivery_id <>' => 0]);

        return $subquery;
    }
    /*
        public function getIchibaMochikaeriTotals($centerId, $date)
        {
            $ichiba = $this->FromLocations->find()
                ->where([
                    'center_id' => $centerId,
                    'no' => LocationsTable::LOCATION_NO_ICHIBA
                ])
                ->first();

            $params = [
                'center_id' => $centerId,
                'syukka_date' => $date,
                'from_location_cd' => $ichiba->cd
            ];

    //        $subquery = $this->find('search', $this->filterParams($params));
            $subquery = $this->find('search', ['search' => $params]);

            $subquery
                ->select([
                    'center_id' => $this->aliasField('center_id'),
                    'syukka_date' => $this->aliasField('syukka_date'),
                    'type_id' => $this->Products->aliasField('type_id'),
                    'count' => $subquery->func()->count('*'),
                    'total' => $subquery->func()->sum($this->aliasField('total'))
                ])
                ->contain(['Products'])
                ->group([
                    $this->aliasField('center_id'),
                    $this->aliasField('syukka_date'),
                    $this->Products->aliasField('type_id'),
                ]);

            return $this->Products->ProductTypes->find()
                ->select([
                    'type'  => 'ProductTypes.name',
                    'count' => 'T.count',
                    'total' => 'T.total'
                ])
                ->leftJoin(
                    ['T' => $subquery],
                    ['ProductTypes.id = T.type_id']
                )
                ->order(['ProductTypes.id' => 'asc'])
                ->all();
        }
    */

    /*
        public function getTotals($centerId, $date)
        {
            $ichiba = $this->FromLocations->find()
                ->where([
                    'center_id' => $centerId,
                    'no' => LocationsTable::LOCATION_NO_ICHIBA
                ])
                ->first();

            $params = [
                'center_id' => $centerId,
                'syukka_date' => $date,
            ];

    //        $query = $this->find('search', $this->filterParams($params));
            $query = $this->find('search', ['search' => $params]);

            return $query
                ->select([
                    'center_id' => $this->aliasField('center_id'),
                    'syukka_date' => $this->aliasField('syukka_date'),
                    'from_location_cd' => $this->aliasField('from_location_cd'),
                    'delivery_id' => $this->aliasField('delivery_id'),
                    'type_id' => $this->Products->aliasField('type_id'),
                    'count' => $query->func()->count('*'),
                    'total' => $query->func()->sum($this->aliasField('total'))
                ])
                ->contain(['Products'])
                ->group([
                    $this->aliasField('center_id'),
                    $this->aliasField('syukka_date'),
                    $this->aliasField('from_location_cd'),
                    $this->aliasField('delivery_id'),
                    $this->Products->aliasField('type_id'),
                ])
                ->all()
                ->toArray();
        }
    */

    /**
     * 検品フィルター
     * @param Query $query
     * @param $options
     * @return Query
     */
    public function findKenpin(Query $query, $options): Query
    {
        $query
            ->where([
                'SyukkaShiziRows.delivery_id <>' => 0
            ])
            ->contain([
                'SyukkaRows',
                'Products' => ['fields' => ['cd', 'name']],
                'Origins' => ['fields' => ['id', 'name']],
                'Vendors' => ['fields' => ['cd', 'name']],
                'Allocations' => function ($q) {
                    $q->select([
                        'Allocations.syukka_shizi_row_id',
                        'Allocations__kenpin_total' => $q->func()->sum('Allocations.quantity')
                    ])
                        ->matching('Locations', function ($q) {
                            return $q->where(['Locations.type' => LocationsTable::LOCATION_TYPE_TENPO]);
                        })
                        ->group('Allocations.syukka_shizi_row_id');
                    return $q;
                },
                'FromLocations',
                'NyukaYoteiRows.NyukaRows',
                'MochikaeriYoteiRows.NyukaRows',
                'Deliveries'
            ])
            // ->order([
            //     $this->aliasField('from_location_cd') => 'ASC',
            //     $this->aliasField('delivery_id') => 'ASC',
            //     $this->aliasField('id') => 'ASC'
            // ]);
        ;

        if ($options['center_id'] === '401') {
            // 福岡の場合、並び順変更
            $query->order([
                $this->aliasField('from_location_cd') => 'ASC',
                $this->aliasField('delivery_id') => 'ASC',
                $this->aliasField('id') => 'ASC'
            ]);
        }

        return $query;
    }

    /**
     * 入荷予定からの出荷指示であるか？
     * @return bool
     */
    public function isNyukaYotei(): bool
    {
        // ベンダー、発注日、採番があれば入荷予定の出荷指示
        return $this->hacchu_date && $this->hacchu_seq_no && $this->vendor_cd;
    }
    /*
        public function mySave(EntityInterface $entity)
        {
            if ($this->save($entity)) {
                $event = new Event('Model.SyukkaShiziRow.afterMySave', $this, [
                    'entity' => $entity
                ]);
                $this->getEventManager()->dispatch($event);
            } else {
                throw new AppSaveErrorException('SyukkaShiziRows::mySaveで保存失敗しました。', $entity->errors());
            }

            return true;
        }
    */
    /**
     * 市場持ち帰り検品
     * @param Query $query
     * @param $options
     * @return Query
     */
    public function findMochikaeriKenpin(Query $query, $options): Query
    {
        $query
            ->contain([
                'MochikaeriRows',
                'Products',
                'Origins',
                'Vendors',
                //				'Allocations' => function($q) {
                //					return $q
                //						->select([
                //							'Allocations.syukka_shizi_row_id',
                //							'Allocations__kenpin_total' => $q->func()->sum('Allocations.quantity')
                //						])
                //						->matching('Locations', function($q) {
                //							return $q->where(['Locations.type' => LocationsTable::LOCATION_TYPE_TENPO]);
                //						})
                //						->group('Allocations.syukka_shizi_row_id');
                //				},
                'FromLocations',
                'MochikaeriYoteiRows',
                'NyukaYoteiRows',
            ])
            ->order([
                //				$this->aliasField('center_id'),
                //				$this->aliasField('syukka_date'),
                //				$this->aliasField('vendor_cd'),
                //				$this->aliasField('product_cd'),
                //				$this->aliasField('origin_id'),
                //				$this->aliasField('irisuu'),
                //				$this->aliasField('delivery_id'),
                $this->aliasField('id')
            ]);

        return $query;
    }

    public function findTotals(Query $query, $options): Query
    {
//        $query = $this->find('search', $this->filterParams($options));
        $query = $this->find('search', ['search' => $options]);
        $query
            ->select([
                'center_id' => $this->aliasField('center_id'),
                'syukka_date' => $this->aliasField('syukka_date'),
                'product_type_id' => $this->Products->aliasField('type_id'),
                'count' => $query->func()->count('DISTINCT ' . $this->Products->aliasField('cd')),
                'total'   => $query->func()->sum($this->Allocations->aliasField('quantity')),
            ])
            ->contain(['Products' => ['ProductTypes']])
            ->matching('Allocations.Locations', function ($q) {
                return $q->where(['Locations.type' => LocationsTable::LOCATION_TYPE_TENPO]);
            })
            ->group([
                $this->aliasField('center_id'),
                $this->aliasField('syukka_date'),
                $this->Products->aliasField('type_id'),
            ]);

        return $query;
    }

    public function afterSave(\Cake\Event\EventInterface $event, $entity, $options)
    {
        $this->Allocations
            ->deleteAll([
                'syukka_shizi_row_id' => $entity->id,
                '(quantity IS NULL OR quantity=0)'
            ]);
    }

    /**
     * 便別の出荷指示件数を取得
     * @param $params
     */
    public function getCountTotals($params): \Cake\Datasource\ResultSetInterface
    {
        $subquery = $this->find();

        $subquery
            ->find('search', ['search' => $params])
            ->select([
                'center_id' => $this->aliasField('center_id'),
                'delivery_id' => $this->aliasField('delivery_id'),
                'count' => $subquery->func()->count('*')
            ])
            ->where([
                //                $this->aliasField('delivery_id IN') => [1, 2, 3, 4]
                $this->aliasField('delivery_id') . ' IN' => [1, 2, 3, 4, 5, 6]
            ])
            ->group([
                $this->aliasField('center_id'),
                $this->aliasField('delivery_id')
            ]);

        return $subquery->all();
        /*
                $query = $this->Deliveries->find();

                return $query
                    ->select([
                        'center_id' => 'SyukkaShiziRows.center_id',
                        'delivery_id' => 'Deliveries.id',
                        'Deliveries.name',
                        'count' => 'SyukkaShiziRows.count'
                    ])
                    ->leftJoin(
                        ['SyukkaShiziRows' => $subquery],
                        [
                            'SyukkaShiziRows.delivery_id = Deliveries.id'
                        ]
                    )
                    ->order([
                        'SyukkaShiziRows.center_id' => 'asc',
                        'Deliveries.id' => 'asc'
                    ])
                    ->all();
        */
    }

    /**
     * 便別の出荷指示数量の合計を取得
     * @param $params
     */
    public function getQuantityTotals($params): \Cake\Datasource\ResultSetInterface
    {
        $subquery = $this->find();

        $subquery
//            ->find('search', $this->filterParams($params))
            ->find('search', ['search' => $params])
            ->select([
                'center_id' => $this->aliasField('center_id'),
                'delivery_id' => $this->aliasField('delivery_id'),
                'total' => $subquery->func()->sum($this->aliasField('total'))
            ])
            ->where([
                //                $this->aliasField('delivery_id IN') => [1, 2, 3, 4]
                $this->aliasField('delivery_id') . ' IN' => [1, 2, 3, 4, 5, 6]
            ])
            ->group([
                $this->aliasField('center_id'),
                $this->aliasField('delivery_id')
            ]);
        return $subquery->all();

        /*
                $query = $this->Deliveries->find();

                return $query
                    ->select([
                        'center_id' => 'SyukkaShiziRows.center_id',
                        'Deliveries.id',
                        'Deliveries.name',
                        'total' => 'SyukkaShiziRows.total'
                    ])
                    ->leftJoin(
                        ['SyukkaShiziRows' => $subquery],
                        [
                            'SyukkaShiziRows.delivery_id = Deliveries.id'
                        ]
                    )
                    ->order([
                        'SyukkaShiziRows.center_id' => 'asc',
                        'Deliveries.id' => 'asc',
                    ])
                    ->all();
        */
    }

    /**
     * 印刷済みフラグを立てる
     * @param $idArray
     */
    function printedAll($idArray): void
    {
        $this->updateAll(
            [
                'print_flg' => true
            ],
            [
                'id IN' => $idArray
            ]
        );
    }
}
