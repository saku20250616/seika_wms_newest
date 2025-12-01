<?php
/**
 * Created by PhpStorm.
 * User: soda
 * Date: 2017/09/11
 * Time: 9:37
 */

namespace App\Exception;

use Cake\Core\Exception\Exception;


class AppImportErrorException extends \Cake\Core\Exception\CakeException
{
    private $rowData = null;

    public function __construct($message, $rowData, $code = 500, $previous = null)
    {
        $this->rowData = $rowData;
        $message = 'インポートエラー:' . $message;

        parent::__construct($message, $code, $previous);
    }

    public function getRowData()
    {
        return $this->rowData;
    }
}