<?php
use Migrations\AbstractMigration;

class AddTanzakuNumToNyukaRows extends AbstractMigration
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
        $table = $this->table('t_nyuka_rows');
        $table->addColumn('tanzaku_num', 'integer', [
            'comment' => '短冊印刷数',
            'default' => false,
            'null' => true,
            'after' => 'note',
        ]);
        $table->update();
    }
}
