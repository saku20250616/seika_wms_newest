<?php
namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * WorkLogsFixture
 *
 */
class WorkLogsFixture extends TestFixture
{

    /**
     * Table name
     *
     * @var string
     */
    public $table = 't_work_logs';

    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'work_date' => ['type' => 'datetime', 'length' => null, 'null' => false, 'default' => '0000-00-00 00:00:00', 'comment' => '作業日時', 'precision' => null],
        'process_type' => ['type' => 'string', 'length' => 100, 'null' => false, 'default' => '0', 'collate' => 'latin1_swedish_ci', 'comment' => '処理種別', 'precision' => null, 'fixed' => null],
        'staff_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '作業者ID', 'precision' => null, 'autoIncrement' => null],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '作成日時', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '更新日時', 'precision' => null],
        '_indexes' => [
            'work_date' => ['type' => 'index', 'columns' => ['work_date', 'process_type'], 'length' => []],
        ],
        '_constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id'], 'length' => []],
        ],
        '_options' => [
            'engine' => 'InnoDB',
            'collation' => 'latin1_swedish_ci'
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
            'work_date' => '2018-07-09 09:48:29',
            'process_type' => 'Lorem ipsum dolor sit amet',
            'staff_id' => 1,
            'created' => '2018-07-09 09:48:29',
            'modified' => '2018-07-09 09:48:29'
        ],
    ];
}
