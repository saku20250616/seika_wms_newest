<?php
use Migrations\AbstractSeed;

/**
 * Staffs seed.
 */
class StaffsSeed extends AbstractSeed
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
                'name' => '管理者',
                'store_id' => '0',
                'staff_kbn' => '1',
                'username' => 'admin',
                'password' => '$2y$10$vicdRiPVpFyfJ0fNX4D/zuoHvGgwUCwFqyeTIt589Y9xldOSlRwNG',
                'disable_flg' => '0',
                'created' => '2017-02-22 02:14:23',
                'modified' => '2017-02-22 02:14:23',
                'deleted' => NULL,
            ],
        ];

        $table = $this->table('m_staffs');
        $table->insert($data)->save();
    }
}
