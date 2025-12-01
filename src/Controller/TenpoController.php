<?php
namespace App\Controller;

use Cake\Datasource\Exception\RecordNotFoundException;

/**
 * Tenpo Controller
 *
 * @property \App\Model\Table\TenpoTable $Tenpo
 */
class TenpoController extends AppController
{

    /**
     * Index method
     *
     * @return void
     */
    public function index(): void
    {
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $tenpoTable = $this->fetchTable('Tenpo');
        $tenpo = $tenpoTable->newEntity([]);
        if ($this->getRequest()->is('post')) {
            $tenpo = $tenpoTable->patchEntity($tenpo, $this->getRequest()->getData());
            if ($tenpoTable->save($tenpo)) {
                $this->Flash->success($tenpo->get('name') . 'を新規登録しました。');
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('エラーが発生しました。');
        }
        $this->set(compact('tenpo'));
        $this->viewBuilder()->setOption('serialize', ['tenpo']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Tenpo id.
     * @return \Cake\Http\Response|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException
     */
    public function edit($id = null)
    {
        $tenpoTable = $this->fetchTable('Tenpo');
        $tenpo = $tenpoTable->get($id, [
            'contain' => []
        ]);
        if ($this->getRequest()->is(['patch', 'post', 'put'])) {
            $tenpo = $tenpoTable->patchEntity($tenpo, $this->getRequest()->getData());
            if ($tenpoTable->save($tenpo)) {
                $this->Flash->success($tenpo->get('name') . 'を更新しました。');
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('エラーが発生しました。');
        }
        $this->set(compact('tenpo'));
        $this->viewBuilder()->setOption('serialize', ['tenpo']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Tenpo id.
     * @return \Cake\Http\Response Redirects to index.
     */
    public function delete(string $id = null): \Cake\Http\Response
    {
        $this->getRequest()->allowMethod(['post', 'delete']);
        try {

            $tenpo = $this->fetchTable('Tenpo')->get($id);
            if ($this->fetchTable('Tenpo')->delete($tenpo)) {
                $this->Flash->success($tenpo->get('name') . 'を削除しました。');
            } else {
                $this->Flash->error('削除できませんでした。');
            }
        } catch (RecordNotFoundException $e) {
            $this->Flash->error('削除対象のレコードが見つかりません。');
        } finally {
            return $this->redirect(['action' => 'index']);
        }
    }
}
