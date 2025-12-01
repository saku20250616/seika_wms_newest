<?php

namespace App\Command;

use Cake\Console\Arguments;
use Cake\Console\Command;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\Core\Configure;
use Cake\Datasource\ConnectionManager;

/**
 * Unify table command.
 * テーブル統合コマンド
 */
class UnifyTableCommand extends Command
{
    const FROM_DB = 'seika_fukuoka';
    const TO_DB = 'default';
    // 統合される側のセンターID
    const UNIFIED_CENTER_ID = '401';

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
            'help' => '統合するテーブル名'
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

        $connFrom = ConnectionManager::get(self::FROM_DB);

        $connTo = ConnectionManager::get(self::TO_DB);

        // 統合するテーブル名
        $tableName = $args->getArgument('table');
        // 統合するテーブルと関連(hasMany)するテーブル
        $hasManyTable = Configure::read("{$tableName}.has_many");
        // 統合されるほうのセンターID
        $fromCenterId = self::UNIFIED_CENTER_ID;

        $columns = Configure::read("{$tableName}.columns");

        if ($hasManyTable) {
            $insertQuery = $this->insertHasManyString($hasManyTable);
        }

        // レコード取得
        $query = $connFrom
            ->newQuery()
            ->select('*')
            ->from($tableName)
            ->order(['id' => 'ASC']);

        if (! Configure::read("{$tableName}.not_has_center_id")) {
            $query->where(['center_id', $fromCenterId]);
        }

        // 関連テーブル取得


        $connTo->begin();

        foreach ($query as $row) {
            $origId = $row['id'];

            $result = $connTo->insert($tableName, self::makeData($columns, $row));
            $newId = $result->lastInsertId();

            // 新旧のid対応を保存
            $connTo->insert('export_table_records', [
                'table_name' => $tableName,
                'orig_id' => $origId,
                'new_id' => $newId
            ]);

            if ($hasManyTable) {
                // 関連テーブルをINSERT
                $connTo->execute(
                    sprintf($insertQuery, $newId),
                    [$origId],
                    ['integer']
                );
            }
        }

        $connTo->commit();

        return 0;
    }

    private static function makeData(&$columns, &$row)
    {
        $data = [];

        foreach ($columns as $column) {
            $data[$column] = $row[$column];
        }

        return $data;
    }

    private function insertHasManyString($hasManyTable)
    {
        $fromDb = self::FROM_DB;
        $toDb = self::TO_DB;

        $columns = Configure::read("{$hasManyTable}.columns");

        $columnsText1 = implode(',', $columns);
        $columnsText2 = implode(',', array_slice($columns, 1));

        return <<<END_OF_SQL
            INSERT INTO `{$toDb}`.`{$hasManyTable}`
            (
                {$columnsText1}
            )
            SELECT
                '%s',
                {$columnsText2}
            FROM `{$fromDb}`.`{$hasManyTable}`
            WHERE {$columns[0]}=?
END_OF_SQL;
    }
}
