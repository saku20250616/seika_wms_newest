<?php
use Migrations\AbstractMigration;

class AddLocationCdToProfiles extends AbstractMigration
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
        $table = $this->table('m_profiles');
        $table->addColumn('location_cd', 'string', [
            'length' => 7,
            'comment' => '対象倉庫ロケーションCD',
            'default' => null,
            'null' => true,
            'after' => 'vendor_cd'
        ]);
        $table->update();
    }
}
