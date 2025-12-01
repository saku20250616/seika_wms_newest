<?php
use Migrations\AbstractMigration;

class AddShortNameToVendors extends AbstractMigration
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
        $table = $this->table('m_vendors');
        $table->addColumn('short_name', 'string', [
            'comment' => 'ベンダー名略称',
            'default' => null,
            'limit' => 10,
            'null' => false,
            'after' => 'name',
        ]);
        $table->update();
    }
}
