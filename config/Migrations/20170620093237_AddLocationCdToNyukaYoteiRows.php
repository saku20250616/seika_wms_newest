<?php
use Migrations\AbstractMigration;

class AddLocationCdToNyukaYoteiRows extends AbstractMigration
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

        $table->addColumn('location_cd', 'string', [
            'length' => 7,
            'comment' => 'ロケーション（倉庫）CD',
            'after' => 'center_id',
            'null' => false,
            'default' => false
        ]);

        $table->update();
    }
}
