<?php

namespace App\Controller\Component\Lib\PrintPath;

use App\Controller\Component\Lib\PrintPath\PrintBaseInterface;
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\TableRegistry;

class PrintBase2 implements PrintBaseInterface
{
    private string $basePath;

    /**
     * @throws \Exception
     */
    public function __construct(int $printId)
    {
        $printersTable = TableRegistry::getTableLocator()->get('Printers');
        try {
            $printer = $printersTable->get($printId);
        } catch (RecordNotFoundException $e) {
            throw new \Exception("プリンターID({$printId})は不明です");
        }
        $this->basePath = $printer->get('path');
    }

    public function getBasePath(): string
    {
        return $this->basePath;
    }
}