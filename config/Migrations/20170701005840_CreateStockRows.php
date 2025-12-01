<?php
use Migrations\AbstractMigration;

class CreateStockRows extends AbstractMigration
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
        $table = $this->table('t_stock_rows');
        $table
			->addColumn('date', 'date',[
				'comment' => '在庫日',
				'default' => null,
				'null' => false,
			])
			->addColumn('center_id', 'integer', [
				'comment' => 'センターID',
				'default' => null,
				'null' => false,
			])
			->addColumn('location_cd', 'string', [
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
			->addColumn('theory_stock', 'integer', [
				'comment' => '理論在庫数',
				'default' => null,
				'null' => false,
			])
			->addColumn('actualy_stock', 'integer', [
				'comment' => '実在庫数',
			])
//			->addColumn('diff', 'integer', [
//				'comment' => '増減数',
//				'default' => null,
//				'null' => false,
//			])
			->addColumn('reason_id', 'integer', [
				'comment' => '訂正理由ID',
				'default' => null,
				'null' => true,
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
			->addIndex([
				'date',
				'center_id',
				'location_cd',
				'vendor_cd',
				'nyuka_date',
				'product_cd',
				'origin_id',
				'irisuu',
			]);

        $table->create();
    }
}
