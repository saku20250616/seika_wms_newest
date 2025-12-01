<?php
namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * VendorsFixture
 *
 */
class VendorsFixture extends TestFixture
{

    /**
     * Table name
     *
     * @var string
     */
    public $table = 'm_vendors';

    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'cd' => ['type' => 'string', 'fixed' => true, 'length' => 4, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '仕入先CD', 'precision' => null],
        'name' => ['type' => 'string', 'length' => 20, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '仕入先名', 'precision' => null, 'fixed' => null],
        'short_name' => ['type' => 'string', 'length' => 10, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => 'ベンダー名略称', 'precision' => null, 'fixed' => null],
        'zip' => ['type' => 'string', 'length' => 10, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '郵便番号', 'precision' => null, 'fixed' => null],
        'address1' => ['type' => 'string', 'length' => 60, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '住所1', 'precision' => null, 'fixed' => null],
        'address2' => ['type' => 'string', 'length' => 60, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '住所2', 'precision' => null, 'fixed' => null],
        'tel' => ['type' => 'string', 'length' => 15, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '電話番号', 'precision' => null, 'fixed' => null],
        'fax' => ['type' => 'string', 'length' => 15, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => 'FAX番号', 'precision' => null, 'fixed' => null],
        'email' => ['type' => 'string', 'length' => 100, 'null' => true, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => 'メールアドレス', 'precision' => null, 'fixed' => null],
        'shiharaisaki_cd' => ['type' => 'string', 'length' => 6, 'null' => false, 'default' => '', 'collate' => 'utf8_general_ci', 'comment' => '支払先コード', 'precision' => null, 'fixed' => null],
        'disable_flg' => ['type' => 'boolean', 'length' => null, 'null' => false, 'default' => null, 'comment' => '有効／無効', 'precision' => null],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => false, 'default' => null, 'comment' => '作成日時', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => false, 'default' => null, 'comment' => '更新日時', 'precision' => null],
        'deleted' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '削除日時', 'precision' => null],
        'general_flg1' => ['type' => 'boolean', 'length' => null, 'null' => false, 'default' => '0', 'comment' => '汎用フラグ1', 'precision' => null],
        'general_flg2' => ['type' => 'boolean', 'length' => null, 'null' => false, 'default' => '0', 'comment' => '汎用フラグ2', 'precision' => null],
        'general_flg3' => ['type' => 'boolean', 'length' => null, 'null' => false, 'default' => '0', 'comment' => '汎用フラグ3', 'precision' => null],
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
            'cd' => '0001',
            'name' => 'ベンダー1',
            'short_name' => 'ベンダー1',
            'zip' => 'Lorem ip',
            'address1' => 'Lorem ipsum dolor sit amet',
            'address2' => 'Lorem ipsum dolor sit amet',
            'tel' => 'Lorem ipsum d',
            'fax' => 'Lorem ipsum d',
            'email' => 'Lorem ipsum dolor sit amet',
            'shiharaisaki_cd' => 'Lore',
            'disable_flg' => 0,
            'created' => '2018-08-13 17:10:51',
            'modified' => '2018-08-13 17:10:51',
            'deleted' => null,
            'general_flg1' => 1,
            'general_flg2' => 0,
            'general_flg3' => 0
        ],
    ];
}
