<?php
use Migrations\AbstractMigration;

class AddTanaRowIdToSyukkaShiziRows extends AbstractMigration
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
        $table->addColumn('tana_row_id', 'integer', [
        	'comment' => '棚卸行ID',
			'default' => null,
			'null' => true,
			'after' => 'furiwake_row_id',
		]);
        $table->update();
    }
}
