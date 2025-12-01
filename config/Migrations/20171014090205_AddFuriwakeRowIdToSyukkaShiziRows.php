<?php

use Migrations\AbstractMigration;

class AddFuriwakeRowIdToSyukkaShiziRows extends AbstractMigration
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
		$table
			->addColumn('furiwake_row_id', 'integer', [
				'comment' => '振分指示ID',
				'default' => null,
				'null' => true,
				'after' => 'collect_flg',
			])
			->addIndex(['furiwake_row_id']);
		$table->update();
	}
}
