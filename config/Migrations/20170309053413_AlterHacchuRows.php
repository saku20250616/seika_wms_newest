<?php
use Migrations\AbstractMigration;

class AlterHacchuRows extends AbstractMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * http://docs.phinx.org/en/latest/migrations.html#the-change-method
     * @return void
     */
    public function up()
    {
        $table = $this->table('t_hacchu_rows');

        $table->removeIndex([
            'hacchu_date',
            'row_no',
        ], ['unique' => true]);

        // 採番フィールドの名前変更
        $table->renameColumn('sub_no', 'seq_no');

        // 確定フラグ
        $table->addColumn('commit_flg', 'boolean', [
            'default' => false,
            'null' => false,
            'comment' => '確定フラグ',
            'after' => 'staff_id'
        ]);
        // 行番号nullを許可に変更
        $table->changeColumn('row_no', 'integer', [
            'default' => null,
            'null' => true,
            'comment' => '行番号'
        ]);

        // インデックス生成
        $table->addIndex(['vendor_cd', 'hacchu_date', 'seq_no']);

        $table->update();
    }

    public function down() {
        $table = $this->table('t_hacchu_rows');

        $table->removeIndex(['vendor_cd', 'hacchu_date', 'seq_no']);

        $table->renameColumn('seq_no', 'sub_no');

        $table->removeColumn('commit_flg');

        $table->changeColumn('row_no', 'integer', [
            'default' => null,
            'null' => false,
            'comment' => '行番号'
        ]);

        $table->addIndex([
            'hacchu_date',
            'row_no',
        ], ['unique' => true]);

        $table->update();
    }
}
