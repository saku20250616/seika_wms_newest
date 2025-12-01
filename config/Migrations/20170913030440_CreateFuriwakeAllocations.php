<?php

use Migrations\AbstractMigration;

class CreateFuriwakeAllocations extends AbstractMigration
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
        $table = $this->table('t_furiwake_allocations');

        $table
            ->addColumn('furiwake_row_id', 'integer', [
                'comment' => '振分行ID',
                'default' => false,
                'null' => false,
            ])
            ->addColumn('store_no', 'integer', [
                'comment' => '店NO',
                'default' => false,
                'null' => false,
            ])
            ->addColumn('quantity', 'integer', [
                'comment' => '発注数',
                'default' => false,
                'null' => false,
            ])
            ->addColumn('location_cd', 'string', [
                'comment' => 'ロケーションCD',
                'length' => 7,
                'default' => false,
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
            ->addIndex('furiwake_row_id');

        $table->create();
    }
}
