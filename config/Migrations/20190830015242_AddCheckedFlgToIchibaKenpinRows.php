<?php
use Migrations\AbstractMigration;

class AddCheckedFlgToIchibaKenpinRows extends AbstractMigration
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
        $table = $this->table('t_ichiba_kenpin_rows');
        $table->addColumn('checked_flg', 'boolean', [
            'length' => 1,
            'null' => false,
            'default' => 0,
            'after' => 'staff_id',
            'comment' => '確認フラグ'
        ]);
        $table->update();
    }
}
