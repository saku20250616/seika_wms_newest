<?php
use Migrations\AbstractMigration;

class AddColumnsToTanaRows extends AbstractMigration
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
        $table
            ->addColumn('center_id', 'integer', [
                'comment' => 'センターID',
                'default' => false,
                'null' => false,
                'after' => 'tana_id',
            ])
            ->addColumn('location_cd', 'string', [
                'comment' => 'ロケーションCD(倉庫)',
                'after' => 'center_id',
                'null' => false,
                'default' => false
            ])
            ->addColumn('date', 'date', [
                'comment' => '棚卸日',
                'after' => 'center_id',
                'null' => false,
                'default' => false
            ]);

        $table->update();
    }
}
