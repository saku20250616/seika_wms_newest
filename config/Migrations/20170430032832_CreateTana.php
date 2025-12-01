<?php
use Migrations\AbstractMigration;

class CreateTana extends AbstractMigration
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
        $table = $this->table('t_tana');
        $table
			->addColumn('center_id', 'integer', [
				'null' => false,
				'comment' => 'センターID'
			])
			->addColumn('warehouse_id', 'integer', [
				'null' => false,
				'comment' => '倉庫ID'
			])
			->addColumn('date', 'date', [
				'null' => false,
				'comment' => '棚卸日'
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
				'center_id',
				'warehouse_id',
				'date'
			])
			->addIndex([
				'date'
			]);

        $table->create();
    }
}
