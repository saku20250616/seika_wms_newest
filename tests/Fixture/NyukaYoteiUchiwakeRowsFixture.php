<?php
namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * NyukaYoteiUchiwakeRowsFixture
 *
 */
class NyukaYoteiUchiwakeRowsFixture extends TestFixture
{

    /**
     * Table name
     *
     * @var string
     */
    public $table = 't_nyuka_yotei_uchiwake_rows';

    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'nyuka_yotei_row_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '入荷予定行ID', 'precision' => null, 'autoIncrement' => null],
        'grade' => ['type' => 'string', 'length' => 20, 'null' => false, 'default' => '0', 'collate' => 'utf8_general_ci', 'comment' => '等級', 'precision' => null, 'fixed' => null],
        'size' => ['type' => 'string', 'length' => 20, 'null' => false, 'default' => '0', 'collate' => 'utf8_general_ci', 'comment' => 'サイズ', 'precision' => null, 'fixed' => null],
        'quantity' => ['type' => 'decimal', 'length' => 10, 'precision' => 0, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '数量'],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '作成日時', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '更新日時', 'precision' => null],
        'deleted' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '削除日時', 'precision' => null],
        '_indexes' => [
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
            'nyuka_yotei_row_id' => 1,
            'grade' => 'Lorem ipsum dolor ',
            'size' => 'Lorem ipsum dolor ',
            'quantity' => 1.5,
            'created' => '2017-10-04 13:46:03',
            'modified' => '2017-10-04 13:46:03',
            'deleted' => '2017-10-04 13:46:03'
        ],
    ];
}
