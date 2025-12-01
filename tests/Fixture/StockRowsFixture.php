<?php
namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * StockRowsFixture
 *
 */
class StockRowsFixture extends TestFixture
{

    /**
     * Table name
     *
     * @var string
     */
    public $table = 't_stock_rows';

    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'date' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => null, 'comment' => '在庫日', 'precision' => null],
        'center_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => 'センターID', 'precision' => null, 'autoIncrement' => null],
        'location_cd' => ['type' => 'string', 'length' => 7, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '倉庫CD', 'precision' => null, 'fixed' => null],
        'nyuka_date' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => null, 'comment' => '入荷日', 'precision' => null],
        'vendor_cd' => ['type' => 'string', 'length' => 4, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => 'ベンダーCD', 'precision' => null, 'fixed' => null],
        'product_cd' => ['type' => 'string', 'length' => 6, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '商品CD', 'precision' => null, 'fixed' => null],
        'origin_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '産地ID', 'precision' => null, 'autoIncrement' => null],
        'irisuu' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '入数', 'precision' => null, 'autoIncrement' => null],
        'theory_stock' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '理論在庫数', 'precision' => null, 'autoIncrement' => null],
        'actualy_stock' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '実在庫数', 'precision' => null, 'autoIncrement' => null],
        'reason_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '訂正理由ID', 'precision' => null, 'autoIncrement' => null],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '作成日時', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '更新日時', 'precision' => null],
        'deleted' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '削除日時', 'precision' => null],
        '_indexes' => [
            'date' => ['type' => 'index', 'columns' => ['date', 'center_id', 'location_cd', 'vendor_cd', 'nyuka_date', 'product_cd', 'origin_id', 'irisuu'], 'length' => []],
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
            'date' => '2017-07-01',
            'center_id' => 1,
            'location_cd' => 'Lorem',
            'nyuka_date' => '2017-07-01',
            'vendor_cd' => 'Lo',
            'product_cd' => 'Lore',
            'origin_id' => 1,
            'irisuu' => 1,
            'theory_stock' => 1,
            'actualy_stock' => 1,
            'reason_id' => 1,
            'created' => '2017-07-01 22:16:53',
            'modified' => '2017-07-01 22:16:53',
            'deleted' => '2017-07-01 22:16:53'
        ],
    ];
}
