<?php
use Migrations\AbstractMigration;

class AlterNyukaYoteiRows extends AbstractMigration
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
        $table
            ->removeIndex('nyuka_yotei_id')
            ->removeIndex(['nyuka_yotei_date', 'nyuka_yotei_no', 'row_no'])
            ->removeColumn('nyuka_yotei_id')
            ->removeColumn('nyuka_yotei_no');

        $table
            ->addColumn('vendor_cd', 'string', [
                'length' => 4,
                'default' => null,
                'null' => false,
                'after' => 'id',
            ])
            ->addColumn('hacchu_date', 'date', [
                'default' => null,
                'null' => false,
                'comment' => '発注日',
                'after' => 'vendor_cd',
            ])
            ->addColumn('seq_no', 'integer', [
                'default' => null,
                'null' => false,
                'after' => 'hacchu_date',
            ])
            ->addColumn('note', 'string', [
                'default' => null,
                'null' => false,
                'after' => 'quantity',
            ])
            ->addIndex(['vendor_cd', 'hacchu_date', 'seq_no'])
            ->update();
    }
}
