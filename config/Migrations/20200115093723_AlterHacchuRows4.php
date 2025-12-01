<?php
use Migrations\AbstractMigration;

class AlterHacchuRows4 extends AbstractMigration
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
        $table->changeColumn('irisuu', 'integer', [
            'default' => 0,
            'null' => true,
            'comment' => '入数'
        ]);
        $table->update();
    }
}
