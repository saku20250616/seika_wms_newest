<?php

use Migrations\AbstractMigration;

class CreateKaitsukeAssociations extends AbstractMigration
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
        $table = $this->table('t_kaitsuke_associations');
        $table
//            ->addColumn('furiwake_row_id', 'integer', [
//                'comment' => '振分(買付)行ID',
//                'null' => false,
//            ])
            ->addColumn('keppin_row_id', 'integer', [
                'comment' => '欠品行ID',
                'null' => false,
            ])
            ->addColumn('hacchu_row_id', 'integer', [
                'comment' => '発注行ID',
                'null' => true,
            ])
            ->addColumn('nyuka_yotei_row_id', 'integer', [
                'comment' => '入荷予定行ID',
                'null' => true,
            ])
            ->addColumn('syukka_shizi_row_id', 'integer', [
                'comment' => '出荷指示行ID',
                'null' => true,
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

        $table
            ->addIndex('keppin_row_id', ['unique' => true])
            ->addIndex('hacchu_row_id')
            ->addIndex('nyuka_yotei_row_id')
            ->addIndex('syukka_shizi_row_id');

        $table->create();
    }
}
