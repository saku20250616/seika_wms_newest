<?php
namespace App\Util\Functions {

    function array_index_of($array, $closure) {
        foreach($array as $i => $data) {
            if ($closure($data)) {
                return $i;
            }
        }
        return -1;
    }

}