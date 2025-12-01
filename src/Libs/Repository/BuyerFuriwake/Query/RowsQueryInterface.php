<?php

namespace App\Libs\Repository\BuyerFuriwake\Query;

use Cake\ORM\Query;

interface RowsQueryInterface
{
    public function getRows(array $options): Query;
}