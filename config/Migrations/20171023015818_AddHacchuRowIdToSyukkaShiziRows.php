<?php
use Migrations\AbstractMigration;

class AddHacchuRowIdToSyukkaShiziRows extends AbstractMigration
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
        $table
            ->addColumn('hacchu_row_id', 'integer', [
            'comment' => '発注行ID',
            'default' => null,
            'null' => true,
            'after' => 'nyuka_yotei_row_id',
            ])
            ->addIndex(['hacchu_row_id']);
        $table->update();
    }
}
