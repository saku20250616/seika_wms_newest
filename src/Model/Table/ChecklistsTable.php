<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Checklists Model
 *
 * @property \App\Model\Table\ChecklistResultsTable&\Cake\ORM\Association\HasMany $ChecklistResults
 *
 * @method \App\Model\Entity\Checklist newEmptyEntity()
 * @method \App\Model\Entity\Checklist newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Checklist[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Checklist get($primaryKey, $options = [])
 * @method \App\Model\Entity\Checklist findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Checklist patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Checklist[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Checklist|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Checklist saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Checklist[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Checklist[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Checklist[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Checklist[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ChecklistsTable extends Table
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

        $this->setTable('checklists');
        $this->setDisplayField('title');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('ChecklistCenters', [
            'foreignKey' => 'center_cd',
            'bindingKey' => 'cd',
        ]);

        $this->belongsTo('ChecklistLocations', [
            'foreignKey' => ['center_cd', 'location_cd'],
            'bindingKey' => ['center_cd', 'cd'],
        ]);

        $this->belongsTo('ChecklistCategories', [
            'foreignKey' => ['center_cd', 'location_cd', 'category_cd'],
            'bindingKey' => ['center_cd', 'location_cd', 'cd'],
        ]);

        $this->hasMany('ChecklistResults', [
            'foreignKey' => 'checklist_id',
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
            ->scalar('title')
            ->maxLength('title', 255)
            ->requirePresence('title', 'create')
            ->notEmptyString('title');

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
            ->scalar('category_cd')
            ->maxLength('category_cd', 2)
            ->requirePresence('category_cd', 'create')
            ->notEmptyString('category_cd');

        $validator
            ->integer('sort_no')
            ->requirePresence('sort_no', 'create')
            ->notEmptyString('sort_no');

        return $validator;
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
