<?php
use Migrations\AbstractMigration;

class CreateLocations extends AbstractMigration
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
        $table = $this->table('m_locations');
        $table
            ->addColumn('cd', 'string', [
                'length' => 7,
                'default' => false,
                'null' => false
            ])
            ->addColumn('type', 'integer', [
                'comment' => '種別(1:倉庫, 2:店舗)',
                'default' => false,
                'null' => false,
            ])
            ->addColumn('center_id', 'integer', [
                'comment' => 'センターCD',
                'default' => false,
                'null' => false
            ])
            ->addColumn('no', 'integer', [
                'comment' => 'No.',
                'default' => false,
                'null' => false,
            ])
            ->addColumn('name', 'string', [
                'comment' => 'ロケーション名称',
                'default' => false,
                'null' => false
            ])
            ->addColumn('disable_flg', 'boolean', [
                'comment' => '有効／無効',
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'comment' => '作成日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'comment' => '更新日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('deleted', 'datetime', [
                'comment' => '削除日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(['cd'], [
                'unique' => true
            ])
            ->addIndex(['type', 'center_id', 'no'], [
                'unique' => true
            ]);
        $table->create();
    }
}
