<?php

namespace App\Controller\Component;

use App\Controller\Component\Lib\Import\Factory\StoreOrderDataLoaderFactory;
use App\Controller\Component\Lib\Import\Factory\TanaDataLoaderFactory;
use App\Controller\Component\Lib\ImportPath\ImportPath;
use App\Exception\AppDataImportErrorException;
use App\Exception\AppImportErrorException;
use App\Exception\AppSaveErrorException;
use App\Model\Table\FuriwakeRowsTable;
use App\Model\Table\StoreOrdersTable;
use App\Model\Table\SyukkaShiziRowsTable;
use App\Model\Table\TanaRowsTable;
use Cake\Controller\Component;
use Cake\Core\Configure;
use Cake\Log\Log;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\TableRegistry;
use Cake\Utility\Hash;
use Symfony\Component\Filesystem\Exception\FileNotFoundException;


/**
 * HacchuService component
// * @property TanaRowsTable TanaRows
// * @property FuriwakeRowsTable FuriwakeRows
// * @property SyukkaShiziRowsTable SyukkaShiziRows
 * @property FuriwakeServiceComponent FuriwakeService
 * @property ProductsImporterComponent ProductsImporter
 * @property LocationsServiceComponent LocationsService
 * @property VendorsServiceComponent VendorsService
 */
class ImportServiceComponent extends Component
{
    use LocatorAwareTrait;

    public $components = [
        'Csv',
        'LocationsService',
        'FuriwakeService',
        'ProductsImporter',
        'VendorsService',
    ];

    // インポートファイルパス
    private $tanaTxtPath;       // 棚卸データ
    private $furiwakeCsvPath;   // 振分指示データ
    private $keppinCsvPath;     // 買付指示データ
    private $productsCsvPath;   // 商品データ

    private $zaikoVendorCd;     // 本部在庫ベンダーCD

    /**
     * @var ImportPath
     */
    private $importPath;
    /**
     * @var string
     */
    private $centerId;          // センターID
    /**
     * @var string
     */
    private $syukkaDate;

    /**
     * @param array $config
     * @return void
     * @throws \Exception
     */
    public function initialize(array $config): void
    {
        Configure::load('seika_system');

//        $this->tanaTxtPath = Configure::read('SeikaSystem.import.path.TANAOROSHI');
//        $this->furiwakeCsvPath = Configure::read('SeikaSystem.import.path.FURIWAKE');
//        $this->productsCsvPath = Configure::read('SeikaSystem.import.path.PRODUCTS');
//        $this->keppinCsvPath = Configure::read('SeikaSystem.import.path.KEPPIN');

        if (isset($config['center_id'])) {
            $this->centerId = $config['center_id'];
            $this->setImportPath($config['center_id']);
        }
        if (isset($config['syukka_date'])) {
            $this->syukkaDate = $config['syukka_date'];
        }

        $vendorCds = Configure::read('SeikaSystem.vendor.zaiko_cd');
        $this->zaikoVendorCd = $vendorCds['001'];

//        $this->TanaRows = TableRegistry::getTableLocator()->get('TanaRows');
//        $this->FuriwakeRows = TableRegistry::getTableLocator()->get('FuriwakeRows');
//        $this->SyukkaShiziRows = TableRegistry::getTableLocator()->get('SyukkaShiziRows');
    }

    /**
     * センター指定
     * データインポートする際のディレクトリ判定のため事前にこのメソッドが呼ばれる必要がある
     * @param $centerId
     * @throws \Exception
     */
    public function setImportPath($centerId): void
    {
        $this->importPath = new ImportPath($centerId);
    }

    /**
     * @return int
     * @throws \Exception
     */
    public function importProductsData(): int
    {
        if (! $this->existsProductsCsv()) {
            throw new FileNotFoundException('商品CSVがありません');
        }

        $this->ProductsImporter->truncate();

        return $this->ProductsImporter->import($this->importPath->getProductsImportPath());
    }

    /**
     * @param $centerId
     * @param $tanaDate
     * @return int
     * @throws \Exception
     */
    public function importTanaRowsData($centerId, $tanaDate = null): int
    {
        if (! $this->existsTanaTxt()) {
//            throw new FileNotFoundException('棚卸データCSVがありません');
            return 0;
        }

        if (! $tanaDate) {
            $tanaDate = date("Y-m-d");
        }

        $vendorCds = Configure::read('SeikaSystem.vendor.zaiko_cd');

        $params = [
            'center_id' => $centerId,
            'location_cd' => $this->LocationsService->getHonbuLocationCd($centerId),
            'date' => $tanaDate,
            'vendor_cd' => $vendorCds['001'],   // 本部在庫のベンダーCD
        ];

        return $this->importTanaRows($this->importPath->getTanaoroshiImportPath(), $params);
    }

    /**
     * @param int $centerId
     * @param bool $keppinFlg
     * @return array
     * @throws \Exception
     */
    public function importFuriwakeRowsData(int $centerId, bool $keppinFlg = false): array
    {
        $params = [
            'center_id' => $centerId
        ];

        if (!$keppinFlg) {
            if (! $this->existsFuriwakeCsv()) {
                throw new FileNotFoundException('振分データCSVが見つかりません');
            }
        } else {
            if (! $this->existsKeppinCsv()) {
                throw new FileNotFoundException('買付データCSVが見つかりません');
            }
        }

//        $csvPath = $keppinFlg ? $this->keppinCsvPath : $this->furiwakeCsvPath;
        $csvPath = $keppinFlg ?
            $this->importPath->getKeppinImportPath() :
            $this->importPath->getFuriwakeImportPath();

        return $this->importFuriwakeRows($csvPath, $params, $keppinFlg);
    }

    /**
     * @param $centerId
     * @return bool
     * @throws \Exception
     */
    public function importEarlyData($centerId): bool
    {
        $vendorCds = Configure::read('SeikaSystem.vendor.zaiko_cd');

        // 本部のロケーションCD
        $params = [
            'center_id' => $centerId,
            'location_cd' => $this->LocationsService->getHonbuLocationCd($centerId),
            'date' => date("Y-m-d"),
            'vendor_cd' => $vendorCds['001'],   // 本部在庫のロケーションコード
        ];

        try {
            $imported = false;

            if ($this->existsProductsCsv()) {
                $this->ProductsImporter->import($this->importPath->getProductsImportPath());
                unlink($this->productsCsvPath);
                $imported = true;
            }

            if ($this->existsTanaTxt()) {
                // 棚卸データインポート
                $this->importTanaRows($this->importPath->getTanaoroshiImportPath(), $params);
                unlink($this->tanaTxtPath); // 削除
                $imported = true;
            }

            if ($this->existsFuriwakeCsv()) {
                // 振分データインポート
                $furiwakeRowIdArray = $this->importFuriwakeRows($this->importPath->getFuriwakeImportPath(), $params);
                unlink($this->furiwakeCsvPath);

                //振分データをもとに出荷指示生成
                $this->saveSyukkaShiziRows($furiwakeRowIdArray);

                $imported = true;
            }

            if (!$imported) {
                throw new AppDataImportErrorException("取込データがありません");
            }
        } catch (AppDataImportErrorException $e) {
            $this->log($e->getMessage(), 'error');
            throw $e;

        }catch (AppSaveErrorException $e) {
            $this->log($e->getMessage(), 'error');
            $this->log($e->errors(), 'error');

            throw $e;
        }

        return true;
    }

    /**
     * @return bool
     */
    public function existsTanaTxt(): bool
    {
        return file_exists($this->importPath->getTanaoroshiImportPath());
    }

    /**
     * @return void
     */
    public function removeTanaTxt(): void
    {
        if ($this->existsTanaTxt()) {
//            unlink($this->tanaTxtPath);
            unlink($this->importPath->getTanaoroshiImportPath());
        }
    }

    /**
     * @return bool
     * @throws \Exception
     */
    public function existsFuriwakeCsv(): bool
    {
        return file_exists($this->importPath->getFuriwakeImportPath());
    }

    /**
     * @return void
     * @throws \Exception
     */
    public function removeFuriwakeCsv(): void
    {
        if ($this->existsFuriwakeCsv()) {
            unlink($this->importPath->getFuriwakeImportPath());
        }
    }

    /**
     * @return bool
     * @throws \Exception
     */
    public function existsProductsCsv(): bool
    {
        return file_exists($this->importPath->getProductsImportPath());
    }

