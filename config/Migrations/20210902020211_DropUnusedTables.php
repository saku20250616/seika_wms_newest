<?php
use Migrations\AbstractMigration;

class DropUnusedTables extends AbstractMigration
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
        $this->table('t_furiwake')->drop();
        $this->table('t_hacchu')->drop();
        $this->table('t_hacchu_lacks')->drop();
        $this->table('t_shukka_jisseki')->drop();
        $this->table('t_sort_files')->drop();
        $this->table('t_tana')->drop();
        $this->table('m_warehouses')->drop();
    }
}
