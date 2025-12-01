<?php
use Migrations\AbstractMigration;

class AddGeneralFlgsToVendors extends AbstractMigration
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

        // 汎用フラグ１～３
        for($i = 1; $i <= 3; $i++) {
            $table->addColumn('general_flg'.$i, 'boolean', [
                'default' => false,
                'null' => false,
                'comment' => '汎用フラグ'.$i,
            ]);
        }

        $table->update();
    }
}
