<?php
use Migrations\AbstractMigration;

class CreateReasons extends AbstractMigration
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
        $table = $this->table('m_reasons');

		$table
			->addColumn('name', 'string', [
				'comment' => '名称',
				'default' => null,
				'limit' => 20,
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
