<?php
use Migrations\AbstractMigration;

class CreateFuriwake extends AbstractMigration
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
        $table = $this->table('t_furiwake');
        $table->addColumn('bin_id', 'integer', [
            'comment' => '便',
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('cd', 'integer', [
            'comment' => '商品ｺｰﾄﾞ',
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('tantou_cd', 'integer', [
            'comment' => '担当コード',
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('kakou_kubun', 'integer', [
            'comment' => '加工区分',
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('shukka_cd', 'integer', [
            'comment' => '出荷cd',
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('syukka_date', 'date', [
            'comment' => '出荷日',
            'default' => false,
            'null' => false,
        ]);
        $table->addColumn('irisuu', 'decimal', [
            'comment' => '入数',
            'default' => '0.00',
            'null' => false,
            'precision' => 4,
            'scale' => 2,
        ]);
        $table->addColumn('irisuu_tanni', 'string', [
            'comment' => '入数単位',
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('zaiko_kei', 'integer', [
            'comment' => '在庫計',
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('hacchu_kei', 'integer', [
            'comment' => '発注計',
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('hacchu_number', 'text', [
            'comment' => '発注',
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('store_number', 'text', [
            'comment' => '店',
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('origin_id', 'integer', [
            'comment' => '産地ID',
            'default' => '0',
            'limit' => 11,
            'null' => true,
        ]);
        $table->addColumn('origin_name', 'string', [
            'comment' => '産地名',
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->create();
    }
}
