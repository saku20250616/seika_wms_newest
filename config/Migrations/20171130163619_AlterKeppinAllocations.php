<?php
use Migrations\AbstractMigration;

class AlterKeppinAllocations extends AbstractMigration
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
        $table = $this->table('t_keppin_allocations');
        $table->changeColumn('quantity', 'integer', [
            'comment' => '数量',
            'null' => true,
            'default' => null,
        ]);
        $table->update();
    }
}
