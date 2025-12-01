<?php
use Migrations\AbstractMigration;

class AddCdToGroups extends AbstractMigration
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
        $this->table('m_groups')
            // グループCDカラム追加
            ->addColumn('cd', 'char', [
                'length' => 4,
                'comment' => 'グループCD',
                'after' => 'id',
                'default' => null,
                'null' => false
            ])
            ->addIndex('cd', ['unique' => true])
            // 部門CDカラム追加
            ->addColumn('category_cd', 'char', [
                'length' => 2,
                'comment' => '部門CD',
                'after' => 'name',
                'default' => null,
                'null' => false
            ])
            ->addIndex('category_cd')
            ->update();
    }
}
