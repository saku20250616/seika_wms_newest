<?php
use Migrations\AbstractMigration;

class CreateInventory extends AbstractMigration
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
        $table = $this->table('t_inventory')
            ->addColumn('inventory_date', 'date', [
                'comment' => '棚卸日',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('store_cd', 'integer', [
                'comment' => '店番',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('cd', 'integer', [
                'comment' => '商品ｺｰﾄﾞ',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('product_id', 'integer', [
                'comment' => '商品ID',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('category_id', 'integer', [
                'comment' => '部門ID',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('group_id', 'integer', [
                'comment' => 'ｸﾞﾙｰﾌﾟID',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('yosoku_zaiko_suryou', 'decimal', [
                'comment' => '予測在庫数',
                'default' => '0.00',
                'null' => true,
                'precision' => 6,
                'scale' => 2,
            ])
            ->addColumn('kishu_zaiko_suryou', 'decimal', [
                'comment' => '期首在庫数',
                'default' => '0.00',
                'null' => true,
                'precision' => 6,
                'scale' => 2,
            ])
            ->addColumn('shiire_suryou', 'decimal', [
                'comment' => '仕入数',
                'default' => '0.00',
                'null' => true,
                'precision' => 6,
                'scale' => 2,
            ])
            ->addColumn('uriage_suryou', 'decimal', [
                'comment' => '売上数',
                'default' => '0.00',
                'null' => true,
                'precision' => 6,
                'scale' => 2,
            ])
            ->addColumn('haiki_suryou', 'decimal', [
                'comment' => '廃棄数',
                'default' => '0.00',
                'null' => true,
                'precision' => 6,
                'scale' => 2,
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
            ->create();
    }
}
