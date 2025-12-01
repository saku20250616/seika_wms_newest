<?php
use Migrations\AbstractMigration;

class AlterNyukaRows extends AbstractMigration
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
        $table = $this->table('t_nyuka_rows');
        $table->changeColumn('irisuu', 'integer', [
            'null' => true,
            'default' => null,
            'comment' => '入数',
        ]);
        $table->changeColumn('org_irisuu', 'integer', [
            'null' => true,
            'default' => null,
            'comment' => '変更前入数',
        ]);
        $table->update();
    }
}
