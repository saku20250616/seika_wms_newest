<?php
use Migrations\AbstractMigration;

class AddIndexToFuriwakeAllocations extends AbstractMigration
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
        $table = $this->table('t_furiwake_allocations');
        $table->addIndex(['furiwake_row_id', 'location_cd'], ['unique' => true]);
        $table->update();
    }
}
