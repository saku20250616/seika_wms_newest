<?php
use Migrations\AbstractSeed;

/**
 * Deliveries seed.
 */
class DeliveriesSeed extends AbstractSeed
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
                'name' => '1便',
                'disable_flg' => '0',
                'created' => '2017-06-18 00:58:33',
                'modified' => '2017-06-18 00:58:35',
                'deleted' => NULL,
            ],
            [
                'id' => '2',
                'name' => '2便',
                'disable_flg' => '0',
                'created' => '2017-06-18 00:58:47',
                'modified' => '2017-06-18 00:58:48',
                'deleted' => NULL,
            ],
            [
                'id' => '3',
                'name' => '3便',
                'disable_flg' => '0',
                'created' => '2017-06-18 00:58:58',
                'modified' => '2017-06-18 00:58:58',
                'deleted' => NULL,
            ],
            [
                'id' => '4',
                'name' => '4便',
                'disable_flg' => '0',
                'created' => '2017-06-18 00:59:33',
                'modified' => '2017-06-18 00:59:34',
                'deleted' => NULL,
            ],
        ];

        $table = $this->table('m_deliveries');
        $table->insert($data)->save();
    }
}
