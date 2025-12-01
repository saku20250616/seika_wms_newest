<?php
use Migrations\AbstractMigration;

class AddPalletNumToSyukkaRows extends AbstractMigration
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
        // t_syukka_rowsテーブルに
        // pallet_numカラム追加

        $table = $this->table('t_syukka_rows');

        $table->addColumn('pallet_num', 'integer', [
            'limit' => \Phinx\Db\Adapter\MysqlAdapter::INT_SMALL,
            'comment' => 'パレット枚数',
            'null' => false,
            'default' => false,
            'after' => 'quantity'
        ]);

        $table->update();
    }
}
