<?php
namespace App\Controller;

use App\Controller\AppController;
use App\Exception\AppSaveErrorException;
use Cake\Chronos\Date;
use Cake\Core\Exception\Exception;
use Cake\Error\FatalErrorException;
use Cake\ORM\TableRegistry;

/**
 * DenpyoInput Controller
 *
 * @property \App\Model\Table\DenpyoInputTable $DenpyoInput
 */
class DenpyoInputController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $NouhinDenpyoRowsTable = TableRegistry::getTableLocator()->get('t_nouhin_denpyo_rows');
		$nouhinDenpyoRows = $NouhinDenpyoRowsTable->find();
		$nouhinDenpyoRows->select(['id','c.name','irisuu','quantity','piece_cost','note','seq_no']);
		$nouhinDenpyoRows->join([
		        'table' => 'm_products',
		        'alias' => 'c',
		        'type' => 'INNER',
		        'conditions' => 'c.cd = t_nouhin_denpyo_rows.product_cd',
		    ]);
		
		// ��������
		// ���t
		if ($this->request->getData('min_date')) {
			$nouhinDenpyoRows->where(['t_nouhin_denpyo_rows.hacchu_date >=' => h($this->request->getData('min_date'))]);
			$min_date = h($this->request->getData('min_date'));
		}else{
			$nouhinDenpyoRows->where(['t_nouhin_denpyo_rows.hacchu_date >=' => date('Y-m-d', time())]);
			$min_date = date('Y-m-d', time());
		}
		if ($this->request->getData('max_date')) {
			$nouhinDenpyoRows->where(['t_nouhin_denpyo_rows.hacchu_date <=' => h($this->request->getData('max_date'))]);
			$max_date = h($this->request->getData('max_date'));
		}else{
			$nouhinDenpyoRows->where(['t_nouhin_denpyo_rows.hacchu_date <=' => date('Y-m-d', time())]);
			$max_date = date('Y-m-d', time());
		}
		if ($this->request->getData('center_id')) {
			$nouhinDenpyoRows->where(['t_nouhin_denpyo_rows.center_id' => h($this->request->getData('center_id'))]);
			$center_id = h($this->request->getData('center_id'));
		}
		if ($this->request->getData('vendor_cd')) {
			$nouhinDenpyoRows->where(['t_nouhin_denpyo_rows.vendor_cd' => h($this->request->getData('vendor_cd'))]);
			$vendor_cd = h($this->request->getData('vendor_cd'));
		}
		
		$CentersTable = TableRegistry::getTableLocator()->get('m_centers');
		$centers = $CentersTable
			->find()
			->select(['id','name'])
			->order(['order_no'])
			->all();
		
		$VendorsTable = TableRegistry::getTableLocator()->get('m_vendors');
		$vendors = $VendorsTable
			->find()
			->select(['cd','name'])
			->order(['cd'])
			->all();
		
		$nouhinDenpyoRows->all();
        $this->set(compact('nouhinDenpyoRows', 'centers', 'vendors', 'min_date', 'max_date', 'center_id', 'vendor_cd'));
        $this->set('_serialize', 'nouhinDenpyoRows', 'centers', 'vendors', 'min_date', 'max_date', 'center_id', 'vendor_cd');
    }

    public function save()
    {
		if ($this->request->getData('id_group')) {
			$NouhinDenpyoRowsTable = TableRegistry::getTableLocator()->get('t_nouhin_denpyo_rows');
			$id_groups = explode(",", $this->request->getData('id_group'));
			
			foreach($id_groups as $id){
				$quantity = 'quantity'.$id;
				$piece_cost = 'piece_cost'.$id;
				$note = 'note'.$id;
				
				$query = $NouhinDenpyoRowsTable->query();
				$query->update()
					->set(['quantity' => $this->request->getData($quantity), 'piece_cost' => $this->request->getData($piece_cost), 'note' => $this->request->getData($note)])
					->where(['id' => $id])
					->execute();
			}

			$nouhinDenpyoRows = "";
        }
		return $this->redirect(['action' => 'index']);
        $this->set(compact('nouhinDenpyoRows'));
        $this->set('_serialize', ['nouhinDenpyoRows']);
    }
}
