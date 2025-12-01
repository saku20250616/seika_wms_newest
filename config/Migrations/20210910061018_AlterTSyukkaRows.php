<?php
use Migrations\AbstractMigration;

class AlterTSyukkaRows extends AbstractMigration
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
        $table = $this->table('t_syukka_rows');
        $table->addIndex(['center_id', 'syukka_date'], ['name' => 'syukka_rows_idx1']);
        $table->addIndex('syukka_shizi_row_id', ['name' => 'syukka_shizi_row_id_index']);
        $table->update();
    }
}
