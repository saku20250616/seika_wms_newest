<?php
use Migrations\AbstractMigration;

class AddColumnsToHacchuRows extends AbstractMigration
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
        $table = $this->table('t_hacchu_rows');
        $table->addColumn('sub_no', 'integer', [
            'comment' => '採番',
            'default' => null,
            'null' => true,
            'after' => 'hacchu_date',
        ]);
        $table->addColumn('note', 'string', [
            'comment' => '備考',
            'default' => null,
            'null' => false,
            'length' => 255,
            'after' => 'quantity',
        ]);
        $table->addColumn('staff_id', 'integer', [
            'comment' => '登録者ID',
            'default' => '0',
            'null' => false,
            'after' => 'note',
        ]);
        $table->update();
    }
}
