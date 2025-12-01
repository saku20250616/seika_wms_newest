<?php
use Migrations\AbstractMigration;

class CreateSyukkaShiziRows extends AbstractMigration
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
        $table = $this->table('t_syukka_shizi_rows');
        $table
            ->addColumn('center_id', 'integer', [
                'comment' => 'センターID',
                'default' => false,
                'null' => false,
            ])
            ->addColumn('syukka_date', 'date', [
                'comment' => '出荷日',
                'default' => false,
                'null' => false,
            ])
            ->addColumn('staff_id', 'integer', [
                'comment' => '担当者ID',
                'default' => false,
                'null' => false,
            ])
            ->addColumn('product_cd', 'string', [
                'length' => 6,
                'comment' => '商品CD',
                'default' => null,
                'null' => false,
            ])
            ->addColumn('irisuu', 'integer', [
                'comment' => '入数',
                'default' => false,
                'null' => false,
            ])
            ->addColumn('origin_id', 'date', [
                'comment' => '産地ID',
                'default' => false,
                'null' => false
            ])
            ->addColumn('vendor_cd', 'string', [
                'length' => 4,
                'comment' => '出荷元',
                'default' => false,
                'null' => false,
            ])
            ->addColumn('nyuka_date', 'date', [
                'comment' => '入荷日',
                'default' => false,
                'null' => false,
            ])
            ->addColumn('delivery_id', 'integer', [
                'comment' => '出荷便ID',
                'default' => false,
                'null' => false,
            ])
            ->addColumn('total', 'integer', [
                'comment' => '合計',
                'default' => false,
                'null' => false,
            ]);
        $table->create();
    }
}
