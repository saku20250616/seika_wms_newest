<?php
use Migrations\AbstractMigration;

class AddPrintRowNoToSyukkaShiziRows extends AbstractMigration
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
        $table = $this->table('t_syukka_shizi_rows');

        // 荷出表行番号カラム追加
        $table->addColumn('print_row_no', 'integer', [
            'comment' => '荷出表行番号',
            'default' => null,
            'null' => true,
            'after' => 'modified_flg'
        ]);

        $table->update();
    }
}
