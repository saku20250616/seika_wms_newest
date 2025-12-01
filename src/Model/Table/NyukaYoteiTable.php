<?php
namespace App\Model\Table;

use App\Exception\AppSaveErrorException;
use Cake\Log\Log;
use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;
use Cake\Validation\Validator;
use Search\Manager;

/**
 * NyukaYotei Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Staffs
 *
 * @method \App\Model\Entity\NyukaYotei get($primaryKey, $options = [])
 * @method \App\Model\Entity\NyukaYotei newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\NyukaYotei[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\NyukaYotei|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\NyukaYotei patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\NyukaYotei[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\NyukaYotei findOrCreate($search, callable $callback = null)
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class NyukaYoteiTable extends Table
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

        $this->setTable('t_nyuka_yotei');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Staffs', [
            'foreignKey' => 'staff_id',
            'joinType' => 'LEFT'
        ]);

        $this->hasMany('NyukaYoteiRows', [
            'foreignKey' => ['center_id', 'vendor_cd', 'hacchu_date', 'seq_no'],
            'bindingKey' => ['center_id', 'vendor_cd', 'hacchu_date', 'seq_no'],
            'dependent' => false,
        ]);

        $this->belongsTo('Vendors', [
            'foreignKey' => 'vendor_cd',
            'bindingKey' => 'cd',
            'joinType' => 'LEFT'
        ]);

        // Searchビヘイビアをセット
        $this->addBehavior('Search.Search');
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
            ->requirePresence('vendor_cd', 'create')
            ->notEmpty('vendor_cd');

        $validator
            ->date('hacchu_date')
            ->requirePresence('hacchu_date', 'create')
            ->notEmpty('hacchu_date');

        $validator
            ->integer('seq_no')
            ->requirePresence('seq_no', 'create')
            ->notEmpty('seq_no');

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
        $rules->add($rules->existsIn(['staff_id'], 'Staffs'));

        return $rules;
    }

    public function findYoteiDateBy(Query $query, array $options)
	{
		$nyukaYoteiDate = $options['nyuka_yotei_date'];

		$subquery = $this->NyukaYoteiRows
			->find('all')
//			->select(['vendor_cd', 'hacchu_date', 'seq_no'])
			->distinct(['vendor_cd', 'hacchu_date', 'seq_no'])
			->where(['nyuka_yotei_date' => $nyukaYoteiDate]);
	}


    /**
     * 入荷検品向けのリスト検索用ファインダー
     * @param Query $query
     * @param array $options
     * @return Query
     */
    public function findKenpinByDate(Query $query, array $options)
    {
        $date = $options['date'];
        $query->contain(['Vendors']);
        $query->matching('NyukaYoteiRows', function ($q) use($date) {
            return $q->where(['nyuka_yotei_date' => $date]);
        });

        $fields = ['NyukaYotei.id', 'NyukaYotei.vendor_cd', 'NyukaYotei.hacchu_date', 'NyukaYotei.seq_no', 'Vendors.name'];
        $query->select($fields);
        $query->distinct($fields);

        return $query;
    }

