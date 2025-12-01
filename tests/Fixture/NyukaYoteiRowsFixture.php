<?php
namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * NyukaYoteiRowsFixture
 *
 */
class NyukaYoteiRowsFixture extends TestFixture
{

    /**
     * Table name
     *
     * @var string
     */
    public $table = 't_nyuka_yotei_rows';

    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'hacchu_no' => ['type' => 'string', 'length' => 20, 'null' => false, 'default' => '0', 'collate' => 'utf8_general_ci', 'comment' => '発注書NO', 'precision' => null, 'fixed' => null],
        'vendor_cd' => ['type' => 'string', 'length' => 4, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '', 'precision' => null, 'fixed' => null],
        'hacchu_date' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => null, 'comment' => '発注日', 'precision' => null],
        'seq_no' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        'nyuka_yotei_date' => ['type' => 'date', 'length' => null, 'null' => true, 'default' => null, 'comment' => '入荷予定日', 'precision' => null],
        'row_no' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '明細No', 'precision' => null, 'autoIncrement' => null],
        'center_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => 'センタID', 'precision' => null, 'autoIncrement' => null],
        'location_cd' => ['type' => 'string', 'length' => 7, 'null' => false, 'default' => '0', 'collate' => 'utf8_general_ci', 'comment' => 'ロケーション（倉庫）CD', 'precision' => null, 'fixed' => null],
        'product_cd' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '商品CD', 'precision' => null, 'autoIncrement' => null],
        'origin_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => '0', 'comment' => '産地ID', 'precision' => null, 'autoIncrement' => null],
        'irisuu' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => '0', 'comment' => '入数', 'precision' => null, 'autoIncrement' => null],
        'genryo_flg' => ['type' => 'boolean', 'length' => null, 'null' => false, 'default' => '0', 'comment' => '原料分', 'precision' => null],
        'binshitei_flg' => ['type' => 'boolean', 'length' => null, 'null' => false, 'default' => '0', 'comment' => '便指定', 'precision' => null],
        'quantity' => ['type' => 'decimal', 'length' => 6, 'precision' => 2, 'unsigned' => false, 'null' => false, 'default' => '0.00', 'comment' => '入荷予定数量'],
        'unit_cost' => ['type' => 'decimal', 'length' => 6, 'precision' => 2, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '仕入単価'],
        'note' => ['type' => 'string', 'length' => 255, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '備考コメント', 'precision' => null, 'fixed' => null],
        'staff_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '担当者ID', 'precision' => null, 'autoIncrement' => null],
        'syukka_shizi_row_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '出荷指示(持帰り指示)ID', 'precision' => null, 'autoIncrement' => null],
        'arrived_flg' => ['type' => 'boolean', 'length' => null, 'null' => false, 'default' => '0', 'comment' => '入荷済みフラグ', 'precision' => null],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '作成日時', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '更新日時', 'precision' => null],
        'deleted' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '削除日時', 'precision' => null],
        '_indexes' => [
            'hacchu_no' => ['type' => 'index', 'columns' => ['hacchu_no'], 'length' => []],
            'center_id' => ['type' => 'index', 'columns' => ['center_id', 'vendor_cd', 'hacchu_date', 'seq_no'], 'length' => []],
        ],
        '_constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id'], 'length' => []],
        ],
        '_options' => [
            'engine' => 'InnoDB',
            'collation' => 'utf8_general_ci'
        ],
    ];
    // @codingStandardsIgnoreEnd

    /**
     * Records
     *
     * @var array
     */
    public $records = [
        [
            'id' => 1,
            'hacchu_no' => 'Lorem ipsum dolor ',
            'vendor_cd' => 'Lo',
            'hacchu_date' => '2018-08-13',
            'seq_no' => 1,
            'nyuka_yotei_date' => '2018-08-13',
            'row_no' => 1,
            'center_id' => 1,
            'location_cd' => 'Lorem',
            'product_cd' => 1,
            'origin_id' => 1,
            'irisuu' => 1,
            'genryo_flg' => 1,
            'binshitei_flg' => 1,
            'quantity' => 1.5,
            'unit_cost' => 1.5,
            'note' => 'Lorem ipsum dolor sit amet',
            'staff_id' => 1,
            'syukka_shizi_row_id' => 1,
            'arrived_flg' => 1,
            'created' => '2018-08-13 16:14:59',
            'modified' => '2018-08-13 16:14:59',
            'deleted' => '2018-08-13 16:14:59'
        ],
    ];

    public function init()
    {
        $this->records = [
            [
                'id' => 1,
                'hacchu_no' => '0001'.date("Ymd").'001',
                'vendor_cd' => '0001',
                'hacchu_date' => date('Y-m-d', strtotime('-1 day')),
                'seq_no' => 1,
                'nyuka_yotei_date' => date('Y-m-d'),
                'row_no' => 1,
                'center_id' => 1,
                'location_cd' => '1001002',
                'product_cd' => '211210',
                'origin_id' => 1,
                'irisuu' => 1,
                'genryo_flg' => 1,
                'binshitei_flg' => 1,
                'quantity' => 10,
                'unit_cost' => null,
                'note' => 'Lorem ipsum dolor sit amet',
                'staff_id' => 1,
                'syukka_shizi_row_id' => null,
                'arrived_flg' => 1,
                'created' => '2018-08-13 16:14:59',
                'modified' => '2018-08-13 16:14:59',
                'deleted' => '2018-08-13 16:14:59'
            ],
            [
                'id' => 2,
                'hacchu_no' => '0001'.date("Ymd", strtotime('- 1 day')).'001',
                'vendor_cd' => '0001',
                'hacchu_date' => date('Y-m-d', strtotime('-1 day')),
                'seq_no' => 1,
                'nyuka_yotei_date' => date('Y-m-d', strtotime('-1 day')),
                'row_no' => 1,
                'center_id' => 1,
                'location_cd' => '1001002',
                'product_cd' => '211210',
                'origin_id' => 1,
                'irisuu' => 1,
                'genryo_flg' => 1,
                'binshitei_flg' => 1,
                'quantity' => 10,
                'unit_cost' => null,
                'note' => 'Lorem ipsum dolor sit amet',
                'staff_id' => 1,
                'syukka_shizi_row_id' => null,
                'arrived_flg' => 1,
                'created' => '2018-08-13 16:14:59',
                'modified' => '2018-08-13 16:14:59',
                'deleted' => '2018-08-13 16:14:59'
            ]
        ];

        parent::init();
    }
}
