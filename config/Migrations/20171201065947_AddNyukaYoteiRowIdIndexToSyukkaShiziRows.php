<?php
use Migrations\AbstractMigration;

class AddNyukaYoteiRowIdIndexToSyukkaShiziRows extends AbstractMigration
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
        $table = $this->table('t_syukka_shizi_rows');
        $table->addIndex('nyuka_yotei_row_id');
        $table->update();
    }
}
