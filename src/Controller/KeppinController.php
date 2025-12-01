<?php
namespace App\Controller;

use App\Controller\AppController;
use Cake\ORM\TableRegistry;

/**
 * Keppin Controller
 *
 * @property \App\Model\Table\KeppinTable $Keppin
 */
class KeppinController extends AppController
{
	public function initialize(): void
	{
		parent::initialize();
		$this->KeppinRows = TableRegistry::getTableLocator()->get('KeppinRows');
	}


	/**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
//        $keppin = $this->paginate($this->Keppin);

//		$query = $this->request->query;
        $params = $this->request->getQueryParams();

		$centerId = $params['center_id'];

//		$params = $this->KeppinRows->filterParams($params);

		$entities = $this->KeppinRows
			->find('search', ['search' => $params])
			->contain(['Products', 'Origins', 'Deliveries', 'KeppinAllocations', 'SyukkaShiziRows' => ['Allocations']])
			->order(['KeppinRows.id' => 'asc']);

		$this->loadComponent('LocationsService');
		$stores = $this->LocationsService->getLocations($centerId);


        $this->set('rows', $entities);
        $this->set('stores', $stores);
        $this->set('_serialize', ['rows', 'stores']);
    }

    /**
     * View method
     *
     * @param string|null $id Keppin id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $keppin = $this->Keppin->get($id, [
            'contain' => []
        ]);

        $this->set('keppin', $keppin);
        $this->set('_serialize', ['keppin']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $keppin = $this->Keppin->newEntity();
        if ($this->request->is('post')) {
            $keppin = $this->Keppin->patchEntity($keppin, $this->request->getData());
            if ($this->Keppin->save($keppin)) {
                $this->Flash->success(__('The keppin has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The keppin could not be saved. Please, try again.'));
        }
        $this->set(compact('keppin'));
        $this->set('_serialize', ['keppin']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Keppin id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $keppin = $this->Keppin->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $keppin = $this->Keppin->patchEntity($keppin, $this->request->getData());
            if ($this->Keppin->save($keppin)) {
                $this->Flash->success(__('The keppin has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The keppin could not be saved. Please, try again.'));
        }
        $this->set(compact('keppin'));
        $this->set('_serialize', ['keppin']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Keppin id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $keppin = $this->Keppin->get($id);
        if ($this->Keppin->delete($keppin)) {
            $this->Flash->success(__('The keppin has been deleted.'));
        } else {
            $this->Flash->error(__('The keppin could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
