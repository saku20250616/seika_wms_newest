<?php
use Migrations\AbstractMigration;

class AddUnitCostToNyukaYoteiRows extends AbstractMigration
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
        $table->addColumn('unit_cost', 'decimal', [
            'comment' => '仕入単価',
            'default' => null,
            'null' => true,
            'precision' => 6,
            'scale' => 2,
            'after' => 'quantity'
        ]);
        $table->update();
    }
}
