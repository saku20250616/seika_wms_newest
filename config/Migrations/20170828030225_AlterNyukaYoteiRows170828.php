<?php
use Migrations\AbstractMigration;

class AlterNyukaYoteiRows170828 extends AbstractMigration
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

        $table->changeColumn('syukka_shizi_row_id', 'integer', [
            'default' => null,
            'null' => true,
            'comment' => '出荷指示(持帰り指示)ID',
        ]);

        $table->update();
    }
}
