<?php
namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * KaitsukeAssociationsFixture
 *
 */
class KaitsukeAssociationsFixture extends TestFixture
{

    /**
     * Table name
     *
     * @var string
     */
    public $table = 't_kaitsuke_associations';

    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'keppin_row_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '欠品行ID', 'precision' => null, 'autoIncrement' => null],
        'hacchu_row_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '発注行ID', 'precision' => null, 'autoIncrement' => null],
        'nyuka_yotei_row_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '入荷予定行ID', 'precision' => null, 'autoIncrement' => null],
        'syukka_shizi_row_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '出荷指示行ID', 'precision' => null, 'autoIncrement' => null],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => false, 'default' => null, 'comment' => '作成日時', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => false, 'default' => null, 'comment' => '更新日時', 'precision' => null],
        '_indexes' => [
            'hacchu_row_id' => ['type' => 'index', 'columns' => ['hacchu_row_id'], 'length' => []],
            'nyuka_yotei_row_id' => ['type' => 'index', 'columns' => ['nyuka_yotei_row_id'], 'length' => []],
            'syukka_shizi_row_id' => ['type' => 'index', 'columns' => ['syukka_shizi_row_id'], 'length' => []],
        ],
        '_constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id'], 'length' => []],
            'keppin_row_id' => ['type' => 'unique', 'columns' => ['keppin_row_id'], 'length' => []],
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
            'keppin_row_id' => 1,
            'hacchu_row_id' => 1,
            'nyuka_yotei_row_id' => 1,
            'syukka_shizi_row_id' => 1,
            'created' => '2018-09-19 09:27:00',
            'modified' => '2018-09-19 09:27:00'
        ],
    ];
}
