<?php

use Migrations\AbstractMigration;

class CreateNyukaYoteiUchiwakeRows extends AbstractMigration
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
        $table = $this->table('t_nyuka_yotei_uchiwake_rows');
        $table
            ->addColumn('nyuka_yotei_row_id', 'integer', [
                'comment' => '入荷予定行ID',
                'default' => false,
                'null' => false,
            ])
            ->addColumn('grade', 'string', [
                'comment' => '等級',
                'default' => false,
                'null' => false,
                'length' => 20
            ])
            ->addColumn('size', 'string', [
                'comment' => 'サイズ',
                'default' => false,
                'null' => false,
                'length' => 20,
            ])
            ->addColumn('quantity', 'decimal', [
                'comment' => '数量',
                'default' => false,
                'null' => false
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
            ->addIndex('nyuka_yotei_row_id');
        $table->create();
    }
}
