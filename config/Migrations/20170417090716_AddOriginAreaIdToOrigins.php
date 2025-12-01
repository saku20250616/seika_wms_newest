<?php
use Migrations\AbstractMigration;

class AddOriginAreaIdToOrigins extends AbstractMigration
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
        $table = $this->table('m_origins');
        $table->addColumn('origin_area_id', 'integer', [
            'null' => false,
            'comment' => 'エリアID',
            'after' => 'name'
        ]);
        $table->update();
    }
}
