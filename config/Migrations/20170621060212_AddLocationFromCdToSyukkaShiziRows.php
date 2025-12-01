<?php
use Migrations\AbstractMigration;

class AddLocationFromCdToSyukkaShiziRows extends AbstractMigration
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

        $table->addColumn('location_from_cd', 'string', [
            'length' => 7,
            'comment' => '出荷元ロケーション(倉庫)CD',
            'default' => null,
            'null' => false,
            'after' => 'vendor_cd',
        ]);

        $table->update();
    }
}
