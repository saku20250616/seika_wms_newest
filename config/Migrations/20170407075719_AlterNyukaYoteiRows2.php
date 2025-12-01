<?php
use Migrations\AbstractMigration;

class AlterNyukaYoteiRows2 extends AbstractMigration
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

        $table->changeColumn('nyuka_yotei_date', 'date', [
            'default' => null,
            'comment' => '入荷予定日',
            'null' => true
        ]);

        $table->update();
    }
}
