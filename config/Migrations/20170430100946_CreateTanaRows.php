<?php
use Migrations\AbstractMigration;

class CreateTanaRows extends AbstractMigration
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
        $table = $this->table('t_tana_rows');
        $table
			->addColumn('tana_id', 'integer', [
				'null' => false,
				'default' => null,
				'comment' => '棚卸ID'
			])
			->addColumn('product_cd', 'string', [
				'limit' => 6,
				'null' => false,
				'default' => null,
				'comment' => '商品コード'
			])
			->addColumn('irisuu', 'integer', [
				'null' => false,
				'default' => null,
				'comment' => '入数'
			])
			->addColumn('origin_id', 'integer', [
				'null' => false,
				'default' => null,
				'comment' => '産地'
			])
			->addColumn('nyuka_date', 'date', [
				'null' => false,
				'default' => null,
				'comment' => '入荷日'
			])
			->addColumn('vendor_cd', 'string', [
				'limit' => 4,
				'null' => false,
				'default' => null,
				'comment' => 'ベンダーCD',
			])
			->addColumn('quantity', 'integer', [
				'null' => false,
				'default' => null,
				'comment' => '棚卸数量'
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
			->addIndex('tana_id');



        $table->create();
    }
}
