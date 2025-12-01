<?php
use Migrations\AbstractMigration;

class AddCenterIdToNyukaYotei extends AbstractMigration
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
        $table->addColumn('center_id', 'integer', [
            'comment' => 'センターID',
            'default' => false,
            'null' => true,
            'after' => 'staff_id',
        ]);

        $table->removeIndex(['vendor_cd', 'hacchu_date', 'seq_no']);

        $table->addIndex(['center_id', 'vendor_cd', 'hacchu_date', 'seq_no'], ['unique' => true]);

        $table->update();
    }
}
