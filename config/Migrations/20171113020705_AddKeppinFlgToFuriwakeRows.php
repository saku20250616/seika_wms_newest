<?php
use Migrations\AbstractMigration;

class AddKeppinFlgToFuriwakeRows extends AbstractMigration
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
        $table = $this->table('t_furiwake_rows');
        $table->addColumn('keppin_flg', 'boolean', [
            'comment' => '欠品フラグ',
            'default' => false,
            'null' => false,
            'after' => 'from_location_cd'
        ]);
        $table->update();
    }
}
