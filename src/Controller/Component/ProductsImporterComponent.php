<?php
namespace App\Controller\Component;
use Cake\Log\Log;
use Cake\ORM\Locator\LocatorAwareTrait;
//use Cake\ORM\TableRegistry;
use League\Csv\CharsetConverter;
use League\Csv\Exception;
use League\Csv\Reader;

use Cake\Controller\Component;
use League\Csv\UnavailableStream;

class ProductsImporterComponent extends Component
{
    use LocatorAwareTrait;

    public function truncate()
    {
        $productsTable = $this->fetchTable('Products');

        try {
            $productsTable->getConnection()->transactional(function ($conn) use ($productsTable) {
                $sqls = $productsTable->getSchema()->truncateSql($productsTable->getConnection());
                foreach ($sqls as $sql) {
                    $productsTable->getConnection()->execute($sql);
                }
            });
        } catch (\Exception $e) {
            $this->log('商品マスタ truncate 実行エラー');
            $this->log($e->getMessage(), 'error');
        }
    }

    /**
     * @param $csvFile
     * @return int
     * @throws \Exception
     */
    public function import($csvFile): int
    {
        set_time_limit(0);

        try {
            $reader = Reader::createFromPath($csvFile, 'r');
            CharsetConverter::addTo($reader, 'SJIS-win', 'UTF-8');
            $records = $reader->getRecords();
        } catch (UnavailableStream | Exception $e) {
            throw new \Exception('CSVファイルが開けませんでした', 500, $e);
        }
        $productsTable = $this->fetchTable('Products');

        return $productsTable->getConnection()
            ->transactional(function ($conn) use ($productsTable, $records) {

            $importCount = 0;
            foreach($records as $index => $row) {
                $data = [
                    'cd' => $row[0],
                    'name' => $row[1],
                    'kana' => $row[2],
                    'category_cd' => $row[3],
                    'group_cd' => $row[4],
                    'class_cd' => '',
//                'class_cd' => $row[5],
                    'tantou_cd' => $row[5],
                    'kakou_flg' => 0,
                    'genryo_flg' => 0,
                    'disable_flg' => 0,
                ];

                /**** 2023-02-11 コメントアウト すべての商品マスタを取り込むよう変更
                // 商品マスタの商品コード 290000以上は取り込まない
                if ($row[0] >= 290000) continue;
                // コメントアウトここまで ***/

                $entity = $productsTable
                    ->find()
                    ->where(['cd' => $row[0]])
                    ->contain(false)
                    ->first();

                if ($entity) {
                    $entity = $productsTable->patchEntity($entity, $data);
                } else {
                    $entity = $productsTable->newEntity($data);
                }

                if ($productsTable->save($entity, ['atomic' => false])) {
                    $importCount++;
                } else {
                    $errors = $entity->getErrors();
                    $key1 = array_key_first($errors);
                    $key2 = array_key_first($errors[$key1]);
                    $message = $errors[$key1][$key2];
                    throw new \Exception(sprintf('%d行: %s', $index + 1, $message));
                }
            }

            return $importCount;
        });
    }
}
