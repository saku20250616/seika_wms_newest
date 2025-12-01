<?php
use Migrations\AbstractMigration;

class AlterNyukaYotei extends AbstractMigration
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
        $table = $this->table('t_nyuka_yotei');
        $table->removeIndex(['nyuka_yotei_date', 'nyuka_yotei_no']);
        $table->removeColumn('nyuka_yotei_date');
        $table->removeColumn('nyuka_yotei_no');
        $table->removeColumn('vendor_id');
        $table->removeColumn('hacchu_no');
        $table->removeColumn('status');
        $table->removeColumn('bikou');

        $table->addColumn('vendor_cd', 'string', [
            'length' => 4,
            'default' => null,
            'null' => false,
            'comment' => 'ベンダーCD',
            'after' => 'staff_id',
        ]);
        $table->addColumn('seq_no', 'integer', [
            'default' => null,
            'null' => false,
            'comment' => '採番',
            'after' => 'hacchu_date',
        ]);
        $table->addIndex(['vendor_cd', 'hacchu_date', 'seq_no'], ['unique' => true]);

        $table->update();
    }
}
