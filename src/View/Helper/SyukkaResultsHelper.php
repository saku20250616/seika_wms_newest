<?php
namespace App\View\Helper;

use Cake\View\Helper;

class SyukkaResultsHelper extends Helper
{
    private $results = [];

    public function setResults($results)
    {
        $this->results = $results;
    }

    public function getTotal($deliveryId, $locationCd, $typeId)
    {
        if ($entity = $this->findEntity($deliveryId, $locationCd, $typeId))
        {
            return $entity->total;
        }
        return 0;
    }

    public function getCount($deliveryId, $locationCd, $typeId)
    {
        if ($entity = $this->findEntity($deliveryId, $locationCd, $typeId))
        {
            return $entity->count;
        }
        return 0;
    }

    private function findEntity($deliveryId, $locationCd, $typeId)
    {
        foreach($this->results as $entity) {
            if ($this->same($entity, $deliveryId, $locationCd, $typeId)) {
                return $entity;
            }
        }
        return false;
    }

    private function same($entity, $deliveryId, $locationCd, $typeId)
    {
        return $entity->delivery_id === $deliveryId
            && $entity->from_location_cd === $locationCd
            && $entity->type_id === $typeId;
    }

    public function sumSyukkaShiziCounts($entities, $centerId = null, $deliveryId = null) {
        $total = 0;
        foreach($entities as $entity) {
            if (($centerId === null || $entity->center_id === $centerId) &&
                ($deliveryId === null || $entity->delivery_id === $deliveryId)) {
                $total += $entity->count;
            }
        }
        return $total;
    }

    public function sumSyukkaShiziTotals($entities, $centerId = null, $deliveryId = null) {
        $total = 0;
        foreach($entities as $entity) {
            if (($centerId === null || $entity->center_id === $centerId) &&
                ($deliveryId === null || $entity->delivery_id === $deliveryId)) {
                $total += $entity->total;
            }
        }
        return $total;
    }

    /**
     * 出荷指示件数
     * @param $entities
     * @param $centerId
     * @param $deliveryId
     * @return int
     */
    public function syukkaShiziCount($entities, $centerId, $deliveryId = null)
    {
        foreach($entities as $entity) {
            if ($entity->center_id === $centerId && ($deliveryId === null || $entity->delivery_id === $deliveryId)) {
                return $entity->count;
            }
        }
        return 0;
    }

    /**
     * 出荷指示ケース数 C/S
     * @param $entities
     * @param $centerId
     * @param $deliveryId
     * @return int
     */
    public function syukkaShiziTotal($entities, $centerId, $deliveryId = null)
    {
        foreach($entities as $entity) {
            if ($entity->center_id === $centerId && ($deliveryId === null || $entity->delivery_id === $deliveryId)) {
                return $entity->total;
            }
        }
        return 0;
    }
}