<?php
use Migrations\AbstractSeed;

/**
 * HacchuLacks seed.
 */
class HacchuLacksSeed extends AbstractSeed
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
                'hacchu_date' => '2017-03-24',
                'store_cd' => '12',
                'cd' => '110512',
                'product_name' => '柿巻　１パック',
                'category_id' => '2',
                'group_id' => '1',
                'hacchu_suu' => '12',
                'zaiko_suu' => '13',
                'kabusoku_suu' => '14',
                'created' => '2017-03-14 00:00:00',
                'modified' => '2017-03-14 00:00:00',
                'deleted' => NULL,
            ],
        ];

        $table = $this->table('t_hacchu_lacks');
        $table->insert($data)->save();
    }
}
