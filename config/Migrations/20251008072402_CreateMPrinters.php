<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateMPrinters extends AbstractMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/phinx/0/en/migrations.html#the-change-method
     * @return void
     */
    public function change(): void
    {
        $table = $this->table('m_printers');
        $table
            ->addColumn('name', 'string', [
                'comment' => 'プリンター名',
                'limit' => 255,
                'null' => false,
                'default' => false,
            ])
            ->addColumn('path', 'string', [
                'comment' => '出力先パス',
                'limit' => 255,
                'null' => false,
                'default' => false,
            ])
            ->addColumn('center_id', 'integer', [
                'comment' => 'エリアID',
                'default' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'comment' => '作成日時',
                'default' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'comment' => '更新日時',
                'default' => null,
                'null' => false,
            ]);
        $table->create();
    }
}
