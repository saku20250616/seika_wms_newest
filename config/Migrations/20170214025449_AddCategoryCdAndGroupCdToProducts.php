<?php
use Migrations\AbstractMigration;

class AddCategoryCdAndGroupCdToProducts extends AbstractMigration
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
        $this->table('m_products')
            ->addColumn('category_cd', 'char', [
                'comment' => '部門CD',
                'default' => null,
                'limit' => 2,
                'null' => false,
                'after' => 'kana',
            ])
            ->addColumn('group_cd', 'char', [
                'comment' => 'グループCD',
                'default' => null,
                'limit' => 4,
                'null' => false,
                'after' => 'category_cd'
            ])
            ->addIndex('category_cd')
            ->addIndex('group_cd')
            ->update();
    }
}
