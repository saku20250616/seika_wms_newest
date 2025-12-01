<?php
namespace App\Controller;

use App\Controller\Component\LocationsServiceComponent;
use App\Exception\AppSaveErrorException;
//use App\Model\Entity\Center;
use App\Model\Table\CentersTable;
use App\Model\Table\TanaRowsTable;
use Cake\Core\Configure;
//use Cake\Event\Event;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\TableRegistry;
use Psr\Log\InvalidArgumentException;

/**
 * Ichiba Controller
 *
 * @property CentersTable $Centers
 * @property LocationsServiceComponent $LocationsService
 * @property TanaRowsTable $TanaRows
 */
class IchibaController extends AppController
{
    use LocatorAwareTrait;

    /**
     * @return void
     * @throws \Exception
     */
    public function initialize(): void
	{
		parent::initialize();

		$this->viewBuilder()->setLayout('bootstrap');

		$this->loadComponent('LocationsService');
//		$this->SyukkaShiziRows = TableRegistry::getTableLocator()->get('SyukkaShiziRows');
//		$this->TanaRows = TableRegistry::getTableLocator()->get('TanaRows');
        $this->SyukkaShiziRows = $this->fetchTable('SyukkaShiziRows');
        $this->TanaRows = $this->fetchTable('TanaRows');

        $this->loadComponent('Masters', [
            'action' => ['index']
        ]);
	}

//	public function beforeRender(\Cake\Event\EventInterface $event)
//    {
//        if (!array_key_exists('_serialize', $this->viewVars) &&
//            in_array($this->response->type(), ['application/json', 'application/xml'])
//        ) {
//            $this->set('_serialize', true);
//        }
//    }

    /**
     * @throws \Exception
     */
    public function prefetch()
    {
        // ログインアカウントをもとに市場担当か加工場担当か判定して、ロケーションCDを取得
//        $center_id = $this->Auth->user('profile.center_id');
        $center_id = $this->CurrentUser->getCenterId();
//        $location_cd = $this->Auth->user('profile.location_cd');
        $location_cd = $this->CurrentUser->getUser('profile.location_cd');
        Configure::load('access_control');
        $this->loadComponent('LocationsService');

        $honbu_location_cd = $this
            ->LocationsService
            ->getHonbuLocationCd($center_id);

        $this->set(compact('center_id', 'location_cd', 'honbu_location_cd'));
        $this->viewBuilder()->setOption('serialize', ['center_id', 'location_cd', 'honbu_location_cd']);
    }

    /**
     * index
     * @throws \Exception
     */
    public function index()
	{
        // カレントセンターID
//        $center_id = Configure::read('CENTER_ID');
        $center_id = '341';

        // ログインアカウントをもとに市場担当か加工場担当か判定して、ロケーションCDを取得
//        $user = $this->Auth->user();
        Configure::load('access_control');
        $this->loadComponent('LocationsService');

        $location_cd = $this->LocationsService->getIchibaLocationCd($center_id);
        $honbu_location_cd = $this->LocationsService->getHonbuLocationCd($center_id);

	    $this->set(compact('center_id', 'location_cd', 'honbu_location_cd'));
        $this->viewBuilder()->setOption('serialize', ['location_cd']);
	}

