<?php

namespace App\Controller;

use Cake\ORM\Locator\LocatorAwareTrait;

/**
 * Vendors Controller
 *
 * @property \App\Model\Table\VendorsTable $Vendors
 */
class VendorsController extends AppController
{
    use LocatorAwareTrait;

    /**
     * Index method
     * @return void
     */
    public function index(): void
    {
        $this->paginate = [
            'contain' => [],
            'order' => ['cd' => 'asc'],
            'limit' => 999,
        ];
        $vendors = $this->paginate($this->fetchTable('Vendors'));

        $this->set(compact('vendors'));
        $this->viewBuilder()->setOption('serialize', ['vendors']);
    }

    /**
     * View method
     *
     * @param int $id ベンダーID.
     * @return void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view(int $id): void
    {
        $vendor = $this->fetchTable('Vendors')
            ->get($id, [
                'contain' => []
            ]);

        $this->set('vendor', $vendor);
        $this->viewBuilder()->setOption('serialize', ['vendor']);
    }

    /**
     * Add method
     *
     * @return void
     */
    public function add(): void
    {
        $this->getRequest()->allowMethod('post');
        $vendorsTable = $this->fetchTable('Vendors');

        $data = $this->getRequest()->getData();

        $vendor = $vendorsTable->newEntity($data);
        if ($vendorsTable->save($vendor)) {
            $this->set('result', true);
        } else {
            $this->set('result', false);
            $this->log(var_export($vendor->getErrors(), true), 'error');
        }
        $this->set('vendor', $vendor);
        $this->viewBuilder()->setOption('serialize', ['vendor', 'result']);
    }

    /**
     * Edit method
     *
     * @param int $id Vendor ID.
     * @return void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit(int $id): void
    {
        $this->getRequest()->allowMethod(['patch', 'post', 'put']);
        $vendorsTable = $this->fetchTable('Vendors');
        $vendor = $vendorsTable
            ->get($id, [
                'contain' => []
            ]);
        $vendor = $vendorsTable->patchEntity($vendor, $this->getRequest()->getData());
        if ($vendorsTable->save($vendor)) {
            $this->set('result', true);
        } else {
            $this->log(var_export($vendor->getErrors(), true), 'error');
            $this->set('result', false);
        }
        $this->set('vendor', $vendor);
        $this->set('_serialize', ['vendor', 'result']);
    }

    /**
     * Delete method
     *
     * @param int $id Vendor id.
     * @return void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete(int $id): void
    {
        $this->getRequest()->allowMethod(['post', 'delete']);
        $vendorsTable = $this->fetchTable('Vendors');
        $vendor = $vendorsTable->get($id);
        if ($vendorsTable->delete($vendor)) {
            $this->set('result', true);
        } else {
            $this->set('result', false);
        }
        $this->viewBuilder()->setOption('serialize', ['result']);
    }

    public function manage()
    {
    }
}
