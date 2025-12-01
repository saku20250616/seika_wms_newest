<?php
namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * OriginsFixture
 *
 */
class OriginsFixture extends TestFixture
{

    /**
     * Table name
     *
     * @var string
     */
    public $table = 'm_origins';

    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'name' => ['type' => 'string', 'length' => 60, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '産地名', 'precision' => null, 'fixed' => null],
        'origin_area_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => 'エリアID', 'precision' => null, 'autoIncrement' => null],
        'order_no' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '表示順', 'precision' => null, 'autoIncrement' => null],
        'disable_flg' => ['type' => 'boolean', 'length' => null, 'null' => false, 'default' => null, 'comment' => '有効／無効', 'precision' => null],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => false, 'default' => null, 'comment' => '作成日時', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => false, 'default' => null, 'comment' => '更新日時', 'precision' => null],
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
        for($i = 1; $i <= 3; $i++) {
            $this->records[] = [
                'id' => $i,
                'name' => '産地1',
                'origin_area_id' => 1,
                'order_no' => $i,
                'disable_flg' => 0,
                'created' => '2018-08-13 17:29:55',
                'modified' => '2018-08-13 17:29:55',
                'deleted' => null
            ];
        }
        parent::init();
    }
}
