<?php
use Migrations\AbstractMigration;

class AddNyukaYoteiDateToHacchuRows extends AbstractMigration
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
        $table = $this->table('t_hacchu_rows');
        $table
            ->addColumn('nyuka_yotei_date', 'date', [
                'comment' => '入荷予定日',
                'default' => null,
                'null' => true,
                'after' => 'row_no'
            ])
            ->addColumn('vendor_cd', 'char', [
                'comment' => '仕入先CD',
                'limit' => 4,
                'default' => null,
                'after' => 'center_id',
            ])
            ->update();
    }
}
