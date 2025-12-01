<?php
use Migrations\AbstractMigration;

class AddCdToCategories extends AbstractMigration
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
        $this->table('m_categories')
            // 部門CDカラム追加
            ->addColumn('cd', 'char', [
                'length' => 2,
                'comment' => '部門CD',
                'after' => 'id',
                'default' => null,
                'null' => false
            ])
            ->addIndex('cd', ['unique' => true])
            ->update();
    }
}