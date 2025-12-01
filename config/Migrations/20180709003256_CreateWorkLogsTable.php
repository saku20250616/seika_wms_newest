<?php

use Migrations\AbstractMigration;

class CreateWorkLogsTable extends AbstractMigration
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
        $table = $this->table('t_work_logs');
        $table->addColumn('work_date', 'datetime', [
            'comment' => '作業日時',
            'default' => false,
            'null' => false,
        ])
            ->addColumn('center_id', 'integer', [
                'comment' => 'センターID',
                'default' => false,
                'null' => false,
            ])
            ->addColumn('process_type', 'string', [
                'comment' => '処理種別',
                'length' => 100,
                'default' => false,
                'null' => false,
            ])
            ->addColumn('staff_id', 'integer', [
                'comment' => '作業者ID',
                'default' => false,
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
            ->addIndex(['work_date', 'center_id', 'process_type']);

        $table->create();
    }
}
