<?php
namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * StoreOrderAllocationsFixture
 */
class StoreOrderAllocationsFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public $table = 't_store_order_allocations';
    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'store_order_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '店舗発注データID', 'precision' => null, 'autoIncrement' => null],
        'store_no' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '店舗NO', 'precision' => null, 'autoIncrement' => null],
        'location_cd' => ['type' => 'string', 'length' => 7, 'null' => false, 'default' => '0', 'collate' => 'utf8mb4_general_ci', 'comment' => 'ロケーションCD', 'precision' => null, 'fixed' => null],
        'quantity' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '発注数', 'precision' => null, 'autoIncrement' => null],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '作成日時', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '更新日時', 'precision' => null],
        '_indexes' => [
            'store_order_id' => ['type' => 'index', 'columns' => ['store_order_id'], 'length' => []],
        ],
        '_constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id'], 'length' => []],
        ],
        '_options' => [
            'engine' => 'InnoDB',
            'collation' => 'utf8mb4_general_ci'
        ],
    ];
    // @codingStandardsIgnoreEnd
    /**
     * Init method
     *
     * @return void
     */
    public function init()
    {
        $this->records = [
            [
                'id' => 1,
                'store_order_id' => 1,
                'store_no' => 1,
                'location_cd' => 'Lorem',
                'quantity' => 1,
                'created' => '2021-12-09 14:24:36',
                'modified' => '2021-12-09 14:24:36',
            ],
        ];
        parent::init();
    }
}
