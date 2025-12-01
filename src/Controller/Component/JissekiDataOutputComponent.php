<?php
/**
 * Created by PhpStorm.
 * User: soda1
 * Date: 2018/10/07
 * Time: 10:47
 */

namespace App\Controller\Component;

use App\Controller\Component\Lib\Jisseki\JissekiOutput;
use Cake\Controller\Component;
//use Cake\Error\FatalErrorException;

/**
 * Class JissekiDataOutputComponent
 * @package App\Controller\Component
 * @property \App\Controller\Component\CsvComponent $Csv
 */
class JissekiDataOutputComponent extends Component
{
    public $components = [
        'Csv'
    ];

    private $jissekiDataObjects = [];

    /**
     * @param array $config
     * @return void
     * @throws \Exception
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);
        if (!empty($config['jissekiDataClassName'])) {
            foreach((array)$config['jissekiDataClassName'] as $className) {
                $jissekiDataObject = new $className($this->Csv);

                if (!is_subclass_of($jissekiDataObject, JissekiOutput::class)) {
                    throw new \RuntimeException('実績データクラスではありません');
                }

                $this->jissekiDataObjects[] = $jissekiDataObject;
            }
        } else {
            throw new \Exception('実績データクラス名のオプションが未設定です');
        }
    }

    /**
     * @param string $centerId
     * @param string $outputDate
     * @return void
     */
    public function output(string $centerId, string $outputDate): void
    {
        foreach($this->jissekiDataObjects as $jissekiData) {

            $jissekiData->output($centerId, $outputDate);

        }
    }
}