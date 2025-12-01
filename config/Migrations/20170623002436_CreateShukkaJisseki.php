<?php
use Migrations\AbstractMigration;

class CreateShukkaJisseki extends AbstractMigration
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
        $table = $this->table('t_shukka_jisseki');
        $table->addColumn('bin_id', 'integer', [
            'comment' => '•Ö',
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('cd', 'integer', [
            'comment' => '¤•iº°ÄŞ',
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('tantou_cd', 'integer', [
            'comment' => '’S“–ƒR[ƒh',
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('kakou_kubun', 'integer', [
            'comment' => '‰ÁH‹æ•ª',
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('shukka_cd', 'integer', [
            'comment' => 'o‰×cd',
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('syukka_date', 'date', [
            'comment' => 'o‰×“ú',
            'default' => false,
            'null' => false,
        ]);
        $table->addColumn('irisuu', 'decimal', [
            'comment' => '“ü”',
            'default' => '0.00',
            'null' => false,
            'precision' => 4,
            'scale' => 2,
        ]);
        $table->addColumn('irisuu_tanni', 'string', [
            'comment' => '“ü”’PˆÊ',
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('zaiko_kei', 'integer', [
            'comment' => 'İŒÉŒv',
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('hacchu_kei', 'integer', [
            'comment' => '”­’Œv',
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('hacchu_number', 'text', [
            'comment' => '”­’',
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('store_number', 'text', [
            'comment' => '“X',
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('origin_id', 'integer', [
            'comment' => 'Y’nID',
            'default' => '0',
            'limit' => 11,
            'null' => true,
        ]);
        $table->addColumn('origin_name', 'string', [
            'comment' => 'Y’n–¼',
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('note', 'string', [
            'comment' => '”õl',
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->create();
    }
}
