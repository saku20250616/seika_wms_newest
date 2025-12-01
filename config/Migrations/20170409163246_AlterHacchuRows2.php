<?php
use Migrations\AbstractMigration;

class AlterHacchuRows2 extends AbstractMigration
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
        $table = $this->table('t_hacchu_rows');

        $table->changeColumn('irisuu', 'decimal', [
			'comment' => '入数',
					'default' => '0.00',
					'null' => true,
					'precision' => 4,
					'scale' => 2,
        ]);
        $table->update();
    }
}
