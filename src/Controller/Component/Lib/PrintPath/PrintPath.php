<?php

namespace App\Controller\Component\Lib\PrintPath;

use App\Model\Entity\Printer;
use Cake\Core\Configure;

/**
 * 伝票印刷（CSV出力）のパスを取得するためのクラス
 */
class PrintPath
{
    /**
     * @var string
     */
    private string $basePath;

    private PrintBaseInterface $printBase;

    /**
     * @param int $centerId
     * @param string $locationCd
     * @return self
     * @throws \Exception
     */
    public static function create(int $centerId, string $locationCd = ''): self
    {
        if ((string)$centerId === '401' && (string)$locationCd === '1401004') {
            $centerId = '402';
        }
        return new PrintPath(new PrintBase($centerId));
    }

    /**
     * @param string $printId
     * @return self
     * @throws \Exception
     */
    public static function createFromPrintId(string $printId): self
    {
        return new PrintPath(new PrintBase2($printId));
    }

//    /**
//     * @param int $centerId
//     * @throws \Exception
//     */
//    public function __construct(int $centerId)
//    {
//        if (! $centerId) {
//            throw new \Exception('センターIDが指定されていません。');
//        }
//        Configure::load('seika_system');
//        $this->basePath = Configure::read('SeikaSystem.StoragePath.'.$centerId);
//    }

    public function __construct(PrintBaseInterface $printBase)
    {
        $this->printBase = $printBase;
    }

    /**
     * @param $outDir
     * @return string
     */
    public function getPath($outDir): string
    {
//        return $this->basePath
//            . DS
//            . $outDir;
        return $this->printBase->getBasePath() . DS . $outDir;
    }

    /**
     * 発注書印刷
     * @return string
     */
    public function getHacchushoPrintPath(): string
    {
        return $this->getPath('out01');
    }

    /**
     * 短冊印刷の出力パス
     * @return string
     */
    public function getTanzakuPrintPath(): string
    {
        return $this->getPath('out02');
    }

    /**
     * 棚卸入力画面での短冊印刷の出力パス
     * @return string
     */
    public function getTanaTanzakuPrintPath(): string
    {
        return $this->getPath('out03');
    }

    /**
     * 入荷検品時に出力される○表印刷出力パス
     * @return string
     */
    public function getMaruhyouPrintPath(): string
    {
        return $this->getPath('out04');
    }

    /**
     * 荷出表印刷の出力パス
     * @return string
     */
    public function getNidashihyouPrintPath(): string
    {
        return $this->getPath('out05');
    }

    /**
     * 集品表印刷の出力パス
     * @return string
     */
    public function getSyuhinhyouPrintPath(): string
    {
        return $this->getPath('out06');
    }

    /**
     * 持ち帰り伝票印刷の出力パス
     * @return string
     */
    public function getMochikaeriDenpyouPrintPath(): string
    {
        return $this->getPath('out07');
    }

    /**
     * 店別入荷情報
     * @return string
     */
    public function getMisebetsuNyukaJouhouPrintPath(): string
    {
        return $this->getPath('out08');
    }

    public function getIchibanaiSyuhinIdouhyouPrintPath(): string
    {
        return $this->getPath('out09');
    }

    /**
     * リフト出荷指示伝票印刷
     * @return string
     */
    public function getLiftSyukkaShiziPrintPath(): string
    {
        return $this->getPath('out12');
    }
}