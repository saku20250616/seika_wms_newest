<?php
use Migrations\AbstractMigration;

class AlterHacchu extends AbstractMigration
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
        $table = $this->table('t_hacchu');
        $table->removeIndex(['hacchu_date', 'hacchu_no']);
        $table->removeColumn('vendor_id');
        $table->removeColumn('bikou');
        $table->removeColumn('status');
        $table->removeColumn('nyuka_date');
        $table->removeColumn('hacchu_no');

        $table->addColumn('vendor_cd', 'string', [
            'length' => 4,
            'default' => null,
            'null' => false,
            'comment' => 'ベンダーCD',
            'after' => 'id',
        ]);
        $table->addColumn('seq_no', 'integer', [
            'default' => null,
            'null' => false,
            'comment' => '採番',
            'after' => 'hacchu_date'
        ]);
        $table->addIndex(['vendor_cd', 'hacchu_date', 'seq_no'], ['unique' => true]);
        $table->update();
    }

    public function down()
    {
        $table = $this->table('t_hacchu');

        $table->removeIndex(['vendor_cd', 'hacchu_date', 'seq_no']);
        $table->removeColumn('vendor_cd');
        $table->removeColumn('seq_no');

        $table
            ->addColumn('hacchu_no', 'integer', [
                'comment' => '発注No',
                'default' => null,
                'limit' => 11,
                'null' => false,
                'after' => 'hacchu_date',
            ])
            ->addColumn('vendor_id', 'integer', [
                'comment' => '仕入先ID',
                'default' => '0',
                'limit' => 11,
                'null' => false,
                'after' => 'hacchu_no'
            ])
            ->addColumn('nyuka_date', 'date', [
                'comment' => '入荷日',
                'default' => null,
                'limit' => null,
                'null' => true,
                'after' => 'vendor_id'
            ])
            ->addColumn('status', 'integer', [
                'comment' => 'ステータス',
                'default' => '0',
                'limit' => 11,
                'null' => false,
                'after' => 'staff_id',
            ])
            ->addColumn('bikou', 'string', [
                'comment' => '備考',
                'default' => null,
                'limit' => 50,
                'null' => true,
                'after' => 'status',
            ])
            ->addIndex(['hacchu_date', 'hacchu_no']);

        $table->update();
    }
}
