<?php
namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ShiharaiRowsFixture
 *
 */
class ShiharaiRowsFixture extends TestFixture
{

    /**
     * Table name
     *
     * @var string
     */
    public $table = 't_shiharai_rows';

    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'vendor_cd' => ['type' => 'string', 'length' => 4, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => 'ベンダーCD', 'precision' => null, 'fixed' => null],
        'hacchu_date' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => null, 'comment' => '発注日', 'precision' => null],
        'seq_no' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '採番', 'precision' => null, 'autoIncrement' => null],
        'nyuka_yotei_date' => ['type' => 'date', 'length' => null, 'null' => true, 'default' => null, 'comment' => '入荷予定日', 'precision' => null],
        'row_no' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '明細行No', 'precision' => null, 'autoIncrement' => null],
        'center_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => 'センタID', 'precision' => null, 'autoIncrement' => null],
        'location_cd' => ['type' => 'string', 'length' => 7, 'null' => false, 'default' => '0', 'collate' => 'utf8_general_ci', 'comment' => 'ロケーション（倉庫）CD', 'precision' => null, 'fixed' => null],
        'product_cd' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '商品CD', 'precision' => null, 'autoIncrement' => null],
        'origin_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => '0', 'comment' => '産地ID', 'precision' => null, 'autoIncrement' => null],
        'irisuu' => ['type' => 'decimal', 'length' => 4, 'precision' => 2, 'unsigned' => false, 'null' => true, 'default' => '0.00', 'comment' => '入数'],
        'quantity' => ['type' => 'decimal', 'length' => 6, 'precision' => 2, 'unsigned' => false, 'null' => false, 'default' => '0.00', 'comment' => '入荷予定数量'],
        'unit_cost' => ['type' => 'decimal', 'length' => 6, 'precision' => 2, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '仕入単価'],
        'note' => ['type' => 'string', 'length' => 255, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '備考コメント', 'precision' => null, 'fixed' => null],
        'staff_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '担当者ID', 'precision' => null, 'autoIncrement' => null],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '作成日時', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '更新日時', 'precision' => null],
        'deleted' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '削除日時', 'precision' => null],
        '_indexes' => [
            'center_id' => ['type' => 'index', 'columns' => ['center_id', 'location_cd', 'vendor_cd', 'hacchu_date', 'seq_no', 'nyuka_yotei_date', 'product_cd', 'origin_id', 'irisuu'], 'length' => []],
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
            'vendor_cd' => 'Lo',
            'hacchu_date' => '2017-07-23',
            'seq_no' => 1,
            'nyuka_yotei_date' => '2017-07-23',
            'row_no' => 1,
            'center_id' => 1,
            'location_cd' => 'Lorem',
            'product_cd' => 1,
            'origin_id' => 1,
            'irisuu' => 1.5,
            'quantity' => 1.5,
            'unit_cost' => 1.5,
            'note' => 'Lorem ipsum dolor sit amet',
            'staff_id' => 1,
            'created' => '2017-07-23 22:18:44',
            'modified' => '2017-07-23 22:18:44',
            'deleted' => '2017-07-23 22:18:44'
        ],
    ];
}
