<?php
use Migrations\AbstractMigration;

class RemoveHacchuIdFromHacchRows extends AbstractMigration
{
    public function up()
    {
        $table = $this->table('t_hacchu_rows');
        $table->removeColumn('hacchu_id');
    }

    public function down()
    {
        $this->table('t_hacchu_rows')
            ->addColumn('hacchu_id', 'integer', [
                'comment' => '発注ID',
                'default' => null,
                'limit' => 11,
                'null' => false,
                'after' => 'id'
            ])
            ->update();
    }
}
