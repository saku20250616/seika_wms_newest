<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/08/05
 * Time: 11:37
 */

namespace App\Controller\Component\Lib\Import\Loader;

use App\Controller\Component\Lib\Import\Parser\Parser;

/**
 * @property Loader loader
 * @property Parser parser
 */
class ImportFileReader
{
    private $loader;
    private $parser;

    /**
     * FuriwakeCsvFileLoader constructor.
     *
     * @param Loader $loader
     * @param Parser $parser
     */
    public function __construct(Loader $loader, Parser $parser)
    {
        $this->loader = $loader;
        $this->parser = $parser;
    }

    /**
     * 振分データCSVファイルから振分データ配列を生成する
     *
     * @param string $filePath インポートファイルパス
     * @param array $options
     * @return array 振分データ配列
     */
    public function toArray($filePath)
    {
        $rawDataArray = $this->loader->load($filePath);

        $retArray = [];

        foreach ($rawDataArray as $i => $rawData) {
            $data = $this->parser->parse($rawData, $i);

            if ($data !== false) {
                $retArray[] = $data;
            }
        }

        return $retArray;
    }
}