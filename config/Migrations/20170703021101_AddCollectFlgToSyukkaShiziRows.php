<?php
use Migrations\AbstractMigration;

class AddCollectFlgToSyukkaShiziRows extends AbstractMigration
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

        $table->addColumn('collect_flg', 'boolean', [
            'comment' => '集品確認フラグ',
            'after' => 'print_flg',
            'default' => false,
            'null' => false,
        ]);
        $table->update();
    }
}