    /**
     * @return void
     * @throws \Exception
     */
    public function removeProductsCsv(): void
    {
        if ($this->existsProductsCsv()) {
            unlink($this->importPath->getProductsImportPath());
        }
    }

    /**
     * @return bool
     * @throws \Exception
     */
    public function existsKeppinCsv(): bool
    {
        return file_exists($this->importPath->getKeppinImportPath());
    }

    /**
     * @return void
     * @throws \Exception
     */
    public function removeKeppinCsv(): void {
        if ($this->existsKeppinCsv()) {
            unlink($this->importPath->getKeppinImportPath());
        }
    }

    /**
     * 店舗振分データファイルが存在するか
     * @return bool
     * @throws \Exception
     */
    public function existsStoreOrdersCsv(): bool
    {
        return file_exists($this->importPath->getStoreOrdersImportPath());
    }

    /**
     * 店舗振分データファイルの削除
     * @return void
     * @throws \Exception
     */
    public function removeStoreOrdersCsv(): void
    {
        if ($this->existsStoreOrdersCsv()) {
            unlink($this->importPath->getStoreOrdersImportPath());
        }
    }


    /**
     * @param String $tanaTxt
     * @param array $params
     * @return int
     * @throws \Exception
     */
    private function importTanaRows(string $tanaTxt, array $params): int
    {
        $factory = new TanaDataLoaderFactory($this->LocationsService, $this->VendorsService);

        $loader = $factory->create($params['date']);

        $tanaDataArray = $loader->load($tanaTxt);

        $entities = $this->fetchTable('TanaRows')
            ->newEntities($tanaDataArray);

        if ($this->fetchTable('TanaRows')->saveMany($entities) === false) {
            foreach($entities as $entity) {
                if ($entity->getErrors()) {
                    $this->log(var_export($entity->getErrors(), true), 'error');
                }
            }
            throw new AppSaveErrorException('棚卸CSVのインポートエラーです');
        }
        return count($entities);
    }

    /**
     * 振分データのインポート処理
     * @param string $furiwakeCsv 振分CSVのパス
     * @param array $params インポートパラメータ
     * @param bool $keppinFlg 欠品振分データの場合はtrueを指定
     * @return array 配列
     * @throws \App\Exception\AppSaveErrorException
     * @throws \Exception
     */
    public function importFuriwakeRows(string $furiwakeCsv, array $params, bool $keppinFlg = false): array
    {
        $centerId = $params['center_id'];

        $furiwakeDataArray = $this->FuriwakeService->createFuriwakeRowDataArrayFromCSV($centerId, $furiwakeCsv, $keppinFlg);

        $entities = $this->fetchTable('FuriwakeRows')
            ->newEntities($furiwakeDataArray, ['associated' => ['FuriwakeAllocations']]);

        $results = $this->fetchTable('FuriwakeRows')->saveMany($entities);
        if ($results === false) {
            $errors = [];
            foreach ($entities as $i => $entity) {
                if ($entity->getErrors()) {
                    $errors[$i] = $entity->getErrors();
                    $this->log(sprintf("%d行", $i + 1), 'error');
                    $this->log($entity, 'error');
                }
            }
            $dataType = $keppinFlg ? "振分データ" : "欠品振分データ";
            $this->log(var_export($errors, true), 'error');
            throw new AppSaveErrorException($dataType . 'のインポートエラー', $errors);
        }

        return Hash::extract($results, '{n}.id');
    }

