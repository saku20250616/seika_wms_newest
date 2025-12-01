<?php
use Migrations\AbstractMigration;

class AlterSyukkaShiziRows extends AbstractMigration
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
		$table->changeColumn('origin_id','integer', [
			'default' => null,
			'null' => false,
			'comment' => '産地ID'
		]);
		$table->renameColumn('location_from_cd', 'from_location_cd');
        $table->update();
    }
}
