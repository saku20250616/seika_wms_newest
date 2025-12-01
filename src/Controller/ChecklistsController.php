<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\ORM\Query;

/**
 * Checklists Controller
 *
 * @property \App\Model\Table\ChecklistsTable $Checklists
 * @method \App\Model\Entity\Checklist[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class ChecklistsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $centerCd = $this->getCurrentCenterId();
        $locations = $this->fetchTable('ChecklistLocations')
            ->find('list', ['keyField' => 'cd', 'valueField' => 'name'])
            ->where(['center_cd' => $centerCd])->orderAsc('cd')
            ->all()
            ->toArray();
        $locationCd = $this->request->getQuery('location_cd', array_key_first($locations));

        $date = $this->request->getQuery('date', date('Y-m-d'));
        $checklists = $this->Checklists
            ->find()
            ->contain(['ChecklistCategories.ChecklistParentCategories'])
            ->contain('ChecklistResults', function (Query $q) use($date) {
                return $q->where(['date' => $date]);
            })
            ->where([
                'Checklists.center_cd' => $centerCd,
                'Checklists.location_cd' => $locationCd,
            ])
            ->orderAsc('category_cd', 'sort_no');

        $checklistGroups = [];
        foreach ($checklists as $checklist) {
           $key1 = $checklist->checklist_category->checklist_parent_category->name;
           $key2 = $checklist->checklist_category->name;
           $checklistGroups[$key1][$key2][] = $checklist;
        }

        $center = $this->fetchTable('ChecklistCenters')
            ->find()
            ->where(['cd' => $centerCd])
            ->first();


        $this->set(compact('checklistGroups', 'date', 'locations', 'locationCd', 'center'));
    }

//    /**
//     * View method
//     *
//     * @param string|null $id Checklist id.
//     * @return \Cake\Http\Response|null|void Renders view
//     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
//     */
//    public function view($id = null)
//    {
//        $checklist = $this->Checklists->get($id, [
//            'contain' => ['ChecklistCenters', 'ChecklistLocations', 'ChecklistCategories', 'ChecklistResults'],
//        ]);
//
//        $this->set(compact('checklist'));
//    }
//
//
//    /**
//     * Add method
//     *
//     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
//     */
//    public function add()
//    {
//        $checklist = $this->Checklists->newEmptyEntity();
//        if ($this->request->is('post')) {
//            $checklist = $this->Checklists->patchEntity($checklist, $this->request->getData());
//            if ($this->Checklists->save($checklist)) {
//                $this->Flash->success(__('The {0} has been saved.', 'Checklist'));
//
//                return $this->redirect(['action' => 'index']);
//            }
//            $this->Flash->error(__('The {0} could not be saved. Please, try again.', 'Checklist'));
//        }
//        $checklistCenters = $this->Checklists->ChecklistCenters->find('list', ['limit' => 200]);
//        $checklistLocations = $this->Checklists->ChecklistLocations->find('list', ['limit' => 200]);
//        $checklistCategories = $this->Checklists->ChecklistCategories->find('list', ['limit' => 200]);
//        $this->set(compact('checklist', 'checklistCenters', 'checklistLocations', 'checklistCategories'));
//    }
//
//
//    /**
//     * Edit method
//     *
//     * @param string|null $id Checklist id.
//     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
//     * @throws \Cake\Network\Exception\NotFoundException When record not found.
//     */
//    public function edit($id = null)
//    {
//        $checklist = $this->Checklists->get($id, [
//            'contain' => []
//        ]);
//        if ($this->request->is(['patch', 'post', 'put'])) {
//            $checklist = $this->Checklists->patchEntity($checklist, $this->request->getData());
//            if ($this->Checklists->save($checklist)) {
//                $this->Flash->success(__('The {0} has been saved.', 'Checklist'));
//
//                return $this->redirect(['action' => 'index']);
//            }
//            $this->Flash->error(__('The {0} could not be saved. Please, try again.', 'Checklist'));
//        }
//        $checklistCenters = $this->Checklists->ChecklistCenters->find('list', ['limit' => 200]);
//        $checklistLocations = $this->Checklists->ChecklistLocations->find('list', ['limit' => 200]);
//        $checklistCategories = $this->Checklists->ChecklistCategories->find('list', ['limit' => 200]);
//        $this->set(compact('checklist', 'checklistCenters', 'checklistLocations', 'checklistCategories'));
//    }
//
//
//    /**
//     * Delete method
//     *
//     * @param string|null $id Checklist id.
//     * @return \Cake\Http\Response|null Redirects to index.
//     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
//     */
//    public function delete($id = null)
//    {
//        $this->request->allowMethod(['post', 'delete']);
//        $checklist = $this->Checklists->get($id);
//        if ($this->Checklists->delete($checklist)) {
//            $this->Flash->success(__('The {0} has been deleted.', 'Checklist'));
//        } else {
//            $this->Flash->error(__('The {0} could not be deleted. Please, try again.', 'Checklist'));
//        }
//
//        return $this->redirect(['action' => 'index']);
//    }

    private function getCurrentCenterId()
    {

        if ($this->CurrentUser->isAdmin()) {
            $centerId = $this->request->getSession()->read('center_id');
            return $centerId ?: 'all';
        } else {
            return $this->CurrentUser->getCenterId();
        }
    }
}
