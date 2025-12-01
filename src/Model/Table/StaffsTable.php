<?php
namespace App\Model\Table;

use Cake\Event\Event;
use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
//use SoftDelete\Model\Table\SoftDeleteTrait;

/**
 * Staffs Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Stores
 *
 * @method \App\Model\Entity\Staff get($primaryKey, $options = [])
 * @method \App\Model\Entity\Staff newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Staff[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Staff|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Staff patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Staff[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Staff findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class StaffsTable extends Table
{
//    use SoftDeleteTrait;

    protected $_hidden = ['password'];

    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('m_staffs');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

//        $this->belongsTo('Stores', [
//            'foreignKey' => 'store_id',
//            'joinType' => 'LEFT'
//        ]);

        $this->hasOne('Profiles', [
            'dependent' => true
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
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->integer('staff_class')
            ->requirePresence('staff_class', 'create')
            ->notEmptyString('staff_class');

        $validator
            ->notEmptyString('username');

        $validator
            ->requirePresence('password', 'create')
            ->allowEmptyString('password');

        $validator
            ->boolean('disable_flg')
            ->requirePresence('disable_flg', 'create')
            ->notEmptyString('disable_flg');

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
//        $rules->add($rules->existsIn(['store_id'], 'Stores'));

        return $rules;
    }

    public function beforeMarshal(Event $event, \ArrayObject $data, \ArrayObject $options)
    {
        if (isset($data['password']) && empty($data['password'])) {
            unset($data['password']);
        }
    }

    public function findAuth(Query $query, array $options)
    {
        $query
            ->select([
                'id',
                'name',
                'staff_kbn',
                'username',
                'password',
            ])
            ->contain(['Profiles' => [
                'fields' => ['center_id', 'vendor_cd', 'location_cd']
            ]]);

        return $query;
    }

}
