<?php
use Migrations\AbstractMigration;

class RemoveHacchuNoFromHacchuRows extends AbstractMigration
{
    public function up()
    {
        // 発注NO削除
        $this->table('t_hacchu_rows')
            ->removeColumn('hacchu_no');
    }

    public function down()
    {
        $this->table('t_hacchu_rows')
            ->addColumn('hacchu_no', 'integer', [
                'comment' => '発注No',
                'default' => null,
                'limit' => 11,
                'null' => false,
                'after' => 'hacchu_date'
            ]);
    }
}
