<?php
use Migrations\AbstractMigration;
use Phinx\Db\Adapter\MysqlAdapter;

class CreateKeppinRows extends AbstractMigration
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
        // 振分欠品レコード
        $table = $this->table('t_keppin_rows');
        $table
            ->addColumn('center_id', 'integer', [
                'comment' => 'センターID',
                'default' => false,
                'null' => false,
            ])
            ->addColumn('delivery_id', 'integer', [
                'comment' => '配送便ID',
                'default' => false,
                'null' => false,
            ])
            ->addColumn('product_cd', 'string', [
                'comment' => '商品コード',
                'length' => 6,
                'default' => false,
                'null' => false,
            ])
            ->addColumn('staff_cd', 'integer', [
                'comment' => '担当コード',
                'default' => false,
                'null' => false,
                'length' => MysqlAdapter::INT_SMALL,
            ])
//            ->addColumn('kakou_kbn', 'integer', [
//                'comment' => '加工区分',
//                'default' => false,
//                'null' => false,
//                'length' => MysqlAdapter::INT_TINY
//            ])
//            ->addColumn('shipping_cd', 'string', [
//                'comment' => '出荷コード',
//                'default' => false,
//                'null' => false,
//                'length' => 2,
//            ])
            ->addColumn('syukka_date', 'date', [
                'comment' => '出荷日',
                'default' => false,
                'null' => false,
            ])
            ->addColumn('irisuu', 'integer', [
                'comment' => '入数',
                'default' => false,
                'null'    => false,
            ])
//            ->addColumn('irisuu_unit', 'string', [
//                'comment' => '入数単位',
//                'default' => false,
//                'null' => false,
//                'length' => 2,
//            ])
//            ->addColumn('stock_quantity', 'integer', [
//                'comment' => '在庫計',
//                'default' => false,
//                'null' => false,
//                'length' => MysqlAdapter::INT_SMALL,
//            ])
            ->addColumn('order_quantity', 'integer', [
                'comment' => '発注計',
                'default' => false,
                'null' => false,
                'length' => MysqlAdapter::INT_SMALL,
            ])
            ->addColumn('shortage_quantity', 'integer',[
                'comment' => '不足数量',
                'default' => false,
                'null' => false,
                'length' => MysqlAdapter::INT_SMALL,
            ])
            ->addColumn('origin_id', 'integer', [
                'comment' => '産地ID',
                'default' => false,
                'null' => false,
            ])
//            ->addColumn('origin_name', 'string', [
//                'comment' => '産地名',
//                'default' => false,
//                'null' => false,
//                'length' => 50
//            ])
            ->addColumn('furiwake_row_id', 'integer', [
                'comment' => '振分レコード',
                'default' => false,
                'null' => false,
            ])
            ->addColumn('processed', 'datetime', [
                'comment' => '処理日時',
                'default' => null,
                'null' => true,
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
            ->addIndex(['syukka_date', 'center_id'])
            ->addIndex(['furiwake_row_id']);

        $table->create();
    }
}
