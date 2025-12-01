<?php
use Migrations\AbstractMigration;

class RemoveCategoryIdAndOrderNoFromGroups extends AbstractMigration
{
    public function up()
    {
        $this->table('m_groups')
            ->removeColumn('category_id')
            ->removeColumn('order_no');
    }

    public function down()
    {
        $this->table('m_groups')
            ->addColumn('category_id', 'integer', [
                'comment' => '部門ID',
                'default' => null,
                'limit' => 11,
                'null' => false,
                'after' => 'name'
            ])
            ->addColumn('order_no', 'integer', [
                'comment' => '表示順',
                'default' => null,
                'limit' => 11,
                'null' => false,
                'after' => 'category_id'
            ])
            ->update();
    }
}
