<?php

use Migrations\AbstractMigration;

class CreateProfiles extends AbstractMigration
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
        $table = $this->table('m_profiles');

        $table
            ->addColumn('staff_id', 'integer', [
                'null' => false,
                'default' => false,
                'comment' => '担当者ID'
            ])
            ->addColumn('center_id', 'integer', [
                'null' => false,
                'default' => false,
                'comment' => '所属センターID',
            ])
            ->addColumn('vendor_cd', 'string', [
                'length' => 4,
                'default' => null,
                'null' => true,
                'comment' => '所属ベンダーCD'
            ])
            ->addColumn('created', 'datetime', [
                'comment' => '作成日時',
                'default' => false,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'comment' => '更新日時',
                'default' => false,
                'null' => false,
            ]);

        $table->addIndex('staff_id', [
            'unique' => true
        ]);

        $table->create();
    }
}
