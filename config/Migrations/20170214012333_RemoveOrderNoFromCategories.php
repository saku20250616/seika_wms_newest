<?php
use Migrations\AbstractMigration;

class RemoveOrderNoFromCategories extends AbstractMigration
{
    public function up()
    {
        $this->table('m_categories')
            ->removeColumn('order_no');
    }

    public function down()
    {
        $this->table('m_categories')
            ->addColumn('order_no', 'integer', [
                'comment' => '表示順',
                'default' => null,
                'limit' => 11,
                'null' => false,
                'after' => 'name'
            ])
            ->update();
    }
}
