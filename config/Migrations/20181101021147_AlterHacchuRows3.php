<?php
use Migrations\AbstractMigration;

class AlterHacchuRows3 extends AbstractMigration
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
        $table->changeColumn('origin_id', 'integer', [
            'null' => false,
            'default' => '0',
            'comment' => '産地ID'
        ]);
        $table->update();
    }
}
