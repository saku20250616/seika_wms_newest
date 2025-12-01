<?php
use Migrations\AbstractMigration;

class CreateSyukkaShiziAllocations extends AbstractMigration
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
        $table = $this->table('t_syukka_shizi_allocations');
        $table
            ->addColumn('syukka_shizi_row_id', 'integer', [
                'comment' => '出荷指示ID',
                'default' => false,
                'null' => false,
            ])
            ->addColumn('location_cd', 'string', [
                'length' => 7,
                'comment' => 'ロケーションCD',
                'default' => null,
                'null' => false,
            ])
            ->addColumn('quantity', 'integer', [
                'comment' => '割当数量',
                'default' => null,
                'null' => false
            ])
            ->addColumn('disable_flg', 'boolean', [
                'comment' => '無効フラグ'
            ])
            ->addIndex(['syukka_shizi_row_id', 'location_cd'], [
                'unique' => true
            ]);
        $table->create();
    }
}
