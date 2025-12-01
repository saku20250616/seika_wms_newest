<?php
use Migrations\AbstractMigration;

class AlterSyukkaShiziAllocations extends AbstractMigration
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
        $table = $this->table('t_syukka_shizi_allocations');
        $table->changeColumn('quantity', 'integer', [
            'default' => null,
            'null' => true,
            'comment' => '数量',
        ]);
        $table->update();
    }
}
