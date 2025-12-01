<?php
use Migrations\AbstractMigration;

class AddGeneratedFlgToTanaRows extends AbstractMigration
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
        $table = $this->table('t_tana_rows');
        $table->addColumn('generated_flg', 'boolean', [
            'comment' => '自動生成フラグ',
            'default' => false,
            'null' => false,
            'after' => 'note',
        ]);
        $table->update();
    }
}
