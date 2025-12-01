<?php
use Migrations\AbstractMigration;

class AddColumnsToTana extends AbstractMigration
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
        $table = $this->table('t_tana');

        $table
            ->addColumn('location_cd', 'string', [
                'length' => 7,
                'default' => null,
                'null' => false,
                'comment' => 'ロケーションCD(倉庫)',
                'after' => 'center_id'
            ]);

        $table->addIndex(['center_id', 'location_cd', 'date'], ['unique' => true]);

        $table->update();
    }
}
