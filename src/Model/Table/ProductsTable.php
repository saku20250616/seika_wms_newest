<?php
namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
//use SoftDelete\Model\Table\SoftDeleteTrait;

/**
 * Products Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Categories
 * @property \Cake\ORM\Association\BelongsTo $Groups
 *
 * @method \Search\Manager SearchManager()
 * @method \App\Model\Entity\Product get($primaryKey, $options = [])
 * @method \App\Model\Entity\Product newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Product[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Product|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Product patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Product[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Product findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ProductsTable extends Table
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

        $this->setTable('m_products');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        // Searchビヘイビアをセット
        $this->addBehavior('Search.Search');
        $this->setupSearchManager();

        $this->belongsTo('Categories', [
            'foreignKey' => 'category_cd',
            'bindingKey' => 'cd',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('Groups', [
            'foreignKey' => 'group_cd',
            'bindignKey' => 'cd',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('ProductTypes', [
            'foreignKey' => 'type_id',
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
            ->requirePresence('cd', 'create', '商品CDが指定されていません')
            ->notEmptyString('cd', '商品CDは必須です')
            ->maxLength('cd', 6, '商品CDは最大6文字までです');

        $validator
            ->requirePresence('name', 'create', '商品名が指定されていません')
            ->notEmptyString('name', '商品名は必須です');

        $validator
            ->allowEmptyString('group_cd')
            ->maxLength('group_cd', 7, 'グループCDは7文字までです');

        $validator
            ->allowEmptyString('category_cd')
            ->maxLength('category_cd', 2, '部門CDは最大2文字までです');

//        $validator
//            ->requirePresence('kana', 'create')
//            ->notEmpty('kana');

//        $validator
//            ->boolean('disable_flg')
//            ->requirePresence('disable_flg', 'create');
//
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
//        $rules->add($rules->existsIn(['category_id'], 'Categories'));
//        $rules->add($rules->existsIn(['group_id'], 'Groups'));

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
//            ->value('cd')
//            ->add('qcd', 'Search.Like', [
//                'before' => false,
//                'after' => true,
//                'fieldMode' => 'OR',
//                'comparison' => 'LIKE',
//                'wildcardAny' => '*',
//                'wildcardOne' => '?',
//                'field' => ['cd']
//            ])
//            ->add('q', 'Search.Like', [
//                'before' => true,
//                'after' => true,
//                'fieldMode' => 'OR',
//                'comparison' => 'LIKE',
//                'wildcardAny' => '*',
//                'wildcardOne' => '?',
//                'field' => ['`name` collate utf8_unicode_ci']
//            ])
//            ->add('search', 'Search.Like', [
//                'before' => true,
//                'after' => true,
//                'fieldMode' => 'OR',
//                'comparison' => 'LIKE',
//                'wildcardAny' => '*',
//                'wildcardOne' => '?',
//                'field' => ['`name` collate utf8_unicode_ci', 'cd', 'kana']
//            ]);
//
//        return $search;
//    }

    public function setupSearchManager(): void
    {
        $this->searchManager()
            ->value('cd')
            ->add('qcd', 'Search.Like', [
                'before' => false,
                'after' => true,
                'fieldMode' => 'OR',
                'comparison' => 'LIKE',
                'wildcardAny' => '*',
                'wildcardOne' => '?',
                'fields' => ['cd']
            ])
            ->add('q', 'Search.Like', [
                'before' => true,
                'after' => true,
                'fieldMode' => 'OR',
                'comparison' => 'LIKE',
                'wildcardAny' => '*',
                'wildcardOne' => '?',
                'fields' => ['`name` collate utf8_unicode_ci']
            ])
            ->add('search', 'Search.Like', [
                'before' => true,
                'after' => true,
                'fieldMode' => 'OR',
                'comparison' => 'LIKE',
                'wildcardAny' => '*',
                'wildcardOne' => '?',
                'fields' => ['`name` collate utf8_unicode_ci', 'cd', 'kana']
            ]);
    }
}
