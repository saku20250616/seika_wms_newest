<?php

namespace App\Controller;

use App\Exception\AppSaveErrorException;
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\Locator\LocatorAwareTrait;
use Psr\Log\LogLevel;

/**
 * Hacchu Controller
 *
 * @property \App\Model\Table\HacchuTable $Hacchu
 */
class IdouController extends AppController
{
    use LocatorAwareTrait;

    public function initialize(): void
    {
        parent::initialize();

//		$this->loadModel('IdouRows');

        $this->loadComponent('Masters', [
            'action' => ['input', 'accept']
        ]);
    }

    public function input()
    {
    }

    public function accept()
    {
//		$this->input();
    }

    public function index()
    {
        $idouRowsTable = $this->fetchTable('IdouRows');

        $params = $this->getRequest()->getQueryParams();

        $rows = $idouRowsTable
            ->find('search', ['search' => $params])
            ->contain(['FromCenters', 'FromLocations', 'ToLocations', 'ToCenters', 'Vendors', 'Origins', 'Products']);

        $this->set(compact('rows'));
        $this->viewBuilder()->setOption('serialize', ['rows']);
    }

    /**
     * @return void
     * @throws \Exception
     */
    public function save(): void
    {
        $this->getRequest()->allowMethod(['POST', 'PUT']);

        $rows = $this->getRequest()->getData();

        $idouRowsTable = $this->fetchTable('IdouRows');

        $result = $idouRowsTable->getConnection()
            ->transactional(function () use ($idouRowsTable, $rows) {
                foreach ($rows as $data) {
                    if (!empty($data['id'])) {
                        $entity = $idouRowsTable->get($data['id']);
                        $entity = $idouRowsTable->patchEntity($entity, $data, ['associated' => []]);
                    } else {
                        $entity = $idouRowsTable->newEntity($data, ['associated' => []]);
                    }

                    if (!$idouRowsTable->save($entity)) {
                        $this->log('センター間移動保存エラー', 'error');
                        $this->log(var_export($entity->getErrors(), true), LogLevel::ERROR);
                        throw new AppSaveErrorException('保存時にエラーが発生しました', $entity->getErrors(), 500);
                    }
                }
                return true;
            });
        $this->set('result', $result);
        $this->viewBuilder()->setOption('serialize', ['result']);
    }

    public function delete($id = null)
    {
        $this->getRequest()->allowMethod(['post', 'delete']);

        $idouRowsTable = $this->fetchTable('IdouRows');

        try {
            $entity = $idouRowsTable->get($id);
            $idouRowsTable->delete($entity);
            $this->set('result', true);
        } catch (RecordNotFoundException $e) {
            $this->set('result', false);
        } finally {
            $this->viewBuilder()->setOption('serialize', ['result']);
        }
    }
}