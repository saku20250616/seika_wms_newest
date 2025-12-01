<?php
use Migrations\AbstractMigration;

class CreateIdouRows extends AbstractMigration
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
		$table = $this->table('t_idou_rows');

		$table
			->addColumn('date', 'date', [
				'comment' => '移動日',
				'default' => null,
				'null' => false,
			])
			->addColumn('from_center_id', 'integer', [
				'comment' => 'センターID',
				'default' => null,
				'null' => false,
			])
			->addColumn('from_location_cd', 'string', [
				'comment' => '倉庫CD',
				'default' => null,
				'length' => 7,
				'null' => false,
			])
			->addColumn('to_center_id', 'integer', [
				'comment' => 'センターID',
				'default' => null,
				'null' => false,
			])
			->addColumn('to_location_cd', 'string', [
				'comment' => '倉庫CD',
				'default' => null,
				'length' => 7,
				'null' => false,
			])
			->addColumn('nyuka_date', 'date', [
				'comment' => '入荷日',
				'default' => null,
				'null' => false,
			])
			->addColumn('vendor_cd', 'string', [
				'comment' => 'ベンダーCD',
				'default' => null,
				'length' => 4,
				'null' => false,
			])
			->addColumn('product_cd', 'string', [
				'comment' => '商品CD',
				'default' => null,
				'length' => 6,
				'null' => false,
			])
			->addColumn('origin_id', 'integer', [
				'comment' => '産地ID',
				'default' => null,
				'null' => false,
			])
			->addColumn('irisuu', 'integer', [
				'comment' => '入数',
				'default' => null,
				'null' => false,
			])
			->addColumn('stock', 'integer', [
				'comment' => '在庫数',
				'default' => null,
				'null' => false,
			])
			->addColumn('syukka_date', 'date', [
				'comment' => '出荷日',
				'default' => null,
				'null' => false,
			])
			->addColumn('quantity', 'integer', [
				'comment' => '出荷数',
				'default' => null,
				'null' => false,
			])
			->addColumn('ukeire_date', 'date', [
				'comment' => '受入日',
				'default' => null,
				'null' => false,
			])
			->addColumn('accept_flg', 'boolean', [
				'comment' => '検収フラグ',
				'default' => null,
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
			->addColumn('deleted', 'datetime', [
				'comment' => '削除日時',
				'default' => null,
				'limit' => null,
				'null' => true,
			]);


        $table->create();
    }
}
