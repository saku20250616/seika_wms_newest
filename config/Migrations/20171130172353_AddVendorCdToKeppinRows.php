<?php
use Migrations\AbstractMigration;

class AddVendorCdToKeppinRows extends AbstractMigration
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
        $table = $this->table('t_keppin_rows');
        $table->addColumn('vendor_cd', 'string', [
            'length' => 4,
            'null' => true,
            'default' => null,
            'comment' => 'ベンダーCD',
            'after' => 'center_id',
        ]);
        $table->update();
    }
}
