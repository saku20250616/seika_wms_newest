<?php
namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * HacchuMeisaiFixture
 *
 */
class HacchuMeisaiFixture extends TestFixture
{

    /**
     * Table name
     *
     * @var string
     */
    public $table = 't_hacchu_meisai';

    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'hacchu_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '発注ID', 'precision' => null, 'autoIncrement' => null],
        'hacchu_date' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => null, 'comment' => '発注日', 'precision' => null],
        'hacchu_no' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '発注No', 'precision' => null, 'autoIncrement' => null],
        'meisai_no' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '明細No', 'precision' => null, 'autoIncrement' => null],
        'center_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => 'センタID', 'precision' => null, 'autoIncrement' => null],
        'product_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '商品ID', 'precision' => null, 'autoIncrement' => null],
        'origin_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '産地ID', 'precision' => null, 'autoIncrement' => null],
        'quantity' => ['type' => 'decimal', 'length' => 4, 'precision' => 2, 'unsigned' => false, 'null' => false, 'default' => '0.00', 'comment' => '入数'],
        'quantity_unit' => ['type' => 'string', 'length' => 10, 'null' => true, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '入数単位', 'precision' => null, 'fixed' => null],
        'genryo_bun' => ['type' => 'boolean', 'length' => null, 'null' => false, 'default' => '0', 'comment' => '原料分', 'precision' => null],
        'bin_shitei' => ['type' => 'boolean', 'length' => null, 'null' => false, 'default' => '0', 'comment' => '便指定', 'precision' => null],
        'hacchu_suryou' => ['type' => 'decimal', 'length' => 6, 'precision' => 2, 'unsigned' => false, 'null' => false, 'default' => '0.00', 'comment' => '発注数量'],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '作成日時', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '更新日時', 'precision' => null],
        'deleted' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '削除日時', 'precision' => null],
        '_constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id'], 'length' => []],
            'hacchu_date' => ['type' => 'unique', 'columns' => ['hacchu_date', 'hacchu_no', 'meisai_no'], 'length' => []],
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
            'hacchu_id' => 1,
            'hacchu_date' => '2017-01-09',
            'hacchu_no' => 1,
            'meisai_no' => 1,
            'center_id' => 1,
            'product_id' => 1,
            'origin_id' => 1,
            'quantity' => 1.5,
            'quantity_unit' => 'Lorem ip',
            'genryo_bun' => 1,
            'bin_shitei' => 1,
            'hacchu_suryou' => 1.5,
            'created' => '2017-01-09 14:14:06',
            'modified' => '2017-01-09 14:14:06',
            'deleted' => '2017-01-09 14:14:06'
        ],
    ];
}
