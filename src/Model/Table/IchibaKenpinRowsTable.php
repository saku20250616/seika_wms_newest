<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use Search\Manager;

/**
 * IchibaKenpinRows Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Centers
 * @property \Cake\ORM\Association\BelongsTo $Origins
 * @property \Cake\ORM\Association\BelongsTo $Staffs
 *
 * @method \App\Model\Entity\IchibaKenpinRow get($primaryKey, $options = [])
 * @method \App\Model\Entity\IchibaKenpinRow newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\IchibaKenpinRow[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\IchibaKenpinRow|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\IchibaKenpinRow patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\IchibaKenpinRow[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\IchibaKenpinRow findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class IchibaKenpinRowsTable extends Table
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

        $this->setTable('t_ichiba_kenpin_rows');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        // Searchビヘイビアをセット
        $this->addBehavior('Search.Search');
        $this->setupSearchManager();

        $this->belongsTo('Centers', [
            'foreignKey' => 'center_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('Origins', [
            'foreignKey' => 'origin_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('Staffs', [
            'foreignKey' => 'staff_id',
            'joinType' => 'INNER'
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
            ->date('syukka_date')
            ->requirePresence('syukka_date', 'create')
            ->notEmptyString('syukka_date');

        $validator
            ->requirePresence('location_cd', 'create')
            ->notEmptyString('location_cd');

        $validator
            ->requirePresence('product_cd', 'create')
            ->notEmptyString('product_cd');

        $validator
            ->integer('irisuu')
            ->requirePresence('irisuu', 'create')
            ->notEmptyString('irisuu');

        $validator
            ->date('nyuka_yotei_date')
            ->allowEmptyDate('nyuka_yotei_date');

        $validator
            ->date('nyuka_date')
            ->allowEmptyDate('nyuka_date');

        $validator
            ->integer('total')
//            ->requirePresence('total', 'create')
            ->allowEmptyString('total');

        $validator
            ->integer('quantity')
            ->requirePresence('quantity', 'create')
            ->notEmptyString('quantity');

        $validator
            ->requirePresence('dest_location_cd', 'create')
            ->notEmptyString('dest_location_cd');

        $validator
            ->boolean('checked_flg')
            ->requirePresence('checked_flg', 'create')
            ->notEmptyString('checked_flg');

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
//        $search
//            ->value('center_id')
//            ->value('location_cd')
//            ->value('vendor_cd')
//            ->value('product_cd')
//            ->value('origin_id')
//            ->value('irisuu')
//            ->compare('nyuka_date_from', [
//                'operator' => '>=',
//                'field' => 'nyuka_date',
//            ])
//            ->compare('nyuka_date_to', [
//                'operator' => '<=',
//                'field' => 'nyuka_date',
//            ])
//            ->value('nyuka_date')
//            ->value('nyuka_yotei_flg')
//            ->value('checked_flg');
//
//        return $search;
//    }

    public function setupSearchManager()
    {
//        $searchManager = $this->behaviors()->Search->searchManager();

        $this->searchManager()
            ->value('center_id')
            ->value('location_cd')
            ->value('vendor_cd')
            ->value('product_cd')
            ->value('origin_id')
            ->value('irisuu')
            ->compare('nyuka_date_from', [
                'operator' => '>=',
                'fields' => 'nyuka_date',
            ])
            ->compare('nyuka_date_to', [
                'operator' => '<=',
                'fields' => 'nyuka_date',
            ])
            ->value('nyuka_date')
            ->value('nyuka_yotei_flg')
            ->value('checked_flg');

//        return $searchManager;
    }
}
