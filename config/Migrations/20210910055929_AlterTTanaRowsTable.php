<?php
use Migrations\AbstractMigration;

class AlterTTanaRowsTable extends AbstractMigration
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
        $table = $this->table('t_tana_rows');
        $table->addIndex(['center_id', 'location_cd', 'date'], ['name' => 'tana_rows_idx1']);
        $table->update();
    }
}
