<?php
use Migrations\AbstractMigration;

class AddStaffIdToNyukaYoteiRows extends AbstractMigration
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
        $table->addColumn('staff_id', 'integer', [
            'comment' => '担当者ID',
            'default' => false,
            'null' => false,
            'after' => 'note',
        ]);
        $table->update();
    }
}
