<?php
use Migrations\AbstractMigration;

class CreateNouhinDenpyoRows extends AbstractMigration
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
        $table = $this->table('t_nouhin_denpyo_rows');
        $table->addColumn('vendor_cd', 'string', [
            'comment' => 'ベンダーCD',
            'default' => null,
            'limit' => 4,
            'null' => false,
        ]);
        $table->addColumn('hacchu_date', 'date', [
            'comment' => '発注日',
            'default' => false,
            'null' => false,
        ]);
        $table->addColumn('seq_no', 'integer', [
            'comment' => '発注採番',
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('nyuka_yotei_date', 'date', [
            'comment' => '入荷予定日',
            'default' => false,
            'null' => false,
        ]);
        $table->addColumn('row_no', 'integer', [
            'comment' => '明細行No',
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('center_id', 'integer', [
            'comment' => 'センターID',
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('location_cd', 'string', [
            'comment' => 'ロケーション(倉庫)CD',
            'default' => null,
            'limit' => 7,
            'null' => false,
        ]);
        $table->addColumn('product_cd', 'integer', [
            'comment' => '商品コード',
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('origin_id', 'integer', [
            'comment' => '産地ID',
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('irisuu', 'decimal', [
            'comment' => '入数',
            'default' => '0.00',
            'null' => false,
            'precision' => 4,
            'scale' => 2,
        ]);
        $table->addColumn('genryo_flg', 'boolean', [
            'comment' => '原料フラグ',
            'default' => false,
            'limit' => null,
            'null' => false,
        ]);
        $table->addColumn('binshitei_flg', 'boolean', [
            'comment' => '便指定フラグ',
            'default' => false,
            'limit' => null,
            'null' => false,
        ]);
        $table->addColumn('quantity', 'decimal', [
            'comment' => '数量',
            'default' => '0.00',
            'null' => false,
            'precision' => 6,
            'scale' => 2,
        ]);
        $table->addColumn('note', 'string', [
            'comment' => '備考',
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('staff_id', 'integer', [
            'comment' => '担当者ID',
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('piece_cost', 'decimal', [
            'comment' => '単価',
            'default' => '0.00',
            'null' => false,
            'precision' => 6,
            'scale' => 2,
        ]);
        $table->addColumn('created', 'datetime', [
            'comment' => '作成日時',
            'default' => null,
            'limit' => null,
            'null' => false,
        ]);
        $table->addColumn('modified', 'datetime', [
            'comment' => '更新日時',
            'default' => null,
            'limit' => null,
            'null' => false,
        ]);
        $table->addColumn('deleted', 'datetime', [
            'comment' => '削除日時',
            'default' => null,
            'limit' => null,
            'null' => true,
        ]);
        $table->create();
    }
}
