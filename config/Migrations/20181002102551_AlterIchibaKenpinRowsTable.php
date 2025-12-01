<?php

use Migrations\AbstractMigration;

class AlterIchibaKenpinRowsTable extends AbstractMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * http://docs.phinx.org/en/latest/migrations.html#the-change-method
     * @return void
     */
    public function up()
    {
        $table = $this->table('t_ichiba_kenpin_rows');

        $table
            ->addColumn('vendor_cd', 'string', [
                'length' => '4',
                'null' => false,
                'default' => false,
                'after' => 'location_cd'
            ])
            ->removeIndex([
                'syukka_date',
                'center_id',
                'location_cd',
                'product_cd',
                'origin_id',
                'irisuu',
                'nyuka_date',
                'nyuka_yotei_flg',
            ])
            ->addIndex([
                'syukka_date',
                'center_id',
                'location_cd',
                'vendor_cd',
                'product_cd',
                'origin_id',
                'irisuu',
                'nyuka_date'
            ]);

        $table->update();
    }

    public function down()
    {
        $table = $this->table('t_ichiba_kenpin_rows');

        $table
            ->removeIndex([
                'syukka_date',
                'center_id',
                'location_cd',
                'vendor_cd',
                'product_cd',
                'origin_id',
                'irisuu',
                'nyuka_date'
            ])
            ->removeColumn('vendor_cd')
            ->addIndex([
                'syukka_date',
                'center_id',
                'location_cd',
                'product_cd',
                'origin_id',
                'irisuu',
                'nyuka_date',
                'nyuka_yotei_flg',
            ]);
    }
}
