<?php
use Migrations\AbstractMigration;

class AddTankaToNyukaYoteiUchiwakeRows extends AbstractMigration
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
        $table = $this->table('t_nyuka_yotei_uchiwake_rows');

        $table->addColumn('unit_price', 'decimal', [
            'null' => true,
            'default' => null,
            'precision' => 8,
            'scale' => 2,
            'comment' => '単価',
            'after' => 'quantity',
        ]);

        $table->update();
    }
}
