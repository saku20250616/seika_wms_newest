<?php
use Migrations\AbstractMigration;

class AddCdToStores extends AbstractMigration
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
        $table = $this->table('m_stores');
        $table->addColumn('cd', 'string', [
            'length' => 2,
            'comment' => '店舗CD',
            'null' => false,
            'default' => false,
            'after' => 'id'
        ]);
        $table->addIndex('cd');
        $table->update();
    }
}
