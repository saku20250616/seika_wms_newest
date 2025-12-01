<?php

namespace App\Controller\Component\Lib\ImportPath;

use Cake\Core\Configure;

class ImportPath
{
    /**
     * @var string
     */
    private $basePath;

    /**
     * @param $centerId
     * @throws \Exception
     */
    public function __construct($centerId)
    {
        if (! $centerId) {
            throw new \Exception('センターIDが指定されていません。');
        }
        Configure::load('seika_system');
        $this->basePath = Configure::read('SeikaSystem.StoragePath.'.$centerId);
    }

//    public function getPath($outDir)
//    {
//        return $this->basePath
//            . DS
//            . sprintf("%03d", $this->centerId)
//            . DS
//            . $outDir;
//    }

    /**
     * @param string $importType
     * @return string
     * @throws \Exception
     */
    public function getFilePath(string $importType)
    {
        $filePath = Configure::read('SeikaSystem.Import.Path.'.$importType);
        if (!$filePath) {
            throw new \Exception('不明なインポート種別です');
        }
        return $this->basePath . DS . $filePath;
    }

    /**
     * 出荷実績データファイルのフルパス取得
     * @return string
     * @throws \Exception
     */
    public function getProductsImportPath()
    {
        return $this->getFilePath('PRODUCTS');
    }

    /**
     * 棚卸実績データファイルのフルパス取得
     */
    public function getTanaoroshiImportPath()
    {
        return $this->getFilePath('TANAOROSHI');
    }

    /**
     * 欠品データファイルのフルパス取得
     * @return string
     * @throws \Exception
     */
    public function getKeppinImportPath()
    {
        return $this->getFilePath('KEPPIN');
    }

    /**
     * 振分データファイルのフルパス取得
     * @return string
     * @throws \Exception
     */
    public function getFuriwakeImportPath()
    {
        return $this->getFilePath('FURIWAKE');
    }

    /**
     * 店舗発注データファイルのフルパス取得
     * @return string
     * @throws \Exception
     */
    public function getStoreOrdersImportPath()
    {
        return $this->getFilePath('STORE_ORDERS');
    }
}