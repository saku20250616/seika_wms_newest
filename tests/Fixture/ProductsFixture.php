<?php
namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ProductsFixture
 *
 */
class ProductsFixture extends TestFixture
{

    /**
     * Table name
     *
     * @var string
     */
    public $table = 'm_products';

    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'cd' => ['type' => 'string', 'length' => 6, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '商品コード', 'precision' => null, 'fixed' => null],
        'name' => ['type' => 'string', 'length' => 60, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '商品名（漢字）', 'precision' => null, 'fixed' => null],
        'kana' => ['type' => 'string', 'length' => 80, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '商品名（カナ）', 'precision' => null, 'fixed' => null],
        'category_cd' => ['type' => 'string', 'fixed' => true, 'length' => 2, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '部門CD', 'precision' => null],
        'group_cd' => ['type' => 'string', 'length' => 7, 'null' => false, 'default' => '0', 'collate' => 'utf8_general_ci', 'comment' => '商品グループCD', 'precision' => null, 'fixed' => null],
        'class_cd' => ['type' => 'string', 'length' => 2, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '大分類', 'precision' => null, 'fixed' => null],
        'type_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '種類ID', 'precision' => null, 'autoIncrement' => null],
        'kakou_flg' => ['type' => 'boolean', 'length' => null, 'null' => false, 'default' => '0', 'comment' => '加工フラグ', 'precision' => null],
        'genryo_flg' => ['type' => 'boolean', 'length' => null, 'null' => false, 'default' => '0', 'comment' => '原料フラグ', 'precision' => null],
        'disable_flg' => ['type' => 'boolean', 'length' => null, 'null' => false, 'default' => null, 'comment' => '有効／無効', 'precision' => null],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => false, 'default' => null, 'comment' => '作成日時', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => false, 'default' => null, 'comment' => '更新日時', 'precision' => null],
        'deleted' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '削除日時', 'precision' => null],
        'staff_cd' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '担当者CD', 'precision' => null, 'autoIncrement' => null],
        '_indexes' => [
            'category_cd' => ['type' => 'index', 'columns' => ['category_cd'], 'length' => []],
            'group_cd' => ['type' => 'index', 'columns' => ['group_cd'], 'length' => []],
        ],
        '_constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id'], 'length' => []],
            'cd' => ['type' => 'unique', 'columns' => ['cd'], 'length' => []],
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
            'cd' => '211210',
            'name' => 'さつまいも（原料）',
            'kana' => 'ｻﾂﾏｲﾓ ﾊｺ',
            'category_cd' => '02',
            'group_cd' => '274001',
            'class_cd' => '12',
            'type_id' => 1,
            'kakou_flg' => 1,
            'genryo_flg' => 1,
            'disable_flg' => 0,
            'created' => '2018-08-13 17:12:26',
            'modified' => '2018-08-13 17:12:26',
            'deleted' => null,
            'staff_cd' => 1
        ],
    ];
}
