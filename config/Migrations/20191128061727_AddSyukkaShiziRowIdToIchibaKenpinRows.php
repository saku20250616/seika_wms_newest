<?php
use Migrations\AbstractMigration;

class AddSyukkaShiziRowIdToIchibaKenpinRows extends AbstractMigration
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
        $table = $this->table('t_ichiba_kenpin_rows');
        $table->addColumn('syukka_shizi_row_id', 'integer', [
            'comment' => '出荷指示ID',
            'null' => true,
            'default' => null,
            'after' => 'checked_flg'
        ]);
        $table->addIndex('syukka_shizi_row_id', ['unique' => true]);
        $table->update();
    }
}
