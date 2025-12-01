<?php
namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * FuriwakeRowsFixture
 *
 */
class FuriwakeRowsFixture extends TestFixture
{

    /**
     * Table name
     *
     * @var string
     */
    public $table = 't_furiwake_rows';

    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'center_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => 'センターID', 'precision' => null, 'autoIncrement' => null],
        'delivery_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '配送便ID', 'precision' => null, 'autoIncrement' => null],
        'product_cd' => ['type' => 'string', 'length' => 6, 'null' => false, 'default' => '0', 'collate' => 'utf8_general_ci', 'comment' => '商品コード', 'precision' => null, 'fixed' => null],
        'staff_cd' => ['type' => 'integer', 'length' => 6, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '担当コード', 'precision' => null, 'autoIncrement' => null],
        'kakou_kbn' => ['type' => 'integer', 'length' => 4, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '加工区分', 'precision' => null, 'autoIncrement' => null],
        'syukka_cd' => ['type' => 'string', 'length' => 2, 'null' => false, 'default' => '0', 'collate' => 'utf8_general_ci', 'comment' => '出荷コード', 'precision' => null, 'fixed' => null],
        'syukka_date' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => '0000-00-00', 'comment' => '出荷日', 'precision' => null],
        'irisuu' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => '0000-00-00', 'comment' => '入数', 'precision' => null],
        'irisuu_unit' => ['type' => 'string', 'length' => 2, 'null' => false, 'default' => '0', 'collate' => 'utf8_general_ci', 'comment' => '入数単位', 'precision' => null, 'fixed' => null],
        'stock_quantity' => ['type' => 'integer', 'length' => 6, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '在庫計', 'precision' => null, 'autoIncrement' => null],
        'order_quantity' => ['type' => 'integer', 'length' => 6, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '発注計', 'precision' => null, 'autoIncrement' => null],
        'origin_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '産地ID', 'precision' => null, 'autoIncrement' => null],
        'origin_name' => ['type' => 'string', 'length' => 50, 'null' => false, 'default' => '0', 'collate' => 'utf8_general_ci', 'comment' => '産地名', 'precision' => null, 'fixed' => null],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '作成日時', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '更新日時', 'precision' => null],
        'deleted' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '削除日時', 'precision' => null],
        '_indexes' => [
            'syukka_date' => ['type' => 'index', 'columns' => ['syukka_date', 'center_id'], 'length' => []],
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
            'center_id' => 1,
            'delivery_id' => 1,
            'product_cd' => 'Lore',
            'staff_cd' => 1,
            'kakou_kbn' => 1,
            'syukka_cd' => '',
            'syukka_date' => '2017-09-13',
            'irisuu' => '2017-09-13',
            'irisuu_unit' => '',
            'stock_quantity' => 1,
            'order_quantity' => 1,
            'origin_id' => 1,
            'origin_name' => 'Lorem ipsum dolor sit amet',
            'created' => '2017-09-13 13:07:03',
            'modified' => '2017-09-13 13:07:03',
            'deleted' => '2017-09-13 13:07:03'
        ],
    ];
}
