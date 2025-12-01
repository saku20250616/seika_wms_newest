<?php
use Migrations\AbstractMigration;

class AddStockToSyukkaShiziRows extends AbstractMigration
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
        $table->addColumn('stock',  'integer', [
            'comment' => '在庫数',
            'after'   => 'total',
            'default' => false,
            'null'    => false,
        ]);
        $table->update();
    }
}
