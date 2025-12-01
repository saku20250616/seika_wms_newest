<?php

use Migrations\AbstractMigration;

class CreateSyukkaRows extends AbstractMigration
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
        $table = $this->table('t_syukka_rows');
        $table
            ->addColumn('center_id', 'integer', [
                'comment' => 'センターID',
                'default' => '0',
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('hacchu_date', 'date', [
                'comment' => '発注日',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('hacchu_seq_no', 'integer', [
                'comment' => '発注書NOの採番部分',
                'default' => null,
                'limit' => 11,
                'null' => true,
            ])
            ->addColumn('syukka_date', 'date', [
                'comment' => '出荷日',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('product_cd', 'string', [
                'comment' => '商品CD',
                'default' => null,
                'limit' => 6,
                'null' => false,
            ])
            ->addColumn('irisuu', 'integer', [
                'comment' => '入数',
                'default' => '0',
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('origin_id', 'integer', [
                'comment' => '産地ID',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('vendor_cd', 'string', [
                'comment' => 'ベンダー',
                'default' => '0',
                'limit' => 4,
                'null' => false,
            ])
            ->addColumn('from_location_cd', 'string', [
                'comment' => '出荷元倉庫コード',
                'default' => null,
                'limit' => 7,
                'null' => false,
            ])
            ->addColumn('nyuka_date', 'date', [
                'comment' => '入荷日',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('delivery_id', 'integer', [
                'comment' => '出荷便ID',
                'default' => '0',
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('total', 'integer', [
                'comment' => '出荷指示数量',
                'default' => '0',
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('quantity', 'integer', [
                'comment' => '出荷数量',
                'default' => 0,
                'limit' => 11,
                'null' => false
            ])
            ->addColumn('collect_flg', 'boolean', [
                'comment' => '集品確認フラグ',
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('syukka_shizi_row_id', 'integer', [
                'comment' => '出荷指示行ID',
                'default' => false,
                'limit' => null,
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
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'comment' => '更新日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ]);
        $table->create();
    }
}
