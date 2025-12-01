<?php
use Migrations\AbstractMigration;

class AddHacchuDateToSyukkaShiziRows extends AbstractMigration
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
        $table->addColumn('hacchu_date', 'date', [
                'comment' => '発注日',
                'default' => null,
                'null' => true,
                'after' => 'center_id',
            ])
            ->addColumn('hacchu_seq_no', 'integer', [
                'comment' => '発注書NOの採番部分',
                'default' => null,
                'null' => true,
                'after' => 'hacchu_date',
            ]);
        $table->update();
    }
}
