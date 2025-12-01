<?php
use Migrations\AbstractMigration;

class AlterNyukaYoteiRows3 extends AbstractMigration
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
        $table = $this->table('t_nyuka_yotei_rows');
        $table->changeColumn('irisuu', 'integer', [
        	'comment' => '入数',
			'null' => true,
			'default' => false,
		]);
        $table->update();
    }
}
