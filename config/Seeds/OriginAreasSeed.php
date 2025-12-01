<?php
use Migrations\AbstractSeed;

/**
 * OriginAreas seed.
 */
class OriginAreasSeed extends AbstractSeed
{
    /**
     * Run Method.
     *
     * Write your database seeder using this method.
     *
     * More information on writing seeds is available here:
     * http://docs.phinx.org/en/latest/seeding.html
     *
     * @return void
     */
    public function run()
    {
        $data = [
            [
                'id' => '1',
                'name' => '北海道',
                'ja_flg' => '1',
                'order_no' => '1',
                'created' => '2017-04-17 18:12:41',
                'modified' => '2017-04-17 18:12:43',
                'deleted' => NULL,
            ],
            [
                'id' => '2',
                'name' => '東北',
                'ja_flg' => '1',
                'order_no' => '2',
                'created' => '2017-04-17 18:13:00',
                'modified' => '2017-04-17 18:13:00',
                'deleted' => NULL,
            ],
            [
                'id' => '3',
                'name' => '関東',
                'ja_flg' => '1',
                'order_no' => '3',
                'created' => '2017-04-17 18:13:17',
                'modified' => '2017-04-17 18:13:18',
                'deleted' => NULL,
            ],
            [
                'id' => '4',
                'name' => '甲信越',
                'ja_flg' => '1',
                'order_no' => '4',
                'created' => '2017-04-17 18:13:33',
                'modified' => '2017-04-17 18:13:34',
                'deleted' => NULL,
            ],
            [
                'id' => '5',
                'name' => '北陸',
                'ja_flg' => '1',
                'order_no' => '5',
                'created' => '2017-04-17 18:13:51',
                'modified' => '2017-04-17 18:13:51',
                'deleted' => NULL,
            ],
            [
                'id' => '6',
                'name' => '東海',
                'ja_flg' => '1',
                'order_no' => '6',
                'created' => '2017-04-17 18:14:12',
                'modified' => '2017-04-17 18:14:13',
                'deleted' => NULL,
            ],
            [
                'id' => '7',
                'name' => '近畿',
                'ja_flg' => '1',
                'order_no' => '7',
                'created' => '2017-04-17 18:14:23',
                'modified' => '2017-04-17 18:14:24',
                'deleted' => NULL,
            ],
            [
                'id' => '8',
                'name' => '中国・四国',
                'ja_flg' => '1',
                'order_no' => '8',
                'created' => '2017-04-17 18:14:55',
                'modified' => '2017-04-17 18:14:55',
                'deleted' => NULL,
            ],
            [
                'id' => '9',
                'name' => '九州・沖縄',
                'ja_flg' => '1',
                'order_no' => '9',
                'created' => '2017-04-17 18:15:11',
                'modified' => '2017-04-17 18:15:12',
                'deleted' => NULL,
            ],
            [
                'id' => '10',
                'name' => 'アジア',
                'ja_flg' => '0',
                'order_no' => '10',
                'created' => '2017-04-17 18:18:53',
                'modified' => '2017-04-17 18:18:54',
                'deleted' => NULL,
            ],
            [
                'id' => '11',
                'name' => '大洋州',
                'ja_flg' => '0',
                'order_no' => '11',
                'created' => '2017-04-17 18:19:13',
                'modified' => '2017-04-17 18:19:14',
                'deleted' => NULL,
            ],
            [
                'id' => '12',
                'name' => '北米',
                'ja_flg' => '0',
                'order_no' => '12',
                'created' => '2017-04-17 18:19:37',
                'modified' => '2017-04-17 18:19:37',
                'deleted' => NULL,
            ],
            [
                'id' => '13',
                'name' => '中南米',
                'ja_flg' => '0',
                'order_no' => '13',
                'created' => '2017-04-17 18:19:56',
                'modified' => '2017-04-17 18:19:57',
                'deleted' => NULL,
            ],
            [
                'id' => '14',
                'name' => '欧州',
                'ja_flg' => '0',
                'order_no' => '14',
                'created' => '2017-04-17 18:20:08',
                'modified' => '2017-04-17 18:20:09',
                'deleted' => NULL,
            ],
            [
                'id' => '15',
                'name' => '中東',
                'ja_flg' => '0',
                'order_no' => '15',
                'created' => '2017-04-17 18:20:28',
                'modified' => '2017-04-17 18:20:29',
                'deleted' => NULL,
            ],
            [
                'id' => '16',
                'name' => 'アフリカ',
                'ja_flg' => '0',
                'order_no' => '16',
                'created' => '2017-04-17 18:20:45',
                'modified' => '2017-04-17 18:20:46',
                'deleted' => NULL,
            ],
        ];

        $table = $this->table('m_origin_areas');
        $table->insert($data)->save();
    }
}
