<?php
use Migrations\AbstractMigration;

class AddFromLocationCdToFuriwakeRows extends AbstractMigration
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
        $table->addColumn('from_location_cd', 'string', [
        	'length' => 20,
			'comment' => '出荷元CD',
			'default' => false,
			'null' => false,
			'after' => 'origin_name'
		]);
        $table->update();
    }
}
