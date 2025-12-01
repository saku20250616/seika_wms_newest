<?php
use Migrations\AbstractMigration;

class AddNyukaYoteiRowIdToSyukkaShiziRows extends AbstractMigration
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
		$table->addColumn('nyuka_yotei_row_id', 'integer', [
			'comment' => '出荷指示ID',
			'default' => null,
			'null' => true,
			'after' => 'tana_row_id',
		]);
        $table->update();
    }
}
