<?php
use Migrations\AbstractMigration;

class CreateNouhinRows extends AbstractMigration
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
        $table = $this->table('t_nouhin_rows');

        $table
            ->addColumn('center_id', 'integer', [
                'comment' => 'エリアCD',
                'default' => '0',
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('nyuka_date', 'date', [
                'comment' => '入荷日',
                'null' => false,
                'default' => false,
            ])
            ->addColumn('vendor_cd', 'string', [
                'comment' => 'ベンダーCD',
                'default' => null,
                'length' => 4,
                'null' => false,
            ])
            ->addColumn('product_cd', 'string', [
                'comment' => '商品CD',
                'default' => '0',
                'length' => 6,
                'null' => false,
            ])
            ->addColumn('origin_id', 'integer', [
                'comment' => '産地ID',
                'default' => 0,
                'limit' => 11,
                'null' => true,
            ])
            ->addColumn('irisuu', 'integer', [
                'comment' => '入数',
                'default' => 0,
                'null' => true
            ])
            ->addColumn('quantity', 'integer', [
                'comment' => '入荷数量',
                'default' => 0,
                'null' => false,
            ])
            ->addColumn('unit_price', 'decimal', [
                'comment' => '仕入単価',
                'default' => null,
                'null' => true,
                'precision' => 8
            ])
            ->addColumn('note', 'string', [
                'comment' => '備考コメント',
                'default' => null,
                'length' => 255,
                'null' => false,
            ])
            ->addColumn('staff_id', 'integer', [
                'comment' => '担当者ID',
                'default' => '0',
                'limit' => 11,
                'null' => false,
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
            ])
            ->addIndex([
                'center_id',
                'nyuka_date',
                'vendor_cd',
                'product_cd',
                'origin_id',
                'irisuu',
            ]);
        $table->create();
    }
}
