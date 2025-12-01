<?php
namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * StoreOrdersFixture
 */
class StoreOrdersFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public $table = 't_store_orders';
    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'center_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => 'センターID', 'precision' => null, 'autoIncrement' => null],
        'syukka_date' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => null, 'comment' => '出荷日(持帰日)', 'precision' => null],
        'product_cd' => ['type' => 'string', 'length' => 6, 'null' => false, 'default' => null, 'collate' => 'utf8mb4_general_ci', 'comment' => '商品CD', 'precision' => null, 'fixed' => null],
        'irisuu' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '入数', 'precision' => null, 'autoIncrement' => null],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => false, 'default' => null, 'comment' => '作成日時', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => false, 'default' => null, 'comment' => '更新日時', 'precision' => null],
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
                'center_id' => 1,
                'syukka_date' => '2021-12-09',
                'product_cd' => 'Lore',
                'irisuu' => 1,
                'created' => '2021-12-09 14:23:51',
                'modified' => '2021-12-09 14:23:51',
            ],
        ];
        parent::init();
    }
}
