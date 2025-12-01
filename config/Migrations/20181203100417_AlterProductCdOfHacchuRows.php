<?php
use Migrations\AbstractMigration;

class AlterProductCdOfHacchuRows extends AbstractMigration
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
        $table = $this->table('t_hacchu_rows');
        $table->changeColumn('product_cd', 'string', [
            'length' => 6,
            'default' => false,
            'null' => false,
            'comment' => '商品CD'
        ]);
        $table->update();
    }
}
