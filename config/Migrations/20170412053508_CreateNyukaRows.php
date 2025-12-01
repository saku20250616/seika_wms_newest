<?php
use Migrations\AbstractMigration;

class CreateNyukaRows extends AbstractMigration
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
        $this->table('t_nyuka_rows')
            ->addColumn('nyuka_date', 'date', [
                'comment' => '入荷日',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('vendor_cd', 'string', [
                'comment' => 'ベンダーCD',
                'default' => null,
                'limit' => 4,
                'null' => false,
            ])
            ->addColumn('hacchu_date', 'date', [
                'comment' => '発注日',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('seq_no', 'integer', [
                'comment' => '採番',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('row_no', 'integer', [
                'comment' => '入荷行No',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('center_id', 'integer', [
                'comment' => 'センターID',
                'default' => '0',
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('product_cd', 'integer', [
                'comment' => '商品CD',
                'default' => '0',
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('origin_id', 'integer', [
                'comment' => '産地ID',
                'default' => '0',
                'limit' => 11,
                'null' => true,
            ])
            ->addColumn('irisuu', 'decimal', [
                'comment' => '入数',
                'default' => '0.00',
                'null' => true,
                'precision' => 4,
                'scale' => 2,
            ])
            ->addColumn('genryo_flg', 'boolean', [
                'comment' => '原料分',
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('binshitei_flg', 'boolean', [
                'comment' => '便指定',
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('quantity', 'decimal', [
                'comment' => '入荷予定数量',
                'default' => '0.00',
                'null' => false,
                'precision' => 6,
                'scale' => 2,
            ])
            ->addColumn('note', 'string', [
                'comment' => '備考コメント',
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('nyuka_yotei_row_id', 'integer', [
                'comment' => '入荷予定行ID',
                'default' => null,
                'limit' => 11,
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
            ->addIndex(
                [
                    'vendor_cd',
                    'hacchu_date',
                    'seq_no',
                ]
            )
            ->addIndex(
                [
                    'nyuka_date'
                ]
            )
            ->addIndex(
                [
                    'nyuka_yotei_row_id'
                ]
            )
            ->create();
    }
}
