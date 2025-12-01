<?php
use Migrations\AbstractMigration;

class RemoveIrisuuFromProducts extends AbstractMigration
{
    public function up()
    {
        $table = $this->table('m_products');
        $table->removeColumn('irisuu');
    }

    public function down()
    {
        $this->table('m_products')
            ->addColumn('irisuu', 'decimal', [
                'comment' => '入数',
                'default' => '0.00',
                'null' => false,
                'precision' => 4,
                'scale' => 2,
                'after' => 'group_cd'
            ])
            ->update();
    }
}
