<?php
use Migrations\AbstractMigration;

class AlterFuriwakeRows extends AbstractMigration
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
        $table = $this->table('t_furiwake_rows');
        $table->renameColumn('shipping_cd', 'syukka_cd');
        $table->update();
    }
}
