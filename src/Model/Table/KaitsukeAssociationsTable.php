<?php
namespace App\Model\Table;

use App\Exception\AppSaveErrorException;
use App\Model\Entity\HacchuRow;
use App\Model\Entity\KeppinRow;
use Cake\Error\FatalErrorException;
use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * KaitsukeAssociations Model
 *
 * @property \Cake\ORM\Association\BelongsTo $KeppinRows
 * @property \Cake\ORM\Association\BelongsTo $HacchuRows
 * @property \Cake\ORM\Association\BelongsTo $NyukaYoteiRows
 * @property \Cake\ORM\Association\BelongsTo $SyukkaShiziRows
 *
 * @method \App\Model\Entity\KaitsukeAssociation get($primaryKey, $options = [])
 * @method \App\Model\Entity\KaitsukeAssociation newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\KaitsukeAssociation[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\KaitsukeAssociation|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\KaitsukeAssociation patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\KaitsukeAssociation[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\KaitsukeAssociation findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class KaitsukeAssociationsTable extends Table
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

        $this->setTable('t_kaitsuke_associations');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('KeppinRows', [
            'foreignKey' => 'keppin_row_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('HacchuRows', [
            'foreignKey' => 'hacchu_row_id'
        ]);
        $this->belongsTo('NyukaYoteiRows', [
            'foreignKey' => 'nyuka_yotei_row_id'
        ]);
        $this->belongsTo('SyukkaShiziRows', [
            'foreignKey' => 'syukka_shizi_row_id'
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
        $rules->add($rules->existsIn(['keppin_row_id'], 'KeppinRows'));
        $rules->add($rules->existsIn(['hacchu_row_id'], 'HacchuRows'));
        $rules->add($rules->existsIn(['nyuka_yotei_row_id'], 'NyukaYoteiRows'));
        $rules->add($rules->existsIn(['syukka_shizi_row_id'], 'SyukkaShiziRows'));

        return $rules;
    }

    public function getOrCreateByKeppinRow(KeppinRow $keppinRow)
    {
        $entity = $this->find()
            ->where(['keppin_row_id' => $keppinRow->id])
            ->contain(false)
            ->first();

        if (!$entity) {
            $entity = $this->newEntity([
                'furiwake_row_id' => $keppinRow->furiwake_row_id,
                'keppin_row_id' => $keppinRow->id
            ]);
        }

        return $entity;
    }

    /**
     * 欠品レコードと発注レコードを紐づける
     * @param KeppinRow $keppinRow
     * @param HacchuRow $hacchuRow
     */
    public function associateKeppinRowAndHacchuRow(KeppinRow $keppinRow, HacchuRow $hacchuRow)
    {
        $kaitsukeAssociation = $this->getOrCreateByKeppinRow($keppinRow);

        if ($kaitsukeAssociation->hacchu_row_id) {
            $message = sprintf('欠品ID:%dのレコードはすでに発注レコードID:%dを生成済みです',
                $kaitsukeAssociation->keppin_row_id,
                $kaitsukeAssociation->hacchu_row_id
            );
            throw new FatalErrorException($message);
        }

        $kaitsukeAssociation->hacchu_row_id = $hacchuRow->id;

        if (!$this->save($kaitsukeAssociation)) {
            throw new AppSaveErrorException('買付関連データの保存時にエラーが発生しました', $kaitsukeAssociation->errors());
        }
    }
}
