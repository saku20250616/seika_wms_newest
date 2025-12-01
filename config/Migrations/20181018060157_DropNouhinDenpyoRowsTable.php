<?php
use Migrations\AbstractMigration;

class DropNouhinDenpyoRowsTable extends AbstractMigration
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
        $table = $this->table('t_nouhin_denpyo_rows');
        $table->drop();
    }
}
