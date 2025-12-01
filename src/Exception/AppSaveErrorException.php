<?php

namespace App\Exception;

use Cake\Core\Exception\Exception;

class AppSaveErrorException extends \Cake\Core\Exception\CakeException
{
    protected $errors = array();

    public function __construct($message, $errors = array(), $code = 500, $previous = null)
    {
        $this->errors = $errors;
        parent::__construct($message, $code, $previous);
    }

    public function errors()
    {
        return $this->errors;
    }

}