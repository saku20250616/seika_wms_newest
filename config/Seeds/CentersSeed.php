<?php
use Migrations\AbstractSeed;

/**
 * Centers seed.
 */
class CentersSeed extends AbstractSeed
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
                'id' =>341,
                'name' => '広島センター',
                'order_no' => 2,
                'disable_flg' => 0,
            ],
            [
                'id' => 401,
                'name' => '福岡センター',
                'order_no' => 1,
                'disable_flg' => 0
            ]
        ];

        $table = $this->table('m_centers');
        $table->insert($data)->save();
    }
}
