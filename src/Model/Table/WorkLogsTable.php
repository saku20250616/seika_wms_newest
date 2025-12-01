<?php

namespace App\Model\Table;

use Cake\Database\Expression\QueryExpression;
use Cake\I18n\Date;
use Cake\I18n\FrozenDate;
use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * WorkLogs Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Staffs
 *
 * @method \App\Model\Entity\WorkLog get($primaryKey, $options = [])
 * @method \App\Model\Entity\WorkLog newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\WorkLog[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\WorkLog|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\WorkLog patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\WorkLog[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\WorkLog findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class WorkLogsTable extends Table
{
    const PROCESS_TYPE_EARLY_IMPORT = '早朝データ取込';

    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('t_work_logs');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Centers', [
            'foreignKey' => 'center_id',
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
            ->dateTime('work_date')
            ->requirePresence('work_date', 'create')
            ->notEmptyString('work_date');

        $validator
            ->requirePresence('process_type', 'create')
            ->notEmptyString('process_type');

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
        $rules->add($rules->existsIn(['staff_id'], 'Staffs'));

        return $rules;
    }

    /**
     * 早朝データ取込ログ取得
     * @param int $centerId
     * @param FrozenDate $date
     * @return mixed
     */
    public function getEarlyImportLog(int $centerId, FrozenDate $date)
    {
        return $this
            ->find()
            ->where([
                $this->aliasField('center_id') => $centerId,
                $this->aliasField('process_type') => self::PROCESS_TYPE_EARLY_IMPORT
            ])
            ->andWhere(function(QueryExpression $exp, Query $q) use($date) {
                return $exp->between('work_date',
                    $date->i18nFormat('yyyy-MM-dd 00:00:00'),
                    $date->i18nFormat('yyyy-MM-dd 23:59:59')
                );
            })
            ->first();
    }

    /**
     * 早朝データ取込ログ保存
     * @param int $centerId
     * @param FrozenDate $date
     * @param \App\Model\Entity\Staff $staff
     * @return \App\Model\Entity\WorkLog|bool
     */
    public function saveEarlyImportLog(int $centerId, FrozenDate $date, $staff)
    {
        $workLog = $this->newEntity();
        $workLog->work_date = $date;
        $workLog->center_id = $centerId;
        $workLog->process_type = self::PROCESS_TYPE_EARLY_IMPORT;
        $workLog->staff_id = $staff->id;

        return $this->save($workLog);
    }
}
