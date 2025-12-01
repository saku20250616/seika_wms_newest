<?php
use Migrations\AbstractMigration;

class AddYokomochiCdToLocations extends AbstractMigration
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
        $table->addColumn('yokomochi_location_cd', 'string', [
            'default' => null,
            'limit' => 7,
            'null' => true,
            'after' => 'short_name',
            'comment' => '横持先ロケーションCD'
        ]);
        $table->addColumn('yokomochi_vendor_cd', 'string', [
            'default' => null,
            'limit' => 4,
            'null' => true,
            'after' => 'yokomochi_location_cd',
            'comment' => '横持元ベンダーCD'
        ]);
        $table->update();
    }
}
