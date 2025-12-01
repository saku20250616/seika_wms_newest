<?php
use Migrations\AbstractMigration;

class AddSyukkaShiziRowIdToNyukaYoteiRows extends AbstractMigration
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

        $table->addColumn('syukka_shizi_row_id', 'integer', [
            'null' => true,
            'default' => false,
            'comment' => '市場持帰り指示レコード行ID',
            'after' => 'staff_id',
        ]);
        $table->update();
    }
}
