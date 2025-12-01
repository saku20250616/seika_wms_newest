<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use Search\Manager;

/**
 * Tanas Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Centers
 * @property \Cake\ORM\Association\BelongsTo $Warehouses
 *
 * @method \App\Model\Entity\Tana get($primaryKey, $options = [])
 * @method \App\Model\Entity\Tana newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Tana[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Tana|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Tana patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Tana[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Tana findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class TanasTable extends Table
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

        $this->setTable('t_tana');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

		// Searchビヘイビアをセット
		$this->addBehavior('Search.Search');

        $this->belongsTo('Centers', [
            'foreignKey' => 'center_id',
            'joinType' => 'INNER'
        ]);
//        $this->belongsTo('Warehouses', [
//            'foreignKey' => 'warehouse_id',
//            'joinType' => 'INNER'
//        ]);
        $this->hasMany('TanaRows', [
        	'className' => 'TanaRows',
        	'foreignKey' => 'tana_id',
        	'dependent' => true
		]);
        $this->belongsTo('Locations', [
            'foreignKey' => 'location_cd',
            'bindingKey' => 'cd',
            'joinType' => 'LEFT',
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
            ->integer('id')
            ->allowEmpty('id', 'create');

        $validator
            ->date('date')
            ->requirePresence('date', 'create')
            ->notEmpty('date');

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
//        $rules->add($rules->existsIn(['warehouse_id'], 'Warehouses'));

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
//			->value('date')
//			->value('center_id')
////			->value('warehouse_id')
//            ->value('location_cd');
//
//		return $search;
//	}

    public function searchManager()
    {
        $searchManager = $this->behaviors()->Search->searchManager();

        $searchManager
            ->value('date')
            ->value('center_id')
//			->value('warehouse_id')
            ->value('location_cd');

        return $searchManager;
	}
}
