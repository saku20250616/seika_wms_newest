<?php
use Migrations\AbstractMigration;

class AddYokomochiSyukkaShiziRowIdToNyukaYoteiRows extends AbstractMigration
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
        $table->addColumn('yokomochi_syukka_shizi_row_id', 'integer', [
            'default' => null,
            'null' => true,
            'after' => 'syukka_shizi_row_id',
            'comment' => '横持出荷指示ID'
        ]);
        $table->addIndex('yokomochi_syukka_shizi_row_id');
        $table->update();
    }
}
