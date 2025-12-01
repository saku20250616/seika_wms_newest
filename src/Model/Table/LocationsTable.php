<?php
namespace App\Model\Table;

use ArrayObject;
use Cake\Datasource\EntityInterface;
use Cake\Error\FatalErrorException;
use Cake\Event\Event;
use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Locations Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Centers
 *
 * @method \App\Model\Entity\Location get($primaryKey, $options = [])
 * @method \App\Model\Entity\Location newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Location[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Location|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Location patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Location[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Location findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class LocationsTable extends Table
{
    const LOCATION_TYPE_SOUKO  = 1;
    const LOCATION_TYPE_TENPO  = 2;

    const LOCATION_NO_HONBU    = 1;
    const LOCATION_NO_ICHIBA   = 2;
    const LOCATION_NO_KAKOUJYO = 3;

    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('m_locations');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Centers', [
            'foreignKey' => 'center_id',
            'joinType' => 'INNER'
        ]);

        // Searchビヘイビアをセット
        $this->addBehavior('Search.Search');
        $this->setupSearchManager();
        $this->addBehavior('DeleteCache');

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

//        $validator
//            ->requirePresence('cd', 'create')
//            ->notEmpty('cd')
//            ->add('cd', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->integer('type')
            ->requirePresence('type', 'create')
            ->notEmptyString('type');

        $validator
            ->integer('no')
            ->requirePresence('no', 'create')
            ->notEmptyString('no');

        $validator
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->boolean('disable_flg')
            ->requirePresence('disable_flg', 'create')
            ->notEmptyString('disable_flg');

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
        $rules->add($rules->isUnique(['cd']));
        $rules->add($rules->existsIn(['center_id'], 'Centers'));

        return $rules;
    }

    /**
     * beforeSave
     * @param Event $event
     * @param EntityInterface $entity
     * @param ArrayObject $options
     */
    public function beforeSave(\Cake\Event\EventInterface $event, EntityInterface $entity, ArrayObject $options)
    {
        // ロケーションCDはtype + center_id(3桁) + no(3桁)の文字列
        $entity->cd = sprintf('%d%03d%03d', $entity->type, $entity->center_id, $entity->no);
    }

    /**
     * 倉庫ファインダー
     * @param Query $query
     * @param $options
     * @return Query
     */
    public function findSouko(Query $query, $options)
    {
        return $this->setQueryByType($query, $options, self::LOCATION_TYPE_SOUKO);
    }

    /**
     * 店舗ファインダー
     * @param Query $query
     * @param $options
     * @return Query
     */
    public function findTenpo(Query $query, $options)
    {
        return $this->setQueryByType($query, $options, self::LOCATION_TYPE_TENPO);
    }

    /**
     * @param Query $query
     * @param $options
     * @return Query
     */
    public function findStore(Query $query, $options)
    {
        $params = array_merge($options, ['type' => 2]);
        return $query->where($params)->orderAsc('order_no');
    }

    /**
     * 種別で検索
     * @param Query $query
     * @param $type
     * @return Query
     */
    private function setQueryByType(Query $query, $options, $type)
    {
        $query->where([
            $this->aliasField('type') => $type
        ]);

        if (!empty($options['center_id'])) {
            $query->where([
                $this->aliasField('.center_id') => $options['center_id']
            ]);
        }

        return $query;
    }

    public function findByCd(Query $query, $options) {
        if (!isset($options['cd'])) {
            throw new FatalErrorException('LocationsTable::findByCdでoptions[cd]が指定されていません');
        }

        $query->where([$this->aliasField('cd') => $options['cd']]);

        return $query;
    }

    public function getHonbu($centerId)
    {
        return $this->find('souko')
            ->where([
                'center_id' => $centerId,
                'no'        => self::LOCATION_NO_HONBU,
            ])
            ->first();
    }

    public function getStore($centerId, $storeNo)
    {
        return $this->find('store')
            ->where([
                'center_id' => $centerId,
                'no'        => $storeNo,
            ])
            ->first();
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
//            ->value('center_id');
//
//        return $search;
//    }


    /**
     * @return void
     */
    public function setupSearchManager(): void
    {
        $this->searchManager()
            ->value('center_id');
    }
}
