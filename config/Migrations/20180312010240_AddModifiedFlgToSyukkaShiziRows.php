<?php
use Migrations\AbstractMigration;

class AddModifiedFlgToSyukkaShiziRows extends AbstractMigration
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
        $table->addColumn('orig_origin_id', 'integer', [
            'comment' => '変更前産地ID',
            'default' => null,
            'null' => true,
            'after' => 'hacchu_row_id',
        ]);
        $table->addColumn('orig_irisuu', 'integer', [
            'comment' => '変更前入数',
            'default' => null,
            'null' => true,
            'after' => 'orig_origin_id',
        ]);
        $table->addColumn('modified_flg', 'boolean', [
            'comment' => '変更フラグ',
            'default' => false,
            'null' => false,
            'after' => 'orig_irisuu'
        ]);
        $table->update();
    }
}
