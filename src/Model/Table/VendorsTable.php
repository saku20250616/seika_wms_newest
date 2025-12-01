<?php
namespace App\Model\Table;

use ArrayObject;
use Cake\Event\EventInterface;
use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Utility\Hash;
use Cake\Validation\Validator;
use Composer\Util\Zip;
use SoftDelete\Model\Table\SoftDeleteTrait;

/**
 * Vendors Model
 *
 * @method \App\Model\Entity\Vendor get($primaryKey, $options = [])
 * @method \App\Model\Entity\Vendor newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Vendor[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Vendor|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Vendor patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Vendor[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Vendor findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class VendorsTable extends Table
{
//    use SoftDeleteTrait;

    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('m_vendors');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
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
        $validator
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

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
        $rules->add($rules->isUnique(['email']));

        return $rules;
    }

    public function findOrdered(Query $query, array $options)
    {
        return $query->order([$this->aliasField('cd') => 'asc']);
    }

    public function findIchibaKeiyu(Query $query, array $options)
    {
        return $query->where([
            $this->aliasField('general_flg1') => true,
            $this->aliasField('disable_flg') => 0,
        ]);
    }


    /**
     * 市場経由のベンダーCD配列を取得する
     * @return mixed
     */
    public function getIchibaKeiyuVendorCds() {
        $vendors = $this->find('ichibaKeiyu')
            ->select([$this->alias().'.cd'])
            ->toArray();

        return Hash::extract($vendors, '{n}.cd');
    }

    public function getList()
    {
        return $this
            ->find()
            ->select(['cd', 'name', 'general_flg1'])
            ->where(['disable_flg' => 0])
            ->order(['cd' => 'asc'])
            ->all();
    }

    /**
     * Model.beforeMarshalイベント時に呼ばれるメソッド
     *
     * @param \Cake\Event\EventInterface $event
     * @param \ArrayObject $data
     * @param \ArrayObject $options
     * @return void
     */
    public function beforeMarshal(EventInterface $event, ArrayObject $data, ArrayObject $options): void
    {
        // not nullのカラムで値がない項目に初期値として空文字をセット
        if (empty($data['zip'])) {
            $data['zip'] = '';
        }
        if (empty($data['address1'])) {
            $data['address1'] = '';
        }
        if (empty($data['address2'])) {
            $data['address2'] = '';
        }
        if (empty($data['tel'])) {
            $data['tel'] = '';
        }
        if (empty($data['disable_flg'])) {
            $data['disable_flg'] = 0;
        }
        if (empty($data['general_flg1'])) {
            $data['general_flg1'] = 0;
        }
        if (empty($data['general_flg2'])) {
            $data['general_flg2'] = 0;
        }
        if (empty($data['general_flg3'])) {
            $data['general_flg3'] = 0;
        }
    }
}
