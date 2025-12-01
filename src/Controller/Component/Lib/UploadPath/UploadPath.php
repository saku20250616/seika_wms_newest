<?php

namespace App\Controller\Component\Lib\UploadPath;

use Cake\Core\Configure;

class UploadPath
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
//        $this->centerId = $centerId;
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
     * @param string $fileName
     * @return string
     */
    public function getFilePath(string $fileName)
    {
        return $this->basePath . DS . $fileName;
    }

    /**
     * 出荷実績データファイルのアップ先フルパス取得
     * @return string
     */
    public function getSyukkaJissekiDataFilePath()
    {
        $filePath = Configure::read('SeikaSystem.Upload.Path.SyukkaJisseki');
        return $this->getFilePath($filePath);
    }

    /**
     * 棚卸実績データファイルのアップ先フルパス取得
     */
    public function getTanaJissekiDataFilePath()
    {
        $filePath = Configure::read('SeikaSystem.Upload.Path.TanaJisseki');
        return $this->getFilePath($filePath);
    }
}