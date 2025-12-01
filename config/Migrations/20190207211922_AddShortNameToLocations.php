<?php
use Migrations\AbstractMigration;

class AddShortNameToLocations extends AbstractMigration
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
        $table = $this->table('m_locations');
        $table->addColumn('short_name', 'string', [
            'length' => 10,
            'null' => false,
            'default' => false,
            'after' => 'name',
            'comment' => '略名'
        ]);
        $table->update();
    }
}
