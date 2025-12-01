<?php
namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * NyukaRowsFixture
 *
 */
class NyukaRowsFixture extends TestFixture
{

    /**
     * Table name
     *
     * @var string
     */
    public $table = 't_nyuka_rows';

    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'nyuka_date' => ['type' => 'date', 'length' => null, 'null' => true, 'default' => null, 'comment' => '入荷日', 'precision' => null],
        'vendor_cd' => ['type' => 'string', 'length' => 4, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => 'ベンダーCD', 'precision' => null, 'fixed' => null],
        'hacchu_date' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => null, 'comment' => '発注日', 'precision' => null],
        'seq_no' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '採番', 'precision' => null, 'autoIncrement' => null],
        'row_no' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '入荷行No', 'precision' => null, 'autoIncrement' => null],
        'center_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => 'センターID', 'precision' => null, 'autoIncrement' => null],
        'product_cd' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '商品CD', 'precision' => null, 'autoIncrement' => null],
        'origin_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => '0', 'comment' => '産地ID', 'precision' => null, 'autoIncrement' => null],
        'org_origin_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '変更前産地ID', 'precision' => null, 'autoIncrement' => null],
        'irisuu' => ['type' => 'decimal', 'length' => 4, 'precision' => 2, 'unsigned' => false, 'null' => true, 'default' => '0.00', 'comment' => '入数'],
        'org_irisuu' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '変更前入数', 'precision' => null, 'autoIncrement' => null],
        'genryo_flg' => ['type' => 'boolean', 'length' => null, 'null' => false, 'default' => '0', 'comment' => '原料分', 'precision' => null],
        'binshitei_flg' => ['type' => 'boolean', 'length' => null, 'null' => false, 'default' => '0', 'comment' => '便指定', 'precision' => null],
        'quantity' => ['type' => 'decimal', 'length' => 6, 'precision' => 2, 'unsigned' => false, 'null' => false, 'default' => '0.00', 'comment' => '入荷予定数量'],
        'note' => ['type' => 'string', 'length' => 255, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '備考コメント', 'precision' => null, 'fixed' => null],
        'nyuka_yotei_row_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '入荷予定行ID', 'precision' => null, 'autoIncrement' => null],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '作成日時', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '更新日時', 'precision' => null],
        'deleted' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '削除日時', 'precision' => null],
        '_indexes' => [
            'vendor_cd' => ['type' => 'index', 'columns' => ['vendor_cd', 'hacchu_date', 'seq_no'], 'length' => []],
            'nyuka_date' => ['type' => 'index', 'columns' => ['nyuka_date'], 'length' => []],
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
    public $records = [
        [
            'id' => 1,
            'nyuka_date' => '2017-06-28',
            'vendor_cd' => 'Lo',
            'hacchu_date' => '2017-06-28',
            'seq_no' => 1,
            'row_no' => 1,
            'center_id' => 1,
            'product_cd' => 1,
            'origin_id' => 1,
            'org_origin_id' => 1,
            'irisuu' => 1.5,
            'org_irisuu' => 1,
            'genryo_flg' => 1,
            'binshitei_flg' => 1,
            'quantity' => 1.5,
            'note' => 'Lorem ipsum dolor sit amet',
            'nyuka_yotei_row_id' => 1,
            'created' => '2017-06-28 15:22:27',
            'modified' => '2017-06-28 15:22:27',
            'deleted' => '2017-06-28 15:22:27'
        ],
    ];
}
