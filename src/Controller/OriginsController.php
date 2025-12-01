<?php
namespace App\Controller;

use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\Http\Response;
use Cake\ORM\Locator\LocatorAwareTrait;
use Psr\Log\LogLevel;

/**
 * Origins Controller
 *
 * @property \App\Model\Table\OriginsTable $Origins
 */
class OriginsController extends AppController
{
    use LocatorAwareTrait;

    /**
     * Index method
     *
     * @return void
     */
    public function index(): void
    {
        $this->paginate = [
            'contain' => ['OriginAreas']
        ];
        $origins = $this->paginate($this->Origins);

        $this->set(compact('origins'));
        $this->viewBuilder()->setOption('serialize', ['origins']);
    }

//    /**
//     * View method
//     *
//     * @param string|null $id Origin id.
//     * @return \Cake\Network\Response|null
//     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
//     */
//    public function view($id = null)
//    {
//        $origin = $this->Origins->get($id, [
//            'contain' => ['OriginAreas']
//        ]);
//
//        $this->set('origin', $origin);
//        $this->set('_serialize', ['origin']);
//    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $originsTable = $this->fetchTable('Origins');
        $origin = $originsTable->newEntity([]);
        if ($this->getRequest()->is('post')) {
            $origin = $originsTable->patchEntity($origin, $this->getRequest()->getData());
            if ($originsTable->save($origin)) {
                $this->Flash->success($origin->get('name') . 'を新規登録しました。');
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('保存に失敗しました。');
            $this->log(var_export($origin->getErrors(), true), LogLevel::DEBUG);
        }
        $originAreas = $this->fetchTable('OriginAreas')->find('list', ['limit' => 200]);
        $this->set(compact('origin', 'originAreas'));
        $this->viewBuilder()->setOption('serialize', ['originAreas']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Origin id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     */
    public function edit(string $id = null)
    {
        $originsTable = $this->fetchTable('Origins');

        $origin = $originsTable->get($id, [
            'contain' => []
        ]);
        if ($this->getRequest()->is(['patch', 'post', 'put'])) {
            $origin = $originsTable->patchEntity($origin, $this->getRequest()->getData());
            if ($originsTable->save($origin)) {
                $this->Flash->success($origin->get('name') . 'を更新しました。');
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('更新でエラーが発生しました。');
        }
        $originAreas = $this->fetchTable('OriginAreas')->find('list', ['limit' => 200]);
        $this->set(compact('origin', 'originAreas'));
        $this->viewBuilder()->setOption('serialize', ['origin', 'originAreas']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Origin id.
     * @return \Cake\Http\Response Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete(string $id = null): Response
    {
        $this->getRequest()->allowMethod(['post', 'delete']);
        try {
            $origin = $this->fetchTable('Origins')->get($id);
            if ($this->fetchTable('Origins')->delete($origin)) {
                $this->Flash->success($origin->get('name') . 'を削除しました。');
            } else {
                $this->Flash->error($origin->get('name') . 'の削除に失敗しました。');
            }
        } catch (RecordNotFoundException $e) {
            $this->Flash->error('削除対象のレコードが見つかりません');
        } finally {
            return $this->redirect($this->getRequest()->referer());
        }
    }
}
