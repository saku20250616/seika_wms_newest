<?php
use Migrations\AbstractMigration;

class AlterSyukkaShiziRows2 extends AbstractMigration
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
        $table->changeColumn('from_location_cd', 'string', [
        	'comment' => '出荷元ロケーションCD',
			'default' => null,
			'null' => true,
			'length' => 7,
		]);
        $table->update();
    }
}
