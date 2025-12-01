<?php
use Migrations\AbstractMigration;

class AlterProducts extends AbstractMigration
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
        $table = $this->table('m_products');

        $table->changeColumn('group_cd', 'string', [
            'length' => 7,
            'comment' => '商品グループCD',
            'default' => false,
            'null' => false,
        ]);

        $table->addColumn('class_cd', 'string',[
            'length' => 2,
            'comment' => '大分類',
            'default' => null,
            'null' => false,
            'after' => 'group_cd',
        ]);

        $table->addColumn('staff_cd', 'integer', [
            'comment' => '担当者CD',
            'default' => null,
            'null' => true,
        ]);

        $table->addColumn('kakou_flg', 'boolean', [
            'comment' => '加工フラグ',
            'default' => false,
            'null' => false,
            'after' => 'type_id',
        ]);

        $table->addColumn('genryo_flg', 'boolean', [
            'comment' => '原料フラグ',
            'default' => false,
            'null' => false,
            'after' => 'kakou_flg',
        ]);


        $table->update();
    }
}
