<?php
namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * HacchuFixture
 *
 */
class HacchuFixture extends TestFixture
{

    /**
     * Table name
     *
     * @var string
     */
    public $table = 't_hacchu';

    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'hacchu_date' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => null, 'comment' => '発注日', 'precision' => null],
        'hacchu_no' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '発注No', 'precision' => null, 'autoIncrement' => null],
        'vendor_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '仕入先ID', 'precision' => null, 'autoIncrement' => null],
        'nyuka_date' => ['type' => 'date', 'length' => null, 'null' => true, 'default' => null, 'comment' => '入荷日', 'precision' => null],
        'staff_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '担当者ID', 'precision' => null, 'autoIncrement' => null],
        'status' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => 'ステータス', 'precision' => null, 'autoIncrement' => null],
        'bikou' => ['type' => 'string', 'length' => 50, 'null' => true, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '備考', 'precision' => null, 'fixed' => null],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '作成日時', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '更新日時', 'precision' => null],
        'deleted' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '削除日時', 'precision' => null],
        '_constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id'], 'length' => []],
            'hacchu_date' => ['type' => 'unique', 'columns' => ['hacchu_date', 'hacchu_no'], 'length' => []],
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
            'hacchu_date' => '2017-01-09',
            'hacchu_no' => 1,
            'vendor_id' => 1,
            'nyuka_date' => '2017-01-09',
            'staff_id' => 1,
            'status' => 1,
            'bikou' => 'Lorem ipsum dolor sit amet',
            'created' => '2017-01-09 14:12:45',
            'modified' => '2017-01-09 14:12:45',
            'deleted' => '2017-01-09 14:12:45'
        ],
    ];
}
