<?php

namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\Controller\ComponentRegistry;
use Cake\ORM\TableRegistry;

/**
 * KeppinService component
 */
class KeppinServiceComponent extends Component
{
    public $components = [
        'LocationsService',
        'Excel'
    ];

    /**
     * 欠品発注データダウンロード
     * @param $query
     */
    public function downloadExcel($centerId, $syukkaDate)
    {
        $KeppinRowsTable = TableRegistry::getTableLocator()->get('KeppinRows');

//        $params = $KeppinRowsTable->filterParams(['center_id' => $centerId, 'syukka_date' => $syukkaDate]);
        $params = ['center_id' => $centerId, 'syukka_date' => $syukkaDate];

        $locations = $this->LocationsService->getLocations($centerId);

        // データ部
        $keppinRows = $KeppinRowsTable
            ->find('search', ['search' => $params])
            ->contain([
                'Deliveries',
                'Products',
                'Origins',
                'KeppinAllocations',
                'Vendors'
            ])
            ->all();

        $rowsArray = array_merge(
            [$this->_createHeaderRow($locations)],
            $this->_createBodyRows($keppinRows, $locations)
        );

        $this->Excel->export($rowsArray, '欠品データ.xlsx');
    }

    /**
     * @param $locations
     * @return array
     */
    private function _createHeaderRow($locations)
    {
        $headerCols = [
            '商品コード',
            '商品名',
            '産地CD',
            '産地名',
            '入数',
            'ベンダーCD',
            'ベンダー名',
            '便',
            '合計',
        ];

        foreach ($locations as $location) {
            if ($location->type == 1) {
                $headerCols[] = $location->name;
            } else {
                $headerCols[] = $location->no;
            }
        }

        return $headerCols;
    }

    /**
     * @param $keppinRows
     * @param $locations
     * @return array
     */
    private function _createBodyRows($keppinRows, $locations)
    {
        $retArray = [];
        foreach ($keppinRows as $keppinRow) {
            $row = [
                $keppinRow->product_cd,
                $keppinRow->has('product') ? $keppinRow->product->name : '',
                $keppinRow->origin_id,
                $keppinRow->has('origin') ? $keppinRow->origin->name : '',
                $keppinRow->irisuu,
                $keppinRow->vendor_cd,
                $keppinRow->has('vendor') ? $keppinRow->vendor->name : '',
                $keppinRow->delivery_id,
                array_reduce($keppinRow->keppin_allocations, function ($carry, $allocation) {
                    return $carry + $allocation->quantity;
                }, 0),
            ];

            foreach($locations as $location) {
                $row[] = $this->_allocationQuantity($keppinRow->keppin_allocations, $location);
            }

            $retArray[] = $row;
        }

        return $retArray;
    }

    /**
     * @param array $keppinAllocations
     * @param $location
     * @return string
     */
    private function _allocationQuantity(array $keppinAllocations, $location)
    {
        foreach($keppinAllocations as $allocation) {
            if ($allocation->location_cd === $location->cd) {
                return !empty($allocation->quantity) ? $allocation->quantity : '';
            }
        }
        return '';
    }
}
