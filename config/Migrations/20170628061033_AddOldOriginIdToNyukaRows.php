<?php
use Migrations\AbstractMigration;

class AddOldOriginIdToNyukaRows extends AbstractMigration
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
        $table = $this->table('t_nyuka_rows');

        $table
            ->addColumn('org_origin_id', 'integer', [
                'comment' => '変更前産地ID',
                'after' => 'origin_id',
                'null' => false,
                'default' => false,
            ])
            ->addColumn('org_irisuu', 'integer', [
                'comment' => '変更前入数',
                'after' => 'irisuu',
                'null' => false,
                'default' => false,
            ])
            ->addColumn('checked_flg', 'boolean', [
                'comment' => '検品済フラグ',
                'after' => 'nyuka_yotei_row_id',
                'default' => false,
                'null' => false
            ])
            ->addColumn('location_cd', 'string', [
                'length' => 7,
                'comment' => '入荷先ロケーション(倉庫)CD',
                'default' => false,
                'null' => false,
            ]);

        $table->update();
    }
}
