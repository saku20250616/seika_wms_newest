<?php
use Migrations\AbstractMigration;

class AddHacchuNoToNyukaYoteiRows extends AbstractMigration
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

        $table->addColumn('hacchu_no', 'string', [
            'length' => 20,
            'default' => false,
            'null' => false,
            'comment' => '発注書NO',
            'after' => 'id',
        ]);

        $table->addIndex(['hacchu_no']);

        $table->update();
    }
}
