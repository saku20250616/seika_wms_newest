<?php
use Migrations\AbstractMigration;

class AddCdToVendors extends AbstractMigration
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
        $this->table('m_vendors')
            ->addColumn('cd', 'char', [
                'comment' => '仕入先CD',
                'limit' => 4,
                'default' => null,
                'after' => 'id'
            ])
            ->update();
    }
}
