<?php
use Migrations\AbstractSeed;

/**
 * Categories seed.
 */
class CategoriesSeed extends AbstractSeed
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
                'cd' => '01',
                'name' => '部門01',
//                'order_no' => '1',
                'disable_flg' => '0',
                'created' => '2017-01-18 13:16:27',
                'modified' => '2017-01-18 13:16:36',
                'deleted' => NULL,
            ],
            [
                'id' => '2',
                'cd' => '02',
                'name' => '部門02',
//                'order_no' => '2',
                'disable_flg' => '0',
                'created' => '2017-01-18 13:16:33',
                'modified' => '2017-01-18 13:16:38',
                'deleted' => NULL,
            ],
        ];

        $table = $this->table('m_categories');
        $table->insert($data)->save();
    }
}
