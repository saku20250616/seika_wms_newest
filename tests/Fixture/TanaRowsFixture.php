<?php
namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * TanaRowsFixture
 *
 */
class TanaRowsFixture extends TestFixture
{

    /**
     * Table name
     *
     * @var string
     */
    public $table = 't_tana_rows';

    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'center_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => 'センターID', 'precision' => null, 'autoIncrement' => null],
        'date' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => '1900-01-01', 'comment' => '棚卸日', 'precision' => null],
        'location_cd' => ['type' => 'string', 'length' => 255, 'null' => false, 'default' => '0', 'collate' => 'utf8_general_ci', 'comment' => 'ロケーションCD(倉庫)', 'precision' => null, 'fixed' => null],
        'product_cd' => ['type' => 'string', 'length' => 6, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '商品コード', 'precision' => null, 'fixed' => null],
        'irisuu' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '入数', 'precision' => null, 'autoIncrement' => null],
        'origin_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '産地', 'precision' => null, 'autoIncrement' => null],
        'nyuka_date' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => null, 'comment' => '入荷日', 'precision' => null],
        'vendor_cd' => ['type' => 'string', 'length' => 4, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => 'ベンダーCD', 'precision' => null, 'fixed' => null],
        'stock' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '理論在庫数', 'precision' => null, 'autoIncrement' => null],
        'quantity' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '棚卸数量', 'precision' => null, 'autoIncrement' => null],
        'note' => ['type' => 'string', 'length' => 255, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '備考', 'precision' => null, 'fixed' => null],
        'generated_flg' => ['type' => 'boolean', 'length' => null, 'null' => false, 'default' => '0', 'comment' => '自動生成フラグ', 'precision' => null],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '作成日時', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '更新日時', 'precision' => null],
        'deleted' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '削除日時', 'precision' => null],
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
    public $records = [];

    public function init()
    {
        $date = date('Y-m-d', strtotime('-1 day'));

        $this->records = [
            [
                'id' => 1,
                'center_id' => 1,
                'date' => $date,
                'location_cd' => '1001002',
                'product_cd' => '211210',
                'irisuu' => 1,
                'origin_id' => 1,
                'nyuka_date' => $date,
                'vendor_cd' => '0001',
                'stock' => 0,
                'quantity' => 5,
                'note' => 'Lorem ipsum dolor sit amet',
                'generated_flg' => 0,
                'created' => '2018-08-14 00:47:51',
                'modified' => '2018-08-14 00:47:51',
                'deleted' => '2018-08-14 00:47:51'
            ],
            [
                'id' => 2,
                'center_id' => 1,
                'date' => $date,
                'location_cd' => '1001001',
                'product_cd' => '211210',
                'irisuu' => 1,
                'origin_id' => 1,
                'nyuka_date' => $date,
                'vendor_cd' => '0001',
                'stock' => 0,
                'quantity' => 5,
                'note' => 'Lorem ipsum dolor sit amet',
                'generated_flg' => 0,
                'created' => '2018-08-14 00:47:51',
                'modified' => '2018-08-14 00:47:51',
                'deleted' => '2018-08-14 00:47:51'
            ]
        ];

        parent::init();
    }
}
