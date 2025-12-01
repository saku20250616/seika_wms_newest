<?php
use Migrations\AbstractMigration;

class AddCheckedQuantityToIchibaKenpinRows extends AbstractMigration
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
        $table->addColumn('checked_quantity', 'integer', [
            'default' => 0,
            'null' => false,
            'after' => 'quantity',
            'comment' => '現場チェック用の数量'
        ]);
        $table->update();
    }
}
