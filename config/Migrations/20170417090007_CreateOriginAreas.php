<?php
use Migrations\AbstractMigration;

class CreateOriginAreas extends AbstractMigration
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
        $table = $this->table('m_origin_areas');
        $table
            ->addColumn('name', 'string', [
                'length' => 20,
                'null' => false,
                'comment' => 'エリア名',
            ])
            ->addColumn('ja_flg', 'boolean', [
                'comment' => '国内フラグ',
                'default' => true,
            ])
            ->addColumn('order_no', 'integer', [
                'null' => false,
                'comment' => '表示順'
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
            ])
            ->addColumn('deleted', 'datetime', [
                'comment' => '削除日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ]);
        $table->create();
    }
}