    /**
     * @param array $furiwakeRowIdArray
     * @param bool $createKeppinRowFlg
     * @return void
     * @throws \Exception
     */
    public function saveSyukkaShiziRows(array $furiwakeRowIdArray, bool $createKeppinRowFlg = false): void
    {
        // 市場持ち帰りの出荷指示生成時に、持帰入荷予定レコードを生成するイベントをアタッチ
        $eventManager = $this->fetchTable('SyukkaShiziRows')->getEventManager();
        $NyukaYoteiRowsTable = $this->fetchTable('NyukaYoteiRows');

        $eventManager->on('Model.afterSave', [$NyukaYoteiRowsTable, 'callbackSaveMochikaeriYoteiRow']);

        $this->fetchTable('FuriwakeRows')
            ->getConnection()
            ->transactional(function () use ($furiwakeRowIdArray, $createKeppinRowFlg) {

                $furiwakeRows = $this->_getTargetFuriwakeRows($furiwakeRowIdArray);

//              foreach ($furiwakeRowIdArray as $furiwakeRowId) {
//                  $furiwakeRow = $this->FuriwakeRows->get($furiwakeRowId, ['contain' => ['FuriwakeAllocations']]);
                foreach($furiwakeRows as $furiwakeRow) {

                    if ($furiwakeRow->processed) continue;

                    $syukkaShiziRows = $this->FuriwakeService->createSyukkaShiziRowsByFuriwakeRow($furiwakeRow, $createKeppinRowFlg); // 第2引数にfalseで欠品レコード未作成

                    if ($syukkaShiziRows) {
                        foreach ($syukkaShiziRows as $i => $syukkaShiziRow) {
                            if (!$this->fetchTable('SyukkaShiziRows')->save($syukkaShiziRow)) {
                                $this->log($furiwakeRow, 'error');
                                $this->log($syukkaShiziRow, 'error');
                                $this->log($syukkaShiziRow->getErrors(), 'error');
                                throw new AppSaveErrorException("出荷指示レコード保存エラー", $syukkaShiziRow->getErrors());
                            }
                        }
                    }

                    $this->fetchTable('FuriwakeRows')->patchEntity($furiwakeRow, ['processed' => date('Y-m-d H:i:s')]);

                    if (!$this->fetchTable('FuriwakeRows')->save($furiwakeRow)) {
                        throw new AppSaveErrorException('振分レコード更新エラー', $furiwakeRow->getErrors());
                    }
                }
                return true;
            });
    }

    /**
     * 振分レコードを取得
     * 出荷コード=1が優先で先に処理されるように並び替え
     * @param array $furiwakeRowIds
     * @return mixed
     */
    private function _getTargetFuriwakeRows(array $furiwakeRowIds)
    {
        $query = $this->fetchTable('FuriwakeRows')->find();

        return $query
            ->enableAutoFields()
            ->select([
                'origin_order' => $query->expr()
                    ->case()
                    ->when($query->expr()->add(['origin_id <>' => 0]))
                    ->then($query->expr()->add('FuriwakeRows.origin_id'))
                    ->else(9999)
            ])
            ->where([
                'FuriwakeRows.id IN' => $furiwakeRowIds
            ])
            ->contain(['FuriwakeAllocations'])
            ->order([
                'FuriwakeRows.delivery_id' => 'ASC',
                'FuriwakeRows.product_cd' => 'ASC',
                'FuriwakeRows.irisuu' => 'ASC',
                'origin_order' => 'ASC',
                'FuriwakeRows.syukka_cd' => 'ASC',
                'FuriwakeRows.id' => 'ASC'
            ]);
    }

    /**
     * 店舗振分データインポート
     * @throws \Exception
     */
    public function importStoreOrders()
    {

        if ($this->existsStoreOrdersCsv() === false) {
            throw new FileNotFoundException('店舗振分けデータがありません');
        }
        $storeOrdersLoaderFactory = new StoreOrderDataLoaderFactory($this->LocationsService);
        $loader = $storeOrdersLoaderFactory->create($this->centerId, $this->syukkaDate);

        $data = $loader->load($this->importPath->getStoreOrdersImportPath());

        $storeOrdersTable = TableRegistry::getTableLocator()->get('StoreOrders');
        $storeOrderEntities = $storeOrdersTable->newEntities($data, ['associated' => ['StoreOrderAllocations']]);

        $results = $storeOrdersTable->saveMany($storeOrderEntities);

        if ($results === false) {
            $allErrors = [];
            Log::error('店舗振分データインポートエラー');
            foreach ($storeOrderEntities as $i => $entity) {
                $errors = $entity->getErrors();
                if ($errors) {
                    Log::error(sprintf("%d行目", $i + 1));
                    Log::error($errors);
                    $allErrors[] = $errors;
                }
            }
            throw new AppSaveErrorException('店舗発注データのインポートでエラーが発生しました', $allErrors);
        }

        return Hash::extract($results, '{n}.id');
    }
}
