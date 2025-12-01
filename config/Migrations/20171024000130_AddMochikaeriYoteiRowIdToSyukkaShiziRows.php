<?php

use Migrations\AbstractMigration;

class AddMochikaeriYoteiRowIdToSyukkaShiziRows extends AbstractMigration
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
            ->addColumn('mochikaeri_yotei_row_id', 'integer', [
                'comment' => '持帰(入荷予定)行ID',
                'default' => null,
                'null' => true,
                'after' => 'nyuka_yotei_row_id',
            ])
            ->addIndex(['mochikaeri_yotei_row_id']);
        $table->update();
    }
}
