<?php
use Migrations\AbstractMigration;

class CreateHacchuLacks extends AbstractMigration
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
        $table = $this->table('t_hacchu_lacks');
        $table->addColumn('hacchu_date', 'date', [
            'comment' => '発注日',
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('store_cd', 'integer', [
            'comment' => '店番',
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
        $table->addColumn('product_name', 'string', [
            'comment' => '商品名',
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('category_id', 'integer', [
            'comment' => '部門',
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('group_id', 'integer', [
            'comment' => 'ｸﾞﾙｰﾌﾟ',
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('hacchu_suu', 'decimal', [
            'comment' => '発注数',
            'default' => '0.00',
            'null' => true,
            'precision' => 6,
            'scale' => 2,
        ]);
        $table->addColumn('zaiko_suu', 'decimal', [
            'comment' => '在庫数',
            'default' => '0.00',
            'null' => true,
            'precision' => 6,
            'scale' => 2,
        ]);
        $table->addColumn('kabusoku_suu', 'decimal', [
            'comment' => '過不足数',
            'default' => '0.00',
            'null' => true,
            'precision' => 6,
            'scale' => 2,
        ]);
        $table->addColumn('created', 'datetime', [
            'comment' => '作成日時',
            'default' => null,
            'limit' => null,
            'null' => false,
        ]);
        $table->addColumn('modified', 'datetime', [
            'comment' => '更新日時',
            'default' => null,
            'limit' => null,
            'null' => false,
        ]);
        $table->addColumn('deleted', 'datetime', [
            'comment' => '削除日時',
            'default' => null,
            'limit' => null,
            'null' => true,
        ]);
        $table->create();
    }
}
