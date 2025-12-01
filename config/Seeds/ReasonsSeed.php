<?php
use Migrations\AbstractSeed;

/**
 * Reasons seed.
 */
class ReasonsSeed extends AbstractSeed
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
                'name' => '返品差異',
                'created' => '2017-07-01 09:54:25',
                'modified' => '2017-07-01 09:54:26',
                'deleted' => NULL,
            ],
            [
                'id' => '2',
                'name' => 'その他',
                'created' => '2017-07-01 09:54:44',
                'modified' => '2017-07-01 09:54:44',
                'deleted' => NULL,
            ],
        ];

        $table = $this->table('m_reasons');
        $table->insert($data)->save();
    }
}
