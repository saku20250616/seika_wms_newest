<?php

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * SyukkaShiziRowsFixture
 *
 */
class SyukkaShiziRowsFixture extends TestFixture
{

    /**
     * Table name
     *
     * @var string
     */
    public $table = 't_syukka_shizi_rows';

    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'center_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => 'センターID', 'precision' => null, 'autoIncrement' => null],
        'hacchu_no' => ['type' => 'string', 'length' => 20, 'null' => true, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '発注NO', 'precision' => null, 'fixed' => null],
        'hacchu_date' => ['type' => 'date', 'length' => null, 'null' => true, 'default' => null, 'comment' => '発注日', 'precision' => null],
        'hacchu_seq_no' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '発注書NOの採番部分', 'precision' => null, 'autoIncrement' => null],
        'syukka_date' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => '1900-01-01', 'comment' => '出荷日', 'precision' => null],
        'staff_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '担当者ID', 'precision' => null, 'autoIncrement' => null],
        'product_cd' => ['type' => 'string', 'length' => 6, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '商品CD', 'precision' => null, 'fixed' => null],
        'irisuu' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '入数', 'precision' => null, 'autoIncrement' => null],
        'origin_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '産地ID', 'precision' => null, 'autoIncrement' => null],
        'vendor_cd' => ['type' => 'string', 'length' => 4, 'null' => false, 'default' => '0', 'collate' => 'utf8_general_ci', 'comment' => '出荷元', 'precision' => null, 'fixed' => null],
        'from_location_cd' => ['type' => 'string', 'length' => 7, 'null' => true, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '出荷元ロケーションCD', 'precision' => null, 'fixed' => null],
        'nyuka_date' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => '1900-01-01', 'comment' => '入荷日', 'precision' => null],
        'delivery_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '出荷便ID', 'precision' => null, 'autoIncrement' => null],
        'total' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '合計', 'precision' => null, 'autoIncrement' => null],
        'stock' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '在庫数', 'precision' => null, 'autoIncrement' => null],
        'print_flg' => ['type' => 'boolean', 'length' => null, 'null' => false, 'default' => '0', 'comment' => '印刷フラグ', 'precision' => null],
        'collect_flg' => ['type' => 'boolean', 'length' => null, 'null' => false, 'default' => '0', 'comment' => '集品確認フラグ', 'precision' => null],
        'furiwake_row_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '振分指示ID', 'precision' => null, 'autoIncrement' => null],
        'keppin_row_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '欠品ID', 'precision' => null, 'autoIncrement' => null],
        'tana_row_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '棚卸行ID', 'precision' => null, 'autoIncrement' => null],
        'nyuka_yotei_row_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '出荷指示ID', 'precision' => null, 'autoIncrement' => null],
        'mochikaeri_yotei_row_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '持帰(入荷予定)行ID', 'precision' => null, 'autoIncrement' => null],
        'hacchu_row_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '発注行ID', 'precision' => null, 'autoIncrement' => null],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => false, 'default' => null, 'comment' => '作成日時', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => false, 'default' => null, 'comment' => '更新日時', 'precision' => null],
        '_indexes' => [
            'hacchu_no' => ['type' => 'index', 'columns' => ['hacchu_no'], 'length' => []],
            'furiwake_row_id' => ['type' => 'index', 'columns' => ['furiwake_row_id'], 'length' => []],
            'hacchu_row_id' => ['type' => 'index', 'columns' => ['hacchu_row_id'], 'length' => []],
            'mochikaeri_yotei_row_id' => ['type' => 'index', 'columns' => ['mochikaeri_yotei_row_id'], 'length' => []],
            'nyuka_yotei_row_id' => ['type' => 'index', 'columns' => ['nyuka_yotei_row_id'], 'length' => []],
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
    public $records = [];

    public function init()
    {
        $date = date('Y-m-d');
        $yesterday = date('Y-m-d', strtotime('-1 day'));

        $this->records = [
            [
                'id' => 1,
                'center_id' => 1,
                'hacchu_no' => null,
                'hacchu_date' => null,
                'hacchu_seq_no' => null,
                'syukka_date' => $date,
                'staff_id' => 1,
                'product_cd' => '211210',
                'irisuu' => 1,
                'origin_id' => 1,
                'vendor_cd' => '0001',
                'from_location_cd' => '1001002',
                'nyuka_date' => $yesterday,
                'delivery_id' => 1,
                'total' => 3,
                'stock' => 0,
                'print_flg' => 1,
                'collect_flg' => 0,
                'furiwake_row_id' => null,
                'keppin_row_id' => null,
                'tana_row_id' => 1,
                'nyuka_yotei_row_id' => null,
                'mochikaeri_yotei_row_id' => null,
                'hacchu_row_id' => null,
                'created' => '2018-08-14 01:50:43',
                'modified' => '2018-08-14 01:50:43'
            ],
            [
                'id' => 2,
                'center_id' => 1,
                'hacchu_no' => null,
                'hacchu_date' => null,
                'hacchu_seq_no' => null,
                'syukka_date' => $date,
                'staff_id' => 1,
                'product_cd' => '211210',
                'irisuu' => 1,
                'origin_id' => 1,
                'vendor_cd' => '0001',
                'from_location_cd' => '1001002',
                'nyuka_date' => $yesterday,
                'delivery_id' => 2,
                'total' => 1,
                'stock' => 0,
                'print_flg' => 1,
                'collect_flg' => 0,
                'furiwake_row_id' => null,
                'keppin_row_id' => null,
                'tana_row_id' => 1,
                'nyuka_yotei_row_id' => null,
                'mochikaeri_yotei_row_id' => null,
                'hacchu_row_id' => null,
                'created' => '2018-08-14 01:50:43',
                'modified' => '2018-08-14 01:50:43'
            ],
            [
                'id' => 3,
                'center_id' => 1,
                'hacchu_no' => '0001'.date("Ymd", strtotime('- 1 day')).'001',
                'hacchu_date' => date('Y-m-d', strtotime('-1 day')),
                'hacchu_seq_no' => null,
                'syukka_date' => $date,
                'staff_id' => 1,
                'product_cd' => '211210',
                'irisuu' => 1,
                'origin_id' => 1,
                'vendor_cd' => '0001',
                'from_location_cd' => '1001002',
                'nyuka_date' => $date,
                'delivery_id' => 2,
                'total' => 1,
                'stock' => 0,
                'print_flg' => 1,
                'collect_flg' => 0,
                'furiwake_row_id' => null,
                'keppin_row_id' => null,
                'tana_row_id' => null,
                'nyuka_yotei_row_id' => 1,
                'mochikaeri_yotei_row_id' => null,
                'hacchu_row_id' => null,
                'created' => '2018-08-14 01:50:43',
                'modified' => '2018-08-14 01:50:43'
            ],
        ];

        parent::init();
    }
}
