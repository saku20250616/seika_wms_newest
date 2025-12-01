<?php

namespace App\Model\Table;

use App\Exception\AppSaveErrorException;
use App\Model\Entity\NyukaYoteiRow;
use App\Model\Entity\SyukkaShiziRow;
use Cake\Datasource\EntityInterface;
use Cake\Event\Event;
use Cake\Log\Log;
use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;
use Cake\Validation\Validator;

/**
 * NyukaYoteiRows Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Centers
 * @property \Cake\ORM\Association\BelongsTo $Origins
 * @property \Cake\ORM\Association\BelongsTo $Vendors
 * @property \Cake\ORM\Association\BelongsTo $Products
 * @property \Cake\ORM\Association\BelongsTo $Locations
 * @property \Cake\ORM\Association\BelongsTo $Staffs
 * @property \Cake\ORM\Association\BelongsTo $SyukkaShiziRows
 * @property \Cake\ORM\Association\HasMany $NyukaRows
 * @property \Cake\ORM\Association\HasMany $NyukaYoteiUchiwakeRows
 *
 * @method NyukaYoteiRow get($primaryKey, $options = [])
 * @method NyukaYoteiRow newEntity($data = null, array $options = [])
 * @method NyukaYoteiRow[] newEntities(array $data, array $options = [])
 * @method NyukaYoteiRow|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method NyukaYoteiRow patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method NyukaYoteiRow[] patchEntities($entities, array $data, array $options = [])
 * @method NyukaYoteiRow findOrCreate($search, callable $callback = null)
 * @method filterParams(array $array)
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class NyukaYoteiRowsTable extends Table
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

        $this->setTable('t_nyuka_yotei_rows');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        // Searchビヘイビアをセット
        $this->addBehavior('Search.Search');
        $this->setupSearchManager();

        $this->belongsTo('Centers', [
            'foreignKey' => 'center_id',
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
        $this->belongsTo('Origins', [
            'foreignKey' => 'origin_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('Staffs', [
            'foreignKey' => 'staff_id',
            'joinType' => 'LEFT',
        ]);
        $this->belongsTo('Locations', [
            'foreignKey' => 'location_cd',
            'bindingKey' => 'cd',
            'joinType' => 'LEFT',
        ]);
        $this->hasMany('NyukaRows', [
            'foreignKey' => 'nyuka_yotei_row_id',
            'orderBy' => 'NyukaRows.id',
            'joinType' => 'LEFT',
            'dependent' => true
        ]);
        $this->belongsTo('SyukkaShiziRows', [
            'foreignKey' => 'syukka_shizi_row_id',
            'joinType' => 'LEFT',
        ]);
        $this->hasMany('NyukaYoteiUchiwakeRows', [
            'foreignKey' => 'nyuka_yotei_row_id',
            'orderBy' => 'NyukaYoteiUchiwakeRows.id',
            'joinType' => 'LEFT',
            'dependent' => true
        ]);
        // 横持入荷予定など、ベンダーCDが変更される前の時点のベンダーCD
        $this->belongsTo('OriginVendors', [
            'className' => 'Vendors',
            'foreignKey' => 'origin_vendor_cd'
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
            ->date('nyuka_yotei_date')
            ->requirePresence('nyuka_yotei_date', 'create')
            ->notEmptyDate('nyuka_yotei_date');
        $validator
            ->integer('row_no')
            ->requirePresence('row_no', 'create')
            ->notEmptyString('row_no');
        $validator
            //->integer('product_cd')
            ->requirePresence('product_cd', 'create')
            ->notEmptyString('product_cd');
        $validator
            ->integer('irisuu')
            ->allowEmptyString('irisuu');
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
        $rules->add($rules->existsIn(['vendor_cd'], 'Vendors'));
//        $rules->add($rules->existsIn(['product_cd'], 'Products'));

        return $rules;
    }

    /**
     * beforeSave
     * @param $event
     * @param $entity
     * @param $options
     */
    public function beforeSave(\Cake\Event\EventInterface $event, $entity, $options)
    {
        if ($entity->genryo_flg && $entity->note === '') {
            $entity->note = "原料";
        } elseif (!$entity->genryo_flg && $entity->note === '原料') {
            $entity->note = "";
        }

        if ($entity->origin_id === null) {
            $entity->origin_id = 0;
        }
    }

    /**
     * @param $centerId
     * @param $vendorCd
     * @param $hacchuDate
     * @return string
     */
    public function getNewHacchuNo($centerId, $vendorCd, $hacchuDate)
    {
        $query = $this->find();

        $entity = $query
            ->contain(false)
            ->select(['max_no' => $query->func()->max('hacchu_no')])
            ->where([
                'center_id' => $centerId,
                'vendor_cd' => $vendorCd,
                'hacchu_date' => $hacchuDate,
            ])
            ->group([
                'center_id',
                'vendor_cd',
                'hacchu_date',
            ])
            ->first();

        if (!$entity) {
            $seqNo = 0;
        } else {
            $seqNo = (int)substr($entity->max_no, -2);
        }

        return sprintf("%04d%08d%02d", $vendorCd, date('Ymd', strtotime($hacchuDate)), $seqNo + 1);
    }

    /**
     * @param $centerId
     * @param $hacchuNo
     * @return int|mixed
     */
    public function getNewRowNo($centerId, $hacchuNo)
    {
        $query = $this->find();
        $entity = $query->select([
            'max_row_no' => $query->func()->max('row_no'),
        ])
            ->contain(false)
            ->where([
                'center_id' => $centerId,
                'hacchu_no' => $hacchuNo,
            ])
            ->group([
                'center_id',
                'hacchu_no',
            ])
            ->first();

        if (!$entity) {
            $newRowNo = 1;
        } else {
            $newRowNo = (int)$entity->get('max_row_no') + 1;
        }

        return $newRowNo;
    }

    public function setupSearchManager(): void
    {
//        $searchManager = $this->behaviors()->Search->searchManager();
//        $searchManager = $this->searchManager();

        $this->searchManager()
            ->value('hacchu_date')
            ->value('seq_no')
            ->value('center_id')
            ->value('location_cd')
//            ->value('vendor_cd')
            ->add('vendor_cd', 'Search.Callback', [
                'callback' => function ($query, $args, $filter) {
                    $query->where([
                        'OR' => [
                            'NyukaYoteiRows.vendor_cd' => $args['vendor_cd'],
                            'NyukaYoteiRows.origin_vendor_cd' => $args['vendor_cd']
                        ]
                    ]);
                }
            ])
            ->value('product_cd')
            ->value('origin_id')
            ->value('irisuu')
            ->add('group_cd', 'Search.Callback', [
                'callback' => function ($query, $args, $filter) {
                    $query
                        ->contain(['Products'])
                        ->where(['Products.group_cd' => $args['group_cd']]);
                }
            ])
            ->value('nyuka_yotei_date')
            ->compare('hacchu_date_from', [
                'operator' => '>=',
                'fields' => 'hacchu_date',
            ])
            ->compare('hacchu_date_to', [
                'operator' => '<=',
                'fields' => 'hacchu_date',
            ])
            ->compare('nyuka_yotei_date_from', [
                'operator' => '>=',
                'fields' => 'nyuka_yotei_date',
            ])
            ->compare('nyuka_yotei_date_to', [
                'operator' => '<=',
                'fields' => 'nyuka_yotei_date',
            ])
            ->add('stock_date', 'Search.Value', [
                'fields' => 'nyuka_yotei_date'
            ])
            ->add('hacchu_no', 'Search.Callback', [
                'callback' => function ($query, $args, $filter) {
                    $hacchuNo = substr($args['hacchu_no'], 0, 14);
                    if ($hacchuNo) {
                        $query->where([$this->aliasField('hacchu_no') => $hacchuNo]);
                    }
                }
            ])
            ->add('q', 'Search.Callback', [
                'callback' => function ($query, $args, $filter) {
                    $query->contain(['Products'])
                        ->where([
                            'OR' => [
                                'Products.cd LIKE' => '%' . $args['q'] . '%',
                                '`Products`.`name` collate utf8_unicode_ci LIKE' => '%' . $args['q'] . '%',
                            ]]);
                }
            ])
            ->add('q', 'Search.Callback', [
                'callback' => function ($query, $args, $filter) {
                    $value = '%' . $args['q'] . '%';
                    $query
                        ->contain(['Products'])
                        ->where(['Products.name LIKE' => $value]);
                }
            ])
            ->value('staff_id');

//        return $searchManager;
    }

    /**
     * 未入荷ファインダー
     * @param Query $query
     * @param $options
     * @return Query
     */
    public function findNotInStock(Query $query, $options)
    {
        return $query;
    }

    /**
     * @param $params
     * @return \Cake\Datasource\ResultSetInterface
     */
    public function getNotInspected($params)
    {
        return $this
            ->find('search', ['search' => $params])
            ->contain(['Products', 'Vendors', 'Staffs'])
//            ->where(['commit_flg' => 0])
            ->order([
                'NyukaYoteiRows.vendor_cd' => 'ASC',
                'NyukaYoteiRows.hacchu_date' => 'ASC',
                'NyukaYoteiRows.seq_no' => 'ASC',
                'NyukaYoteiRows.row_no' => 'ASC',
//                'NyukaYoteiRows.product_cd' => 'ASC',
//                'NyukaYoteiRows.id' => 'ASC'
            ])
            ->all();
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
            'center_id' => $this->aliasField('center_id'),
            'location_cd' => $this->aliasField('location_cd'),
            'nyuka_date' => $this->aliasField('nyuka_yotei_date'),
            'vendor_cd' => $this->aliasField('vendor_cd'),
            'product_cd' => $this->aliasField('product_cd'),
            'origin_id' => $this->aliasField('origin_id'),
            'irisuu' => $this->aliasField('irisuu'),
            'quantity' => $this->aliasField('quantity')
        ]);

        return $subquery;
    }

    /**
     * 在庫抽出のためのサブクエリ生成
     * @param $conditions
     * @return \Cake\ORM\Query
     */
    public function getTemporaryStockSubQuery($params)
    {
//        $query = $this->find('search', $this->filterParams($params));
        $query = $this->find('search', ['search' => $params]);

        $query
            ->select([
                'center_id' => $this->aliasField('center_id'),
                'location_cd' => $this->aliasField('location_cd'),
                'nyuka_date' => $this->aliasField('nyuka_yotei_date'),
                'vendor_cd' => $this->aliasField('vendor_cd'),
                'product_cd' => $this->aliasField('product_cd'),
                'origin_id' => $this->aliasField('origin_id'),
                'irisuu' => $this->aliasField('irisuu'),
//                'hacchu_date' => $this->aliasField('hacchu_date'),
//                'hacchu_seq_no' => $this->aliasField('seq_no'),
                'hacchu_no' => $this->aliasField('hacchu_no'),
                'quantity' => $this->aliasField('quantity'),
                'tana_row_id' => $query->expr()->add('NULL'),
                'nyuka_yotei_row_id' => $this->aliasField('id'),
            ])
            // 持ち帰り分の入荷予定は、出荷指示のほうから数えるので含めない
            ->where([
                $this->aliasField('syukka_shizi_row_id') . ' IS' => null
            ]);

        return $query;
    }

    /**
     * 未入荷フィンダー
     * @param Query $query
     * @param $options
     * @return Query
     */
    public function findNotInspection(Query $query, $options)
    {
        $query
            ->where([
                $this->aliasField('nyuka_yotei_date') . ' IS NOT' => null,
                $this->aliasField('irisuu') . ' IS NOT' => null,
            ])
            ->notMatching('NyukaRows', function ($q) {
                return $q->where(['NyukaRows.checked_flg' => true]);
            });

        return $query;
    }

    /**
     * 出荷指示行レコード単位で
     * @param SyukkaShiziRow $syukkaShiziRow 出荷指示行テーブル
     * @return NyukaYoteiRow | false
     */
    public function getEntityFromSyukkaShiziRow($syukkaShiziRow)
    {
        // 既存の持帰入荷予定レコードがあれば取得
        $entity = $this->find()
            ->contain(false)
            ->where(['syukka_shizi_row_id' => $syukkaShiziRow->id])
            ->first();

        // 出荷指示の振分(Allocations)をLocations付きで取得
        $allocationsTable = TableRegistry::getTableLocator()->get('SyukkaShiziAllocations');
        $allocations = $allocationsTable->find()
            ->contain(['Locations'])
            ->where(['syukka_shizi_row_id' => $syukkaShiziRow->id])
            ->all()
            ->toArray();
        // 倉庫移動(横持)分を除いた出荷数合計
        $total = array_reduce($allocations, function ($carry, $alloc) {
            if (!$alloc->location->yokomochi_location_cd) {
                return $carry + $alloc->quantity;
            }
            return 0;
        }, 0);

        // 店舗出荷数合計が0の場合は、持帰入荷予定は立てない
        if ($total === 0) {
            return false;
        }

        if ($entity) {
            return $this->patchEntity($entity, [
//                'quantity' => $syukkaShiziRow->total,
                'quantity' => $total
            ]);
        } else {
            if ($syukkaShiziRow->nyuka_yotei_row_id) {
                $nyukaYoteiRow = $this->get($syukkaShiziRow->nyuka_yotei_row_id, ['contain' => false]);
            }

            // 発注書NO
            $hacchuNo = sprintf(
                "%04d%08d%02d",
                9999,
                date('Ymd', strtotime($syukkaShiziRow->syukka_date)),
                1
            );

            return $this->newEntity([
                'hacchu_no' => $hacchuNo,
                'center_id' => $syukkaShiziRow->center_id,
                'vendor_cd' => $syukkaShiziRow->vendor_cd,
                'hacchu_date' => $syukkaShiziRow->syukka_date,
                'seq_no' => 1,
                'nyuka_yotei_date' => $syukkaShiziRow->syukka_date,
//                'center_id' => $syukkaShiziRow->center_id,
                'location_cd' => sprintf("%d%03d%03d", 1, $syukkaShiziRow->center_id, 1),
                'product_cd' => $syukkaShiziRow->product_cd,
                'origin_id' => $syukkaShiziRow->origin_id,
                'irisuu' => $syukkaShiziRow->irisuu,
                'genryo_flg' => !empty($nyukaYoteiRow) ? $nyukaYoteiRow->genryo_flg : 0,
                'binshitei_flg' => !empty($nyukaYoteiRow) ? $nyukaYoteiRow->binshitei_flg : 0,
                'quantity' => $syukkaShiziRow->total,
                'syukka_shizi_row_id' => $syukkaShiziRow->id,
                'note' => !empty($nyukaYoteiRow) ? $nyukaYoteiRow->note : '',
            ]);
        }
    }

    /**
     * 出荷指示から本部への入荷予定(持ち帰り検品用)レコードを生成
     * @param $event
     * @param $syukkaShiziRow
     * @return NyukaYoteiRow|null
     */
    public function saveMochikaeriYoteiRow($syukkaShiziRow)
    {
        $fromLocation = $this->SyukkaShiziRows->FromLocations
            ->find('byCd', ['cd' => $syukkaShiziRow->from_location_cd])
            ->contain(false)
            ->first();

        if ($fromLocation->isIchiba()) {
            if (!$syukkaShiziRow->mochikaeri_yotei_row_id) {
                $nyukaYoteiRow = $this->getEntityFromSyukkaShiziRow($syukkaShiziRow);
                // 持帰入荷予定を立てない場合は何もしない
                if ($nyukaYoteiRow === false) {
                    return null;
                }
                $nyukaYoteiRow->row_no = $this->getNewRowNo($nyukaYoteiRow->center_id, $nyukaYoteiRow->hacchu_no);

                if (!$this->save($nyukaYoteiRow)) {
                    throw new AppSaveErrorException('持帰り入荷予定レコードの生成エラー', $nyukaYoteiRow->getErrors());
                }

                // 出荷指示行レコードのmochikaeri_yotei_row_idに生成した入荷予定のIDを入れる
                $this->SyukkaShiziRows->updateAll(
                    ['mochikaeri_yotei_row_id' => $nyukaYoteiRow->id],
                    ['id' => $syukkaShiziRow->id]
                );
            } else {
                $nyukaYoteiRow = $this->get($syukkaShiziRow->mochikaeri_yotei_row_id, ['contain' => false]);
                $nyukaYoteiRow = $this->patchEntity($nyukaYoteiRow, [
                    'origin_id' => $syukkaShiziRow->origin_id,
                    'irisuu' => $syukkaShiziRow->irisuu,
                    'quantity' => $syukkaShiziRow->total
                ]);
                if (!$this->save($nyukaYoteiRow)) {
                    throw new AppSaveErrorException('持ち帰り入荷予定レコードの更新エラー', $nyukaYoteiRow->errors());
                }
            }
            return $nyukaYoteiRow;
        } else {
            if ($syukkaShiziRow->mochikaeri_yotei_row_id) {
                $nyukaYoteiRow = $this->get($syukkaShiziRow->mochikaeri_yotei_row_id, ['contain' => false]);
                $this->delete($nyukaYoteiRow);
            }
            return null;
        }
    }

    /**
     * 持帰入荷予定レコード生成コールバック
     * 出荷指示保存時にModel.afterSaveイベントにて呼び出される
     * @param $event
     * @param SyukkaShiziRow $entity 出荷指示エンティティ
     */
    public function callbackSaveMochikaeriYoteiRow($event, $entity)
    {
        if (!$entity->from_location_cd) {
            return;
        }
        $this->saveMochikaeriYoteiRow($entity);
    }

    /**
     * @param Query $query
     * @param $options
     * @return Query
     */
    public function findRemaining(Query $query, $options)
    {
        $query->select([
            'id' => $this->aliasField('id'),
            'center_id' => $this->aliasField('center_id'),
            'hacchu_no' => $this->aliasField('hacchu_no'),
            'hacchu_date' => $this->aliasField('hacchu_date'),
            'seq_no' => $this->aliasField('seq_no'),
            'nyuka_yotei_date' => $this->aliasField('nyuka_yotei_date'),
            'location_cd' => $this->aliasField('location_cd'),
            'product_cd' => $this->aliasField('product_cd'),
            'irisuu' => $this->aliasField('irisuu'),
            'origin_id' => $this->aliasField('origin_id'),
            'vendor_cd' => $this->aliasField('vendor_cd'),
            'quantity' => $this->aliasField('quantity'),
        ]);

        return $this->find()
            ->select([
                'NyukaYoteiRows.id',
                'NyukaYoteiRows.center_id',
                'NyukaYoteiRows.hacchu_no',
                'NyukaYoteiRows.hacchu_date',
                'NyukaYoteiRows.seq_no',
                'NyukaYoteiRows.nyuka_yotei_date',
                'NyukaYoteiRows.location_cd',
                'NyukaYoteiRows.product_cd',
                'NyukaYoteiRows.irisuu',
                'NyukaYoteiRows.origin_id',
                'NyukaYoteiRows.vendor_cd',
                'NyukaYoteiRows.quantity',
                'NyukaYoteiRows__remaining' => $query->expr()->add('NyukaYoteiRows.quantity-SUM(IFNULL(SyukkaShiziRows.total,0))'),
            ])
            ->from(['NyukaYoteiRows' => $query])
            ->leftJoin(
                ['SyukkaShiziRows' => 't_syukka_shizi_rows'],
                [
                    'NyukaYoteiRows.center_id=SyukkaShiziRows.center_id',
                    'NyukaYoteiRows.location_cd=SyukkaShiziRows.from_location_cd',
                    'NyukaYoteiRows.nyuka_yotei_date=SyukkaShiziRows.syukka_date',
                    'NyukaYoteiRows.product_cd=SyukkaShiziRows.product_cd',
                    'NyukaYoteiRows.origin_id=SyukkaShiziRows.origin_id',
                    'NyukaYoteiRows.irisuu=NyukaYoteiRows.irisuu',
                    'NyukaYoteiRows.hacchu_no=SyukkaShiziRows.hacchu_no',
                ]
            )
            ->group([
                'NyukaYoteiRows.id',
                'NyukaYoteiRows.center_id',
                'NyukaYoteiRows.hacchu_no',
                'NyukaYoteiRows.hacchu_date',
                'NyukaYoteiRows.seq_no',
                'NyukaYoteiRows.nyuka_yotei_date',
                'NyukaYoteiRows.location_cd',
                'NyukaYoteiRows.product_cd',
                'NyukaYoteiRows.irisuu',
                'NyukaYoteiRows.origin_id',
                'NyukaYoteiRows.vendor_cd',
                'NyukaYoteiRows.quantity',
            ])
            ->having([
                'NyukaYoteiRows__remaining >' => 0
            ]);
    }

    /**
     * 入荷予定（ReFax入力）時のレコード保存処理
     * 論理削除(deletedに日時が入っている）の時は削除する
     * @param $data
     * @param int $staffId
     * @return NyukaYoteiRow|null
     */
    public function saveWithUchiwakeRowsOrDelete($data, $staffId = 0)
    {
        if (empty($data['id'])) {
            $entity = $this->newEntity($data, ['associated' => ['NyukaYoteiUchiwakeRows']]);
            $entity->staff_id = $staffId;
        } else {
            $entity = $this->get($data['id'], ['contain' => 'NyukaYoteiUchiwakeRows']);
            $entity = $this->patchEntity($entity, $data, ['associated' => ['NyukaYoteiUchiwakeRows']]);
        }

        if ($entity->has('deleted') && !empty($entity->deleted)) {
            if ($entity->has('id') && !empty($entity->id)) {
                $this->delete($entity, ['atomic' => false]);
            }

            return null;
        }

        if (!$this->save($entity, ['atomic' => false])) {
            throw new AppSaveErrorException("入荷予定レコード保存エラー", $entity->errors());
        }

        return $entity;
    }

    /**
     * @param Event $event
     * @param EntityInterface $entity
     * @param $options
     * @return void
     */
    public function afterSave(\Cake\Event\EventInterface $event, EntityInterface $entity, $options)
    {
        if ($entity->nyuka_yotei_uchiwake_rows) {
            foreach ($entity->nyuka_yotei_uchiwake_rows as $uchiwakeRow) {
                if ($uchiwakeRow->deleted) {
                    $this->NyukaYoteiUchiwakeRows->delete($uchiwakeRow);
                }
            }
        }
    }

    /**
     * @param Query $query
     * @param array $options
     * @return Query
     */
    public function findTemporaryStockQuery(Query $query, $options = [])
    {
        $query
            ->select([
                'center_id' => $this->aliasField('center_id'),
                'location_cd' => $this->aliasField('location_cd'),
                'nyuka_date' => $this->aliasField('nyuka_yotei_date'),
                'vendor_cd' => $this->aliasField('vendor_cd'),
                'product_cd' => $this->aliasField('product_cd'),
                'origin_id' => $this->aliasField('origin_id'),
                'irisuu' => $this->aliasField('irisuu'),
                'hacchu_no' => $this->aliasField('hacchu_no'),
                'quantity' => $this->aliasField('quantity'),
                'tana_row_id' => $query->expr()->add('NULL'),
                'nyuka_yotei_row_id' => $this->aliasField('id'),
            ]);

        return $query;
    }

    /**
     * @param $hacchuNo
     * @return mixed|null
     */
    public function getMaxRowNo($hacchuNo)
    {
        $query = $this->find();

        $entity = $query
            ->select([
                'row_no' => $query->func()->max('row_no')
            ])
            ->where(['hacchu_no' => $hacchuNo])
            ->group(['hacchu_no'])
            ->first();

        if (!$entity) {
            return null;
        }

        return $entity->row_no;
    }
}
