<?php
namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * MochikaeriRowsFixture
 *
 */
class MochikaeriRowsFixture extends TestFixture
{

    /**
     * Table name
     *
     * @var string
     */
    public $table = 't_mochikaeri_rows';

    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'center_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => 'センターID', 'precision' => null, 'autoIncrement' => null],
        'hacchu_date' => ['type' => 'date', 'length' => null, 'null' => true, 'default' => null, 'comment' => '発注日', 'precision' => null],
        'hacchu_seq_no' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '発注書NOの採番部分', 'precision' => null, 'autoIncrement' => null],
        'syukka_date' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => null, 'comment' => '出荷日(持帰り日)', 'precision' => null],
        'product_cd' => ['type' => 'string', 'length' => 6, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '商品CD', 'precision' => null, 'fixed' => null],
        'irisuu' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '入数', 'precision' => null, 'autoIncrement' => null],
        'origin_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '産地ID', 'precision' => null, 'autoIncrement' => null],
        'vendor_cd' => ['type' => 'string', 'length' => 4, 'null' => false, 'default' => '0', 'collate' => 'utf8_general_ci', 'comment' => 'ベンダー', 'precision' => null, 'fixed' => null],
        'from_location_cd' => ['type' => 'string', 'length' => 7, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '出荷元倉庫コード', 'precision' => null, 'fixed' => null],
        'nyuka_date' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => null, 'comment' => '入荷日', 'precision' => null],
        'delivery_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '出荷便ID', 'precision' => null, 'autoIncrement' => null],
        'total' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '出荷指示数量', 'precision' => null, 'autoIncrement' => null],
        'quantity' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '出荷数量', 'precision' => null, 'autoIncrement' => null],
        'collect_flg' => ['type' => 'boolean', 'length' => null, 'null' => false, 'default' => '0', 'comment' => '集品確認フラグ', 'precision' => null],
        'syukka_shizi_row_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '出荷指示行ID', 'precision' => null, 'autoIncrement' => null],
        'staff_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '担当者ID', 'precision' => null, 'autoIncrement' => null],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => false, 'default' => null, 'comment' => '作成日時', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => false, 'default' => null, 'comment' => '更新日時', 'precision' => null],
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
            'center_id' => 1,
            'hacchu_date' => '2017-10-03',
            'hacchu_seq_no' => 1,
            'syukka_date' => '2017-10-03',
            'product_cd' => 'Lore',
            'irisuu' => 1,
            'origin_id' => 1,
            'vendor_cd' => 'Lo',
            'from_location_cd' => 'Lorem',
            'nyuka_date' => '2017-10-03',
            'delivery_id' => 1,
            'total' => 1,
            'quantity' => 1,
            'collect_flg' => 1,
            'syukka_shizi_row_id' => 1,
            'staff_id' => 1,
            'created' => '2017-10-03 00:47:14',
            'modified' => '2017-10-03 00:47:14'
        ],
    ];
}
