<?php
use Migrations\AbstractMigration;

class AlterTNyukaYoteiRows extends AbstractMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * http://docs.phinx.org/en/latest/migrations.html#the-change-method
     * @return void
     */
    public function change()
    {
        $table = $this->table('t_nyuka_yotei_rows');
        $table->addIndex(['center_id', 'nyuka_yotei_date', 'location_cd'], ['name' => 'nyuka_yotei_rows_idx1']);
        $table->update();
    }
}
