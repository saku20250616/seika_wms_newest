<?php
use Migrations\AbstractMigration;

class AlterTanaRows extends AbstractMigration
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
        $table->changeColumn('tana_id', 'integer', [
        	'comment' => '棚卸ID',
        	'default' => null,
			'null' => true,
		]);
        $table->update();
    }
}
