<?php
use Migrations\AbstractMigration;

class CreateNyukaYoteiRows extends AbstractMigration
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
        // 入荷予定明細テーブル作成
        $this->table('t_nyuka_yotei_rows')
            ->addColumn('nyuka_yotei_id', 'integer', [
                'comment' => '入荷予定ID',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('nyuka_yotei_date', 'date', [
                'comment' => '入荷予定日',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('nyuka_yotei_no', 'integer', [
                'comment' => '入荷予定No',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('row_no', 'integer', [
                'comment' => '明細No',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('center_id', 'integer', [
                'comment' => 'センタID',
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
                    'nyuka_yotei_date',
                    'nyuka_yotei_no',
                    'row_no',
                ],
                ['unique' => true]
            )
            ->addIndex(
                [
                    'nyuka_yotei_id',
                ]
            )
            ->create();
    }
}
