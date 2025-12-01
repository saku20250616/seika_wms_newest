<?php

use Migrations\AbstractMigration;

class CreateIchibaKenpinRows extends AbstractMigration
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
		$table = $this->table('t_ichiba_kenpin_rows');

		$table
			->addColumn('syukka_date', 'date', [
				'comment' => '出荷日(持帰日)',
				'limit' => null,
				'null' => false,
			])
			->addColumn('center_id', 'integer', [
				'comment' => 'センターID',
				'default' => '0',
				'limit' => 11,
				'null' => false,
			])
			->addColumn('location_cd', 'string', [
				'comment' => '市場倉庫コード',
				'default' => null,
				'limit' => 7,
				'null' => false,
			])
			->addColumn('product_cd', 'string', [
				'comment' => '商品CD',
				'default' => null,
				'limit' => 6,
				'null' => false,
			])
			->addColumn('origin_id', 'integer', [
				'comment' => '産地ID',
				'default' => null,
				'limit' => 11,
				'null' => false,
			])
			->addColumn('irisuu', 'integer', [
				'comment' => '入数',
				'default' => '0',
				'limit' => 11,
				'null' => false,
			])
			->addColumn('nyuka_date', 'date', [
				'comment' => '入荷日',
				'null' => false,
			])
			->addColumn('nyuka_yotei_flg', 'boolean', [
				'comment' => '入荷予定フラグ',
				'null' => false,
			])
			->addColumn('total', 'integer', [
				'comment' => '入荷・在庫総数',
				'default' => '0',
				'limit' => 11,
				'null' => false,
			])
			->addColumn('quantity', 'integer', [
				'comment' => '検品実績数',
				'default' => 0,
				'limit' => 11,
				'null' => false
			])
			->addColumn('dest_location_cd', 'string', [
				'comment' => '出荷先倉庫コード',
				'default' => null,
				'limit' => 7,
				'null' => false,
			])
			->addColumn('staff_id', 'integer', [
				'comment' => '担当者ID',
				'default' => '0',
				'limit' => 11,
				'null' => false,
			])
			->addColumn('created', 'datetime', [
				'comment' => '作成日時',
				'default' => null,
				'limit' => null,
				'null' => false,
			])
			->addColumn('modified', 'datetime', [
				'comment' => '更新日時',
				'default' => null,
				'limit' => null,
				'null' => false,
			]);

		$table
			->addIndex([
				'syukka_date',
				'center_id',
				'location_cd',
				'product_cd',
				'origin_id',
				'irisuu',
				'nyuka_date',
				'nyuka_yotei_flg',
			]);


        $table->create();
    }
}