//    /**
//     * 検索パラメーター設定
//     * @return Manager
//     */
//    public function searchConfiguration()
//    {
//        $search = new Manager($this);
//
//        $search->add('hacchu_no', 'Search.Callback', [
//            'callback' => function($query, $args, $filter) {
//                list($vendor_cd, $hacchu_date, $seq_no) = explode('-', $args['hacchu_no']);
//                $query->where([
//                    $this->alias().'.vendor_cd' => $vendor_cd,
//                    $this->alias().'.hacchu_date' => $hacchu_date,
//                    $this->alias().'.seq_no' => $seq_no
//                ]);
//            }
//        ]);
//
//        return $search;
//    }

    public function searchManager()
    {
        $searchManager = $this->behaviors()->Search->searchManager();

        $searchManager->add('hacchu_no', 'Search.Callback', [
            'callback' => function($query, $args, $filter) {
                list($vendor_cd, $hacchu_date, $seq_no) = explode('-', $args['hacchu_no']);
                $query->where([
                    $this->alias().'.vendor_cd' => $vendor_cd,
                    $this->alias().'.hacchu_date' => $hacchu_date,
                    $this->alias().'.seq_no' => $seq_no
                ]);
            }
        ]);

        return $searchManager;
    }

    public function updateFromSyukkaShiziRow($entities, $honbuCd, $staffId)
    {
        $nyukaYoteiTable = TableRegistry::get('NyukaYotei');

        $rowNo = 1;

        foreach($entities as $entity) {

            $nyukaYoteiRow = $nyukaYoteiTable->NyukaYoteiRows->find()
                ->where(['id' => $entity->id])
                ->contain(false)
                ->first();

            if ($nyukaYoteiRow) {
                // 既に入荷予定のレコードが生成済み

                // 数量が変更されている場合
                if ($nyukaYoteiRow->quantity !== $entity->total) {


                }

            } elseif ($entity->isNyukaYotei()) {

                $nyukaYoteiRow = $nyukaYoteiTable->NyukaYoteiRows->newEntity([
                    'vendor_cd' => $entity->vendor_cd,
                    'hacchu_date' => $entity->hacchu_date,
                    'seq_no' => $entity->hacchu_seq_no,
                    'nyuka_yotei_date' => $entity->nyuka_yotei_date,
                    'row_no' => $rowNo++,
                    'center_id' => $entity->center_id,
                    'location_cd' => $honbuCd,
                    'product_cd' => $entity->product_cd,
                    'origin_id' => $entity->origin_id,
                    'irisuu' => $entity->irisuu,
                    'genryo_flg' => 0,
                    'binshitei_flg' => 0,
                    'quantity' => $entity->total,
                    'staff_id' => $staffId,
                    'syukka_shizi_row_id' => $entity->id,
                    'arrived_flg' => 0,
                ]);

            } else {

                $nyukaYoteiRow = $nyukaYoteiTable->NyukaYoteiRows->newEntity([

                    'vendor_cd' => $entity->vendor_cd,
                    'hacchu_date' => null,
                    'seq_no' => null,
                    'nyuka_yotei_date' => date("Y-m-d"),
                    'row_no' => $rowNo++,
                    'center_id' => $entity->center_id,
                    'location_cd' => $honbuCd,
                    'product_cd' => $entity->product_cd,
                    'origin_id' => $entity->origin_id,
                    'irisuu' => $entity->irisuu,
                    'genryo_flg' => 0,
                    'binshitei_flg' => 0,
                    'quantity' => $entity->total,
                    'staff_id' => $staffId,
                    'syukka_shizi_row_id' => $entity->id,
                    'arrived_flg' => 0,

                ]);
            }

        }
    }

    /**
     * 新しい発注書番号を返す
     * @param $centerId
     * @param $hacchuDate
     * @param $vendorCd
     * @return string
     */
    public function getNewHacchuNo($centerId, $hacchuDate, $vendorCd)
    {
        $query = $this->find();

        $entity = $query
            ->select([
                'hacchu_no' => $query->func()->max('hacchu_no'),
            ])
            ->where([
                'center_id' => $centerId,
                'vendor_cd' => $vendorCd,
                'hacchu_date' => $hacchuDate,
            ])
            ->group(['center_id', 'vendor_cd', 'hacchu_date'])
            ->first();

        if ($entity && $entity->hacchu_no) {
            // 発注書NOの下2桁が採番
            $seqNo = (int)substr($entity->hacchu_no, -2);
        } else {
            $seqNo = 0;
        }

        return sprintf("%04d%08d%02d", $vendorCd, $hacchuDate->i18nFormat('yyyyMMdd'), $seqNo + 1);
    }

    /**
     * 発注行レコードから発注レコードを生成する
     * @param array $hacchuRows 発注行エンティティの配列
     * @param null $centerId
     * @param null $vendorCd
     * @param null $hacchuDate
     * @return \App\Model\Entity\NyukaYotei
     */
    public function createFromHacchuRows($hacchuRows, $centerId = null, $vendorCd = null, $hacchuDate = null)
    {
        if (! $centerId) {
            $centerId = $hacchuRows[0]->center_id;
        }
        if (! $vendorCd) {
            $vendorCd = $hacchuRows[0]->vendor_cd;
        }
        if (! $hacchuDate) {
            $hacchuDate = $hacchuRows[0]->hacchu_date;
        }

        $hacchuNo = $this->getNewHacchuNo($centerId, $hacchuDate, $vendorCd);

        $rowNo = 1;
        $nyukaYoteiRowsArray = array_map(function($entity) use($hacchuNo, &$rowNo) {
            return [
                'hacchu_no' => $hacchuNo,
                'vendor_cd' => $entity->vendor_cd,
                'hacchu_date' => $entity->hacchu_date,
                'seq_no' => (int)substr($hacchuNo, -2),
                'center_id' => $entity->center_id,
                'nyuka_yotei_date' => $entity->nyuka_yotei_date,
                'row_no' => $rowNo++,
                'product_cd' => $entity->product_cd,
                'irisuu' => $entity->irisuu,
                'quantity' => $entity->quantity,
                'origin_id' => $entity->origin_id,
                'binshitei_flg' => $entity->binshitei_flg,
                'genryo_flg' => $entity->genryo_flg,
                'note' => $entity->note,
                'staff_id' => $entity->staff_id,
            ];
        }, $hacchuRows);

        $nyukaYotei = $this->newEntity([
            'center_id' => $centerId,
            'vendor_cd' => $vendorCd,
            'hacchu_date' => $hacchuDate,
            'seq_no' => substr($hacchuNo, -2),
            'hacchu_no' => $hacchuNo,
            'nyuka_yotei_rows' => $nyukaYoteiRowsArray,
        ], ['associated' => ['NyukaYoteiRows']]);

        if (!$this->save($nyukaYotei)) {

            Log::write('error', $nyukaYotei->errors());
            throw new AppSaveErrorException('入荷予定レコードの生成でエラーが発生しました');

        }

        return $nyukaYotei;
    }

    public function entityFromSyukkaShiziRow($syukkaShiziRow)
    {
        $entity = $entity = $this->find()
            ->where(['syukka_shizi_row_id' => $syukkaShiziRow->id])
            ->first();

        if ($entity) {

        } else {

        }
    }
}
