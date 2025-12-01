<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ChecklistParentCategoreis Model
 *
 * @method \App\Model\Entity\ChecklistParentCategorei newEmptyEntity()
 * @method \App\Model\Entity\ChecklistParentCategorei newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\ChecklistParentCategorei[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ChecklistParentCategorei get($primaryKey, $options = [])
 * @method \App\Model\Entity\ChecklistParentCategorei findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\ChecklistParentCategorei patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\ChecklistParentCategorei[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ChecklistParentCategorei|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ChecklistParentCategorei saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ChecklistParentCategorei[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\ChecklistParentCategorei[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\ChecklistParentCategorei[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\ChecklistParentCategorei[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ChecklistParentCategoriesTable extends Table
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

        $this->setTable('parent_categories');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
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
            ->scalar('name')
            ->maxLength('name', 100)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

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
