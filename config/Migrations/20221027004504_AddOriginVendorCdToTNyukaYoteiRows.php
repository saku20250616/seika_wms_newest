<?php
use Migrations\AbstractMigration;

class AddOriginVendorCdToTNyukaYoteiRows extends AbstractMigration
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
        $table->addColumn('origin_vendor_cd', 'string', [
            'limit' => 4,
            'default' => null,
            'comment' => '元ベンダーCD',
            'null' => true,
            'after' => 'yokomochi_syukka_shizi_row_id',
        ]);
        $table->update();
    }
}
