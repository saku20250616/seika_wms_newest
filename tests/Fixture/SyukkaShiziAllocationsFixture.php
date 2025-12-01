<?php
namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * SyukkaShiziAllocationsFixture
 *
 */
class SyukkaShiziAllocationsFixture extends TestFixture
{

    /**
     * Table name
     *
     * @var string
     */
    public $table = 't_syukka_shizi_allocations';

    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'syukka_shizi_row_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '出荷指示ID', 'precision' => null, 'autoIncrement' => null],
        'location_cd' => ['type' => 'string', 'length' => 7, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => 'ロケーションCD', 'precision' => null, 'fixed' => null],
        'quantity' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '数量', 'precision' => null, 'autoIncrement' => null],
        'disable_flg' => ['type' => 'boolean', 'length' => null, 'null' => false, 'default' => null, 'comment' => '無効フラグ', 'precision' => null],
        '_constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id'], 'length' => []],
            'syukka_shizi_row_id' => ['type' => 'unique', 'columns' => ['syukka_shizi_row_id', 'location_cd'], 'length' => []],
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
            'syukka_shizi_row_id' => 1,
            'location_cd' => 'Lorem',
            'quantity' => 1,
            'disable_flg' => 1
        ],
    ];

    public function init()
    {
        $this->records = [
            [
                'id' => 1,
                'syukka_shizi_row_id' => 1,
                'location_cd' => '2001012',
                'quantity' => 1,
                'disable_flg' => 0
            ],
            [
                'id' => 2,
                'syukka_shizi_row_id' => 1,
                'location_cd' => '2001013',
                'quantity' => 2,
                'disable_flg' => 0
            ],
            [
                'id' => 3,
                'syukka_shizi_row_id' => 2,
                'location_cd' => '2001012',
                'quantity' => 1,
                'disable_flg' => 0
            ],
        ];

        parent::init();
    }
}
