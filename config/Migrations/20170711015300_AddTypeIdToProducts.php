<?php
use Migrations\AbstractMigration;

class AddTypeIdToProducts extends AbstractMigration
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
        $table = $this->table('m_products');
        $table->addColumn('type_id', 'integer', [
            'comment' => '種類ID',
            'null' => false,
            'default' => false,
            'after' => 'group_cd',
        ]);
        $table->update();
    }
}
