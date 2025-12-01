<?php
namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * NyukaYoteiFixture
 *
 */
class NyukaYoteiFixture extends TestFixture
{

    /**
     * Table name
     *
     * @var string
     */
    public $table = 't_nyuka_yotei';

    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'staff_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '担当者ID', 'precision' => null, 'autoIncrement' => null],
        'vendor_cd' => ['type' => 'string', 'length' => 4, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => 'ベンダーCD', 'precision' => null, 'fixed' => null],
        'hacchu_date' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => null, 'comment' => '発注日', 'precision' => null],
        'seq_no' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '採番', 'precision' => null, 'autoIncrement' => null],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '作成日時', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '更新日時', 'precision' => null],
        'deleted' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '削除日時', 'precision' => null],
        '_constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id'], 'length' => []],
            'vendor_cd' => ['type' => 'unique', 'columns' => ['vendor_cd', 'hacchu_date', 'seq_no'], 'length' => []],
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
            'staff_id' => 1,
            'vendor_cd' => 'Lo',
            'hacchu_date' => '2017-03-13',
            'seq_no' => 1,
            'created' => '2017-03-13 00:43:06',
            'modified' => '2017-03-13 00:43:06',
            'deleted' => '2017-03-13 00:43:06'
        ],
    ];
}
