<?php
use Migrations\AbstractMigration;

class AddTantouCdToProducts extends AbstractMigration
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
        $table->addColumn('tantou_cd', 'string', [
            'length' => 4,
            'null' => false,
            'after' => 'disable_flg',
            'comment' => '担当者コード'
        ]);
        $table->update();
    }
}
