<?php
use Migrations\AbstractMigration;

class AddNoteToTanaRows extends AbstractMigration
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
        $table->addColumn('note', 'string', [
            'comment' => '備考',
            'length' => 255,
            'default' => false,
            'null' => false,
            'after' => 'quantity',
        ]);
        $table->update();
    }
}