	public function mochikaeriIndex()
    {
//        $query = $this->request->query;
        $query = $this->getRequest()->getQueryParams();

        if (empty($query['center_id'])) {
            throw new InvalidArgumentException('センターIDが指定されていません');
        }

        $locationCd = $this->LocationsService->getIchibaLocationCd($query['center_id']);

        $params = [
            'center_id' => $query['center_id'],
            'from_location_cd' => $locationCd,
            'mochikaeri_hacchu_no' => $query['mochikaeri_hacchu_no']
        ];

        $entities = $this->SyukkaShiziRows
            ->find('search', ['search' => $params])
            ->find('mochikaeriKenpin')
            ->toArray();

        // 取得したデータは出荷指示(t_syukka_shizi_rows)と持帰り実績(t_mochikaeri_rows)が紐づいた
        // データなので、持ち帰り実績レコードのデータとして整形しなおす
        $rows = array_map(function($entity) {
            $hacchu_quantity = $entity->nyuka_yotei_row ? $entity->nyuka_yotei_row->quantity : '';
            if ($entity->mochikaeri_row) {
                // 出荷レコードがすでに生成されている場合はそのデータ
                $row = $entity->mochikaeri_row->toArray();
                $row['nyuka_yotei_row_id'] = $entity->nyuka_yotei_row_id;
                $row['hacchu_quantity'] = $hacchu_quantity;
            } else {
                // 持帰り実績レコードが生成されてない場合は出荷指示データを元にする
                $row = [
                    'id'                  => null,
                    'center_id'           => $entity->center_id,
                    'hacchu_no'           => $entity->hacchu_no,
                    'hacchu_date'         => $entity->hacchu_date,
                    'hacchu_seq_no'       => $entity->hacchu_seq_no,
                    'syukka_date'         => $entity->syukka_date,
                    'product_cd'          => $entity->product_cd,
                    'irisuu'              => $entity->irisuu,
                    'origin_id'           => $entity->origin_id,
                    'vendor_cd'           => $entity->vendor_cd,
                    'from_location_cd'    => $entity->from_location_cd,
                    'nyuka_date'          => $entity->nyuka_date,
                    'delivery_id'         => $entity->delivery_id,
                    'total'               => $entity->total,
                    'quantity'            => $entity->total,
                    'collect_flg'         => 0, // 検品フラグ
                    'syukka_shizi_row_id' => $entity->id,
                    'nyuka_yotei_row_id'  => $entity->nyuka_yotei_row_id,
                    'hacchu_quantity'     => $hacchu_quantity,
                ];
            }
            // 商品、ベンダー、産地のマスタをセット
            $row['product']       = $entity->product->toArray();
            $row['vendor']        = $entity->vendor->toArray();
            $row['origin']        = $entity->origin->toArray();
            $row['from_location'] = $entity->from_location->toArray();
            $row['mochikaeri_yotei_row'] = $entity->mochikaeri_yotei_row ? $entity->mochikaeri_yotei_row->toArray() : [];
            $row['nyuka_yotei_row'] = $entity->nyuka_yotei_row ? $entity->nyuka_yotei_row->toArray() : [];
            return $row;
        }, $entities);

        $this->set('rows', $rows);
        $this->viewBuilder()->setOption('serialize', ['rows']);
    }

    /**
     * @return void
     */
    public function inventoryIndex(): void
    {
        $params = $this->getRequest()->getQueryParams();

        $rows = $this->TanaRows
            ->find('search', ['search' => $params])
            ->contain(['Products', 'Vendors', 'Origins']);

        $this->set(compact('rows'));
        $this->viewBuilder()->setOption('serialize', ['rows']);
    }

    public function inventorySave(): void
    {
        $this->getRequest()->allowMethod(['POST']);

        $data = $this->getRequest()->getData();

        if (empty($data['id'])) {
            $entity = $this->TanaRows->newEntity($data, ['associated' => []]);
        } else {
            $entity = $this->TanaRows->get($data['id']);
            $entity = $this->TanaRows->patchEntity($entity, $data, ['associated' => []]);
        }

        if (! $this->TanaRows->save($entity)) {
            throw new AppSaveErrorException('棚卸レコードの保存に失敗しました', $entity->getErrors());
        }

        $entity = $this->TanaRows->get($entity->id, ['contain' => ['Products', 'Vendors', 'Origins']]);

        $this->set([
            'result' => true,
            'row' => $entity
        ]);
        $this->viewBuilder()->setOption('serialize', ['result', 'row']);
    }

    /**
     * @return void
     */
    public function generateInventory(): void
    {
        $params = $this->getRequest()->getData();

        if (empty($params['location_cd']) || empty($params['stock_date'])) {
            $this->log($params, 'error');
            throw new InvalidArgumentException('無効なパラメータです');
        }

        $locationCd = $params['location_cd'];
        $stockDate = $params['stock_date'];

        $result = $this->TanaRows->generateInventoryRecords($locationCd, $stockDate);

        $this->set(compact('result'));
        $this->viewBuilder()->setOption('serialize', ['result']);
    }

}
