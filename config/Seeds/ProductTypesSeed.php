<?php
use Migrations\AbstractSeed;

/**
 * ProductTypes seed.
 */
class ProductTypesSeed extends AbstractSeed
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
                'name' => '野菜',
                'created' => '2017-07-11 10:58:14',
                'modified' => '2017-07-11 10:58:15',
            ],
            [
                'id' => '2',
                'name' => '果物',
                'created' => '2017-07-11 10:58:17',
                'modified' => '2017-07-11 10:58:18',
            ],
        ];

        $table = $this->table('m_product_types');
        $table->insert($data)->save();
    }
}
