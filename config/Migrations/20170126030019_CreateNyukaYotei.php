<?php
use Migrations\AbstractMigration;

class CreateNyukaYotei extends AbstractMigration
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
        $table = $this->table('t_nyuka_yotei')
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
            ->addColumn('vendor_id', 'integer', [
                'comment' => '仕入先ID',
                'default' => '0',
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('staff_id', 'integer', [
                'comment' => '担当者ID',
                'default' => 0,
                'null' => false,
            ])
            ->addColumn('hacchu_date', 'date', [
                'comment' => '発注日',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('hacchu_no', 'integer', [
                'comment' => '発注No',
                'default' => null,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('status', 'integer', [
                'comment' => 'ステータス',
                'default' => '0',
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('bikou', 'string', [
                'comment' => '備考',
                'default' => null,
                'limit' => 50,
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
                    'nyuka_yotei_date',
                    'nyuka_yotei_no',
                ],
                ['unique' => true]
            );

        $table->create();
    }
}
