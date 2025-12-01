<?php

namespace App\Controller\Component\Lib\PrintPath;

use App\Controller\Component\Lib\PrintPath\PrintBaseInterface;
use Cake\Core\Configure;
use Symfony\Component\Config\Definition\Exception\Exception;

class PrintBase implements PrintBaseInterface
{
    /**
     * @var string
     */
    private mixed $basePath;

    /**
     * @param int $centerId
     */
    public function __construct(int $centerId)
    {
        Configure::load('seika_system');
        $this->basePath = Configure::read('SeikaSystem.StoragePath.'.$centerId);
        if (!is_scalar($this->basePath)) {
            throw new Exception("エリアID({$centerId})の印刷出力先が不明です");
        }
    }

    public function getBasePath(): string
    {
        return $this->basePath;
    }
}