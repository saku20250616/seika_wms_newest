<?php
namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * IdouRowsFixture
 *
 */
class IdouRowsFixture extends TestFixture
{

    /**
     * Table name
     *
     * @var string
     */
    public $table = 't_idou_rows';

    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'date' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => null, 'comment' => '移動日', 'precision' => null],
        'from_center_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => 'センターID', 'precision' => null, 'autoIncrement' => null],
        'from_location_cd' => ['type' => 'string', 'length' => 7, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '倉庫CD', 'precision' => null, 'fixed' => null],
        'to_center_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => 'センターID', 'precision' => null, 'autoIncrement' => null],
        'to_location_cd' => ['type' => 'string', 'length' => 7, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '倉庫CD', 'precision' => null, 'fixed' => null],
        'nyuka_date' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => null, 'comment' => '入荷日', 'precision' => null],
        'vendor_cd' => ['type' => 'string', 'length' => 4, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => 'ベンダーCD', 'precision' => null, 'fixed' => null],
        'product_cd' => ['type' => 'string', 'length' => 6, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '商品CD', 'precision' => null, 'fixed' => null],
        'origin_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '産地ID', 'precision' => null, 'autoIncrement' => null],
        'irisuu' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '入数', 'precision' => null, 'autoIncrement' => null],
        'stock' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '在庫数', 'precision' => null, 'autoIncrement' => null],
        'syukka_date' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => null, 'comment' => '出荷日', 'precision' => null],
        'quantity' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '出荷数', 'precision' => null, 'autoIncrement' => null],
        'ukeire_date' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => null, 'comment' => '受入日', 'precision' => null],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '作成日時', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '更新日時', 'precision' => null],
        'deleted' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '削除日時', 'precision' => null],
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
            'date' => '2017-07-02',
            'from_center_id' => 1,
            'from_location_cd' => 'Lorem',
            'to_center_id' => 1,
            'to_location_cd' => 'Lorem',
            'nyuka_date' => '2017-07-02',
            'vendor_cd' => 'Lo',
            'product_cd' => 'Lore',
            'origin_id' => 1,
            'irisuu' => 1,
            'stock' => 1,
            'syukka_date' => '2017-07-02',
            'quantity' => 1,
            'ukeire_date' => '2017-07-02',
            'created' => '2017-07-02 16:49:59',
            'modified' => '2017-07-02 16:49:59',
            'deleted' => '2017-07-02 16:49:59'
        ],
    ];
}
