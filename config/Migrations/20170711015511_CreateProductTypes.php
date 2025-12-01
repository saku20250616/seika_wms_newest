<?php
use Migrations\AbstractMigration;

class CreateProductTypes extends AbstractMigration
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
        $table = $this->table('m_product_types');
        $table
            ->addColumn('name', 'string', [
                'length' => 20,
                'comment' => '種類名称',
                'null' => false,
                'default' => false
            ])
            ->addColumn('created', 'datetime', [
                'comment' => '作成日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'comment' => '更新日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ]);
        $table->create();
    }
}
