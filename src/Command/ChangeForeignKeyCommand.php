<?php
namespace App\Command;

use Cake\Console\Arguments;
use Cake\Console\Command;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\Core\Configure;
use Cake\Datasource\ConnectionManager;

/**
 * ChangeForeignKey command.
 */
class ChangeForeignKeyCommand extends Command
{
    const FROM_DB = 'seika_fukuoka';
    const TO_DB = 'default';

    /**
     * Hook method for defining this command's option parser.
     *
     * @see https://book.cakephp.org/3.0/en/console-and-shells/commands.html#defining-arguments-and-options
     *
     * @param \Cake\Console\ConsoleOptionParser $parser The parser to be defined
     * @return \Cake\Console\ConsoleOptionParser The built parser.
     */
    public function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
//        $parser = parent::buildOptionParser($parser);

        $parser->addArgument('table', [
            'help' => 'テーブル(外部から参照されるほう)'
        ]);

        return $parser;
    }

    /**
     * Implement this method with your command's logic.
     *
     * @param \Cake\Console\Arguments $args The command arguments.
     * @param \Cake\Console\ConsoleIo $io The console io
     * @return null|int The exit code or null for success
     */
    public function execute(Arguments $args, ConsoleIo $io)
    {
        Configure::load('import_other');
        $conn = ConnectionManager::get('default');

        $table = $args->getArgument('table');

        $changeSettings = Configure::read("{$table}.belongs");

        if (!is_array($changeSettings)) {
            $io->error("指定テーブルレコードを参照している外部キーの情報がありません");
            $this->abort();
        }

        foreach($changeSettings as $relatedTable => $foreignKeys) {
            foreach((array)$foreignKeys as $foreignKey) {
                $sql =<<<END_OF_SQL
                    UPDATE {$relatedTable} a
                    LEFT JOIN export_table_records b
                    ON b.table_name='{$table}' AND a.{$foreignKey}=b.orig_id
                    SET a.{$foreignKey}=b.new_id
                    WHERE a.center_id='401' AND b.new_id IS NOT NULL        
END_OF_SQL;
                $result = $conn->execute($sql);

                $io->info(sprintf("%sテーブルの%s外部キーを更新しました。(%d件)", $relatedTable, $foreignKey, $result->rowCount()));
            }
        }
    }
}
