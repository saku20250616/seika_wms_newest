<?php
use Migrations\AbstractMigration;

class RemoveCategoryIdAndGroupIdFromProducts extends AbstractMigration
{
    public function up()
    {
        $table = $this->table('m_products');
        $table->removeColumn('category_id');
        $table->removeColumn('group_id');
    }

    public function down()
    {
        $this->table('m_products')
            ->addColumn('category_id', 'integer', [
                'comment' => '部門ID',
                'default' => null,
                'limit' => 11,
                'null' => false,
                'after' => 'kana',
            ])
            ->addColumn('group_id', 'integer', [
                'comment' => 'グループID',
                'default' => null,
                'limit' => 11,
                'null' => false,
                'after' => 'category_id'
            ])
            ->update();
    }
}
