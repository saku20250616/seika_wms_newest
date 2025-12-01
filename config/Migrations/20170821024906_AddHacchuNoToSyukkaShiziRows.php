<?php
use Migrations\AbstractMigration;

class AddHacchuNoToSyukkaShiziRows extends AbstractMigration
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

        $table->addColumn('hacchu_no', 'string', [
            'comment' => '発注NO',
            'length' => 20,
            'default' => null,
            'null' => true,
            'after' => 'center_id',
        ]);

        $table->addIndex(['hacchu_no']);

        $table->update();
    }
}
