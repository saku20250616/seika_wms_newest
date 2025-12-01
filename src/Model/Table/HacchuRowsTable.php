<?php

namespace App\Model\Table;

use Cake\Datasource\EntityInterface;
use Cake\Event\Event;
use Cake\Log\Log;
use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;
use Cake\Validation\Validator;

/**
 * HacchuMeisai Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Centers
 * @property \Cake\ORM\Association\BelongsTo $Products
 * @property \Cake\ORM\Association\BelongsTo $Origins
 * @property \Cake\ORM\Association\BelongsTo $Vendors
 *
 * @method \App\Model\Entity\HacchuRow get($primaryKey, $options = [])
 * @method \App\Model\Entity\HacchuRow newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\HacchuRow[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\HacchuRow|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\HacchuRow patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\HacchuRow[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\HacchuRow findOrCreate($search, callable $callback = null, $options = [])
 * @method \Search\Manager searchManager()
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class HacchuRowsTable extends Table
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

        $this->setTable('t_hacchu_rows');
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
        $this->belongsTo('Products', [
            'foreignKey' => 'product_cd',
            'bindingKey' => 'cd',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('Origins', [
            'foreignKey' => 'origin_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('Vendors', [
            'bindingKey' => 'cd',
            'foreignKey' => 'vendor_cd',
            'joinType' => 'LEFT'
        ]);

        $this->hasOne('SyukkaShiziRows', [
            'foreignKey' => 'hacchu_row_id',
            'joinType' => 'LEFT',
        ]);
        // 入荷予定レコード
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
        $validator
            ->date('hacchu_date')
            ->requirePresence('hacchu_date', 'create', '発注日項目がありません')
            ->notEmptyDate('hacchu_date');
        $validator
            ->date('nyuka_yotei_date')
            ->requirePresence('nyuka_yotei_date', 'create', '入荷予定日項目がありません')
            ->notEmptyDate('nyuka_yotei_date');
        $validator
            ->requirePresence('center_id', 'create', 'エリアID項目がありません')
            ->notEmptyString('center_id', 'エリアIDは必須です');
        $validator
            ->requirePresence('vendor_cd', 'create')
            ->maxLength('vendor_cd', 4, 'ベンダーCDは4文字までです')
            ->notEmptyString('vendor_cd');
        $validator
            ->requirePresence('product_cd', 'create', '商品CD項目がありません')
            ->maxLength('product_cd', 6, '商品CDは最大6文字です')
            ->notEmptyString('product_cd', '商品CDは入力必須です');
        $validator
            ->numeric('row_no')
            ->requirePresence('row_no', false)
            ->allowEmptyString('row_now');
        $validator
            ->numeric('seq_no')
            ->requirePresence('row_now', false)
            ->allowEmptyString('row_no');
        $validator
            ->numeric('irisuu')
            ->requirePresence('irisuu', false)
            ->allowEmptyString('irisuu');
        $validator
            ->boolean('genryo_flg')
            ->requirePresence('genryo_flg', false)
            ->notEmptyString('genryo_flg');
        $validator
            ->boolean('binshitei_flg')
            ->requirePresence('binshitei_flg', false)
            ->notEmptyString('binshitei_flg');
        $validator
            ->numeric('quantity', '数量は半角数値を入力してください')
            ->requirePresence('quantity', 'create', '数量項目がありません')
            ->notEmptyString('quantity', '数量が空です');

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
//        $rules->add($rules->existsIn(['product_id'], 'Products'));
        $rules->add($rules->existsIn('vendor_cd', 'Vendors'));
//        $rules->add($rules->existsIn(['origin_id'], 'Origins'));

        return $rules;
    }

    /**
     * 検索設定
     * @return void
     */
    public function setupSearchManager(): void
    {
        $this->searchManager()
            ->value('hacchu_date')
            ->compare('hacchu_date_from', [
                'operator' => '>=',
                'fields' => 'hacchu_date',
            ])
            ->compare('hacchu_date_to', [
                'operator' => '<=',
                'fields' => 'hacchu_date',
            ])
            ->value('center_id')
            ->value('vendor_cd')
            ->value('commit_flg')
            ->value('staff_id');
    }

    /**
     * 発注書未発行の発注レコードを取得する
     * @param array $params 検索条件
     * @return \Cake\Collection\CollectionInterface
     */
    public function getUncomitted($params = [])
    {
        return $this
            ->find('search', ['search' => $params])
            ->find('notCommited')
            ->contain(['Products'])
//            ->where(['commit_flg' => 0])
            ->order([
                'HacchuRows.id' => 'ASC'
            ])
            ->map(function ($row) {
                $row->set('quantity', (int)$row->get('quantity'));
                return $row;
            });
    }

    /**
     * ファインダー 発行されていない発注
     * @param Query $query
     * @return Query
     */
    public function findNotCommited(Query $query): Query
    {
        return $query->where(['commit_flg' => 0]);
    }

    /**
     * @param Event $event
     * @param EntityInterface $entity 出荷指示行エンティティ
     * @param $options
     */
    public function callbackSaveBySyukkaShiziRow($event, $entity)
    {
        if ($entity->isNew()) {
            if (!$entity->tana_row_id && !$entity->nyuka_yotei_row_id && !$entity->hacchu_row_id) {
                $data = [
                    'hacchu_date' => Date::now()->i18nFormat('yyyy/MM/dd'),
                    'center_id' => $entity->center_id,
                    'nyuka_yotei_date' => $entity->syukka_date,
                    'vendor_cd' => $entity->vendor_cd,
                    'product_cd' => $entity->product_cd,
                    'origin_id' => $entity->origin_id,
                    'irisuu' => $entity->irisuu,
                    'quantity' => $entity->total,
                    'genryo_flg' => false,
                    'binshitei_flg' => false,
                    'row_no' => null,
                ];

                $hacchuRowEntity = $this->newEntity($data);
                if ($this->save($hacchuRowEntity)) {
                    // afterSaveイベント実行させないためupdateAllで更新
                    TableRegistry::getTableLocator()->get('SyukkaShiziRows')->updateAll(
                        ['hacchu_row_id' => $hacchuRowEntity->id],
                        ['id' => $entity->id]
                    );
                } else {
                    Log::write('error', $hacchuRowEntity->errors());
                }
            }
        }
    }
}
