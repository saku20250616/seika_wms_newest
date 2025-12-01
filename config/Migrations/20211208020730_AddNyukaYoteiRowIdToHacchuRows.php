<?php
use Migrations\AbstractMigration;

class AddNyukaYoteiRowIdToHacchuRows extends AbstractMigration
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
        $table->addColumn('nyuka_yotei_row_id', 'integer', [
            'default' => null,
            'null' => true,
            'after' => 'commit_flg',
            'comment' => '入荷予定レコードID'
        ]);
        $table->update();
    }
}
