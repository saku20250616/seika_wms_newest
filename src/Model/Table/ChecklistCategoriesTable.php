<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ChecklistCategories Model
 *
 * @method \App\Model\Entity\ChecklistCategory newEmptyEntity()
 * @method \App\Model\Entity\ChecklistCategory newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\ChecklistCategory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ChecklistCategory get($primaryKey, $options = [])
 * @method \App\Model\Entity\ChecklistCategory findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\ChecklistCategory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\ChecklistCategory[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ChecklistCategory|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ChecklistCategory saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ChecklistCategory[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\ChecklistCategory[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\ChecklistCategory[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\ChecklistCategory[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ChecklistCategoriesTable extends Table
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

        $this->setTable('categories');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('ChecklistParentCategories', [
            'foreignKey' => ['center_cd', 'location_cd', 'parent_category_cd'],
            'bindingKey' => ['center_cd', 'location_cd', 'cd'],
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('center_cd')
            ->maxLength('center_cd', 3)
            ->requirePresence('center_cd', 'create')
            ->notEmptyString('center_cd');

        $validator
            ->scalar('location_cd')
            ->maxLength('location_cd', 3)
            ->requirePresence('location_cd', 'create')
            ->notEmptyString('location_cd');

        $validator
            ->scalar('cd')
            ->maxLength('cd', 2)
            ->requirePresence('cd', 'create')
            ->notEmptyString('cd');

        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('parent_category_cd')
            ->maxLength('parent_category_cd', 2)
            ->allowEmptyString('parent_category_cd');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['center_cd', 'location_cd', 'cd']), ['errorField' => 'center_cd']);

        return $rules;
    }

    /**
     * Returns the database connection name to use by default.
     *
     * @return string
     */
    public static function defaultConnectionName(): string
    {
        return 'checklist';
    }
}
