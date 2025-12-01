<?php
namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * IchibaKenpinRowsFixture
 *
 */
class IchibaKenpinRowsFixture extends TestFixture
{

    /**
     * Table name
     *
     * @var string
     */
    public $table = 't_ichiba_kenpin_rows';

    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'syukka_date' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => null, 'comment' => '出荷日(持帰日)', 'precision' => null],
        'center_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => 'センターID', 'precision' => null, 'autoIncrement' => null],
        'location_cd' => ['type' => 'string', 'length' => 7, 'null' => false, 'default' => null, 'collate' => 'utf8_unicode_ci', 'comment' => '市場倉庫コード', 'precision' => null, 'fixed' => null],
        'product_cd' => ['type' => 'string', 'length' => 6, 'null' => false, 'default' => null, 'collate' => 'utf8_unicode_ci', 'comment' => '商品CD', 'precision' => null, 'fixed' => null],
        'origin_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '産地ID', 'precision' => null, 'autoIncrement' => null],
        'irisuu' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '入数', 'precision' => null, 'autoIncrement' => null],
        'nyuka_yotei_date' => ['type' => 'date', 'length' => null, 'null' => true, 'default' => null, 'comment' => '入荷日(予定)日', 'precision' => null],
        'nyuka_date' => ['type' => 'date', 'length' => null, 'null' => true, 'default' => null, 'comment' => '入荷日', 'precision' => null],
        'total' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '入荷・在庫総数', 'precision' => null, 'autoIncrement' => null],
        'quantity' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '検品実績数', 'precision' => null, 'autoIncrement' => null],
        'dest_location_cd' => ['type' => 'string', 'length' => 7, 'null' => false, 'default' => null, 'collate' => 'utf8_unicode_ci', 'comment' => '出荷先倉庫コード', 'precision' => null, 'fixed' => null],
        'staff_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '担当者ID', 'precision' => null, 'autoIncrement' => null],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => false, 'default' => null, 'comment' => '作成日時', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => false, 'default' => null, 'comment' => '更新日時', 'precision' => null],
        '_constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id'], 'length' => []],
            'syukka_date' => ['type' => 'unique', 'columns' => ['syukka_date', 'center_id', 'location_cd', 'product_cd', 'origin_id', 'irisuu', 'nyuka_yotei_date', 'nyuka_date'], 'length' => []],
        ],
        '_options' => [
            'engine' => 'InnoDB',
            'collation' => 'utf8_unicode_ci'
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
            'syukka_date' => '2018-09-07',
            'center_id' => 1,
            'location_cd' => 'Lorem',
            'product_cd' => 'Lore',
            'origin_id' => 1,
            'irisuu' => 1,
            'nyuka_yotei_date' => '2018-09-07',
            'nyuka_date' => '2018-09-07',
            'total' => 1,
            'quantity' => 1,
            'dest_location_cd' => 'Lorem',
            'staff_id' => 1,
            'created' => '2018-09-07 13:33:50',
            'modified' => '2018-09-07 13:33:50'
        ],
    ];
}
