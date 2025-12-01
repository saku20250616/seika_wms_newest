<?php

use Migrations\AbstractMigration;

class CreateTStoreOrders
    extends AbstractMigration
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
        // 店舗発注テーブル
        $table = $this->table('t_store_orders');
        $table
            ->addColumn('center_id', 'integer', [
                'comment' => 'センターID',
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('syukka_date', 'date', [
                'comment' => '出荷日(持帰日)',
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
            ->addColumn('created', 'datetime', [
                'comment' => '作成日時',
                'default' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'comment' => '更新日時',
                'default' => null,
                'null' => false,
            ]);
        $table->create();
    }
}
