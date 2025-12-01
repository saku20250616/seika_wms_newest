<?php
use Migrations\AbstractMigration;

class AlterTanaRowsNoteColumn extends AbstractMigration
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
        $table->changeColumn('note', 'string', [
            'length' => 255,
            'default' => null,
            'null' => false,
            'comment' => '備考'
        ]);
        $table->update();
    }
}
