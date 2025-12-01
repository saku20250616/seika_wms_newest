<?php
use Migrations\AbstractMigration;

class AddArrivedFlgToNyukaYoteiRows extends AbstractMigration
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
        $table->addColumn('arrived_flg', 'boolean', [
        	'comment' => '入荷済みフラグ',
			'default' => false,
			'null' => false,
			'after' => 'staff_id'
		]);
        $table->update();
    }
}
