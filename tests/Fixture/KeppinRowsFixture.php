<?php
namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * KeppinRowsFixture
 *
 */
class KeppinRowsFixture extends TestFixture
{

    /**
     * Table name
     *
     * @var string
     */
    public $table = 't_keppin_rows';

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
        'syukka_date' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => '0000-00-00', 'comment' => '出荷日', 'precision' => null],
        'irisuu' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '入数', 'precision' => null, 'autoIncrement' => null],
        'order_quantity' => ['type' => 'integer', 'length' => 6, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '発注計', 'precision' => null, 'autoIncrement' => null],
        'shortage_quantity' => ['type' => 'integer', 'length' => 6, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '不足数量', 'precision' => null, 'autoIncrement' => null],
        'origin_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '産地ID', 'precision' => null, 'autoIncrement' => null],
        'furiwake_row_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '振分レコード', 'precision' => null, 'autoIncrement' => null],
        'processed' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '処理日時', 'precision' => null],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '作成日時', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '更新日時', 'precision' => null],
        'deleted' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '削除日時', 'precision' => null],
        '_indexes' => [
            'syukka_date' => ['type' => 'index', 'columns' => ['syukka_date', 'center_id'], 'length' => []],
            'furiwake_row_id' => ['type' => 'index', 'columns' => ['furiwake_row_id'], 'length' => []],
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
            'syukka_date' => '2017-10-14',
            'irisuu' => 1,
            'order_quantity' => 1,
            'shortage_quantity' => 1,
            'origin_id' => 1,
            'furiwake_row_id' => 1,
            'processed' => '2017-10-14 01:55:28',
            'created' => '2017-10-14 01:55:28',
            'modified' => '2017-10-14 01:55:28',
            'deleted' => '2017-10-14 01:55:28'
        ],
    ];
}
