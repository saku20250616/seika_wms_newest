<?php

namespace App\Controller;

use App\Controller\AppController;
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\Locator\LocatorAwareTrait;

/**
 * Locations Controller
 *
 * @property \App\Model\Table\LocationsTable $Locations
 */
class LocationsController extends AppController
{
    use LocatorAwareTrait;

//    public function initialize(): void
//    {
//        parent::initialize();
//
//        $this->loadComponent('Search.Prg', [
//            // This is default config. You can modify "actions" as needed to make
//            // the PRG component work only for specified methods.
//            'actions' => ['index']
//        ]);
//    }


    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index(): void
    {
        $centers = $this->fetchTable('Centers')->find('list', ['limit' => 200]);

        $queryParams = $this->getRequest()->getQueryParams();

        $query = $this->Locations
            ->find('search', ['search' => $queryParams]);

        $locations = $this->paginate($query);

        $this->set(compact('locations', 'centers'));
        $this->viewBuilder()->setOption('serialize', ['locations']);
    }

//    private function setFormVars()
//    {
//        $centers = $this->Locations->Centers->find('list', ['limit' => 200]);
//        $this->set('centers', $centers);
//    }

//    /**
//     * View method
//     *
//     * @param string|null $id Location id.
//     * @return \Cake\Network\Response|null
//     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
//     */
//    public function view($id = null)
//    {
//        $location = $this->Locations->get($id, [
//            'contain' => ['Centers']
//        ]);
//
//        $this->set('location', $location);
//        $this->set('_serialize', ['location']);
//    }

    /**
     * Add method
     *
     * @return void
     */
    public function add(): void
    {
        $this->getRequest()->allowMethod('post');

        $locationsTable = $this->fetchTable('Locations');
        $location = $locationsTable->newEntity($this->getRequest()->getData());
        if ($locationsTable->save($location)) {
            $this->set([
                'result' => true,
                'location' => $location,
            ]);
            $this->viewBuilder()->setOption('serialize', ['location', 'result']);
        } else {
            $this->set([
                'result' => false,
                'errors' => $location->getErrors()
            ]);
            $this->viewBuilder()->setOption('serialize', ['result', 'errors']);
        }
    }

    /**
     * Edit method
     *
     * @param string|null $id Location id.
     * @return void
     */
    public function edit(string $id = null): void
    {
        $this->getRequest()->allowMethod(['post', 'patch', 'put']);
        $locationsTable = $this->fetchTable('Locations');
        $location = $locationsTable
            ->get($id, [
                'contain' => []
            ]);
        $location = $locationsTable->patchEntity($location, $this->getRequest()->getData());
        if ($locationsTable->save($location)) {
            $this->set([
                'result' => true,
                'location' => $location,
            ]);
            $this->viewBuilder()->setOption('serialize', ['location', 'result']);
        } else {
            $this->set([
                'result' => false,
                'errors' => $location->getErrors()
            ]);
            $this->viewBuilder()->setOption('serialize', ['result', 'errors']);
        }
    }

    /**
     * Delete method
     *
     * @param string|null $id Location id.
     * @return void
     */
    public function delete(string $id = null): void
    {
        $this->getRequest()->allowMethod(['post', 'delete']);
        try {
            $location = $this->fetchTable('Locations')->get($id);
            $result = $this->fetchTable('Locations')->delete($location);
            $this->set(['result' => $result]);
        } catch (RecordNotFoundException $e) {
            $this->set(['result' => false]);
        } finally {
            $this->viewBuilder()->setOption('serialize', ['result']);
        }
    }
}
