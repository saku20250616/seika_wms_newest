<?php

namespace App\Controller;

use App\Controller\AppController;
use Cake\Log\Log;
use Cake\ORM\TableRegistry;

/**
 * @property \App\Controller\Component\LocationsServiceComponent $LocationsService
 * @property \App\Controller\Component\ExcelComponent $Excel
 */
class MochiageShiziController extends AppController
{
//    private $targetVendorCds = [
//        '0373'      // 広印広島青果(株)
//    ];
    private $targetVendorCds = [];

    /**
     * @return void
     * @throws \Exception
     */
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('CheckArea', [
            'action' => ['form']
        ]);
        $this->loadComponent('Masters', ['action' => ['form']]);
        $this->loadComponent('LocationsService');
        // ベンダー設定で持上フラグがオンのベンダーCDを配列で取得
        $this->targetVendorCds = TableRegistry::getTableLocator()->get('Vendors')
            ->find()
            ->where(['general_flg2' => true])
            ->order('cd')
            ->all()
            ->map(function ($vendor) {
                return $vendor->cd;
            })
            ->toArray();
    }

    public function index()
    {
        $params = $this->request->getQueryParams();
        $syukkaShiziRows = $this->getSyukkaShiziRows($params);

        $this->set(compact('syukkaShiziRows'));;
        $this->viewBuilder()->setOption('serialize', 'syukkaShiziRows');
    }

    /**
     * @return void
     */
    public function form()
    {
    }

    /**
     * @throws \PhpOffice\PhpSpreadsheet\Exception
     */
    public function download(): void
    {
        $this->loadComponent('Excel');
        $params = $this->request->getData();
        $data = $this->getDownloadRawData($params);
        $this->Excel->export($data, '持上指示商品.xlsx');
    }

    /**
     * @return array|\Cake\ORM\Query
     */
    private function getSyukkaShiziRows(array $params): array|\Cake\ORM\Query
    {
        $syukkaShiziRowsTable = TableRegistry::getTableLocator()->get('SyukkaShiziRows');
//        $honbuLocationCd = $this->LocationsService->getHonbuLocationCd($params['center_id']);
        $query = $syukkaShiziRowsTable
            ->find('search', ['search' => [
                'center_id' => $params['center_id'],
                'syukk_date' => $params['date'],
                'vendor_cd' => $params['vendor_cd'] ?? $this->targetVendorCds,
            ]])
            ->contain(['Products', 'Origins', 'Allocations', 'Vendors', 'Deliveries'])
            ->matching('NyukaYoteiRows', function ($q) use ($params/*, $honbuLocationCd */) {
                return $q->where([
                    'NyukaYoteiRows.center_id' => $params['center_id'],
                    'NyukaYoteiRows.nyuka_yotei_date' => $params['date'],
//                    'NyukaYoteiRows.location_cd' => $honbuLocationCd,
                    'NyukaYoteiRows.vendor_cd IN' => !empty($params['vendor_cd']) ? (array)$params['vendor_cd'] : $this->targetVendorCds,
                ]);
            })
            ->whereNotNull('nyuka_yotei_row_id')
            ->order([
                'SyukkaShiziRows.vendor_cd' => 'asc',
                'SyukkaShiziRows.delivery_id' => 'asc',
                'SyukkaShiziRows.product_cd' => 'asc',
                'SyukkaShiziRows.irisuu' => 'asc',
                'SyukkaShiziRows.origin_id' => 'asc'

            ]);
        if (!empty($params['delivery_id'])) {
            $query->where(['SyukkaShiziRows.delivery_id' => $params['delivery_id']]);
        } else {
            $query->where(['SyukkaShiziRows.delivery_id <>' => 0]);
        }
        return $query;
    }

    /**
     * @param array $params
     * @return array
     */
    private function getDownloadRawData(array $params): array
    {
        $locations = $this->LocationsService->getLocations($params['center_id']);
        $syukkaShiziRows = $this->getSyukkaShiziRows($params);

        $records[] = $this->makeHeaderCols($params['center_id']);

        foreach ($syukkaShiziRows as $syukkaShiziRow) {
            $row = [
                $syukkaShiziRow->product_cd,
                $syukkaShiziRow->product->name,
                $syukkaShiziRow->has('origin') ? $syukkaShiziRow->origin->name : '',
                $syukkaShiziRow->irisuu,
                $syukkaShiziRow->delivery->name,
                array_reduce($syukkaShiziRow->allocations, function ($carry, $allocation) {
                    return $carry + $allocation->quantity;
                }, 0)
            ];

            foreach ($locations as $location) {
                $filteredLocations = array_filter($syukkaShiziRow->allocations, function ($allocation) use ($location) {
                    return $allocation->location_cd === $location->cd;
                });
                if (!empty($filteredLocations)) {
                    $allocation = array_shift($filteredLocations);
                    $row[] = $allocation->quantity;
                } else {
                    $row[] = '';
                }
            }
            $records[] = $row;
        }
        return $records;
    }

    private function makeHeaderCols($centerId): array
    {
        $locations = $this->LocationsService->getLocations($centerId);

        $headerCols = [
            '商品コード',
            '商品名',
            '産地名',
            '入数',
            '便',
            '合計'
        ];

        foreach ($locations as $location) {
            if ($location->type === 1) {
                $headerCols[] = $location->name;
            } else {
                $headerCols[] = $location->no;
            }
        }
        return $headerCols;
    }

    public function downloadPdf(): void {
        $syukkaShiziRows = $this->getSyukkaShiziRows($this->request->getQueryParams());;

        $this->set('syukkaShiziRows', $syukkaShiziRows);
    }
}