<?php

namespace App\Controller;

use Cake\Validation\Validator;

/**
 * Products Controller
 *
 * @property \App\Model\Table\ProductsTable $Products
 * @property \App\Controller\Component\ProductsImporterComponent $ProductsImporter
 */
class ProductsController extends AppController
{
//    public function initialize(): void
//    {
//        parent::initialize();
////        $this->loadComponent('Search.Prg', [
////            'actions' => ['index', 'lookup']
////        ]);
//    }

    /**
     * Index method
     *
     * @return void
     */
    public function index(): void
    {
        $this->paginate = [
            'contain' => ['Categories', 'Groups'],
            'finder' => [
//                'search' => $this->Products->filterParams($this->request->query)
                'search' => ['search' => $this->getRequest()->getQueryParams()]
            ]
        ];
        $products = $this->paginate($this->Products);

        $this->set(compact('products'));
        $this->viewBuilder()->setOption('serialize', ['products']);
    }

//    /**
//     * View method
//     *
//     * @param int $id Product ID.
//     * @return void
//     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
//     */
//    public function view(int $id): void
//    {
//        $product = $this->fetchTable('Products')
//            ->get($id, [
//                'contain' => ['Categories', 'Groups']
//            ]);
//
//        $this->set('product', $product);
//        $this->viewBuilder()->setOption('serialize', ['product']);
//    }

//    /**
//     * Add method
//     *
//     * @return \Cake\Http\Response|void Redirects on successful add, renders view otherwise.
//     */
//    public function add()
//    {
//        $productsTable = $this->fetchTable('Products');
//
//        $product = $productsTable->newEntity($this->getRequest()->getData());
//        if ($this->getRequest()->is('post')) {
//            if ($this->Products->save($product)) {
//                $this->Flash->success(__('The product has been saved.'));
//                return $this->redirect(['action' => 'index']);
//            } else {
//                $this->Flash->error(__('The product could not be saved. Please, try again.'));
//            }
//        }
//        $categories = $this->fetchTable('Categories')->find('list', ['limit' => 200]);
//        $groups = $this->fetchTable('Groups')->find('list', ['limit' => 200]);
//        $this->set(compact('product', 'categories', 'groups'));
//        $this->viewBuilder()->setOption('serialize', ['product']);
//    }

//    /**
//     * Edit method
//     *
//     * @param string|null $id Product id.
//     * @return \Cake\Network\Response|void Redirects on successful edit, renders view otherwise.
//     * @throws \Cake\Network\Exception\NotFoundException When record not found.
//     */
//    public function edit($id = null)
//    {
//        $product = $this->Products->get($id, [
//            'contain' => []
//        ]);
//        if ($this->request->is(['patch', 'post', 'put'])) {
//            $product = $this->Products->patchEntity($product, $this->request->getData());
//            if ($this->Products->save($product)) {
//                $this->Flash->success(__('The product has been saved.'));
//
//                return $this->redirect(['action' => 'index']);
//            } else {
//                $this->Flash->error(__('The product could not be saved. Please, try again.'));
//            }
//        }
//        $categories = $this->Products->Categories->find('list', ['limit' => 200]);
//        $groups = $this->Products->Groups->find('list', ['limit' => 200]);
//        $this->set(compact('product', 'categories', 'groups'));
//        $this->set('_serialize', ['product']);
//    }

//    /**
//     * Delete method
//     *
//     * @param string|null $id Product id.
//     * @return \Cake\Network\Response|null Redirects to index.
//     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
//     */
//    public function delete($id = null)
//    {
//        $this->request->allowMethod(['post', 'delete']);
//        $product = $this->Products->get($id);
//        if ($this->Products->delete($product)) {
//            $this->Flash->success(__('The product has been deleted.'));
//        } else {
//            $this->Flash->error(__('The product could not be deleted. Please, try again.'));
//        }
//
//        return $this->redirect(['action' => 'index']);
//    }

    /**
     * @return void | \Cake\Http\Response
     * @throws \Exception
     */
    public function import()
    {
        $this->loadComponent('ProductsImporter');

        $field = 'csvfile';
        if ($this->request->is('POST')) {
            try {
                $validator = new Validator();
                $validator->notEmptyFile($field, 'ファイルが指定されていません')
                    ->add($field, 'uploadError', [
                        'rule' => ['uploadError'],
                        'message' => 'ファイルのアップロードに失敗しました',
                        'last' => true,
                    ]);
                $errors = $validator->validate($this->request->getData());
                if ($errors) {
                    $key = array_key_first($errors[$field]);
                    $message = $errors[$field][$key];
                    throw new \Exception($message, 500);
                }
                /** @var \Psr\Http\Message\UploadedFileInterface $file */
                $file = $this->request->getData($field);
                $filePath = $file->getStream()->getMetadata('uri');

                //$this->ProductsImporter->truncate();
                $count = $this->ProductsImporter->import($filePath);
                $this->Flash->success(sprintf('%d件の商品レコードをインポートしました', $count));
                return $this->redirect(['action' => 'index']);
            } catch (\Exception $e) {
                $this->log($e->getMessage(), 'error');
                $this->log($e->getTraceAsString(), 'error');
                $this->Flash->error($e->getMessage());
            }
        }
    }

    public function lookup()
    {
        $params = $this->getRequest()->getQueryParams();

        $products = $this->Products
            ->find('search', ['search' => $params]);

        $this->set('products', $products);
        $this->set('_serialize', ['products']);
    }
}
