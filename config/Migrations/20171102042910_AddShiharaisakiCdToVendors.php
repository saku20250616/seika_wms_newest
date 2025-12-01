<?php
use Migrations\AbstractMigration;

class AddShiharaisakiCdToVendors extends AbstractMigration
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
        $table->addColumn('shiharaisaki_cd', 'string', [
            'comment' => '支払先コード',
            'length' => 6,
            'default' => '',
            'null' => false,
            'after' => 'email',
        ]);
        $table->update();
    }
}
