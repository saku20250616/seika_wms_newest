<?php
namespace App\Controller;

use App\Controller\AppController;
use Cake\Datasource\ConnectionManager;

/**
 * PdfUpload Controller
 *
 * @property \App\Model\Table\PdfUploadTable $PdfUpload
 */
class PdfUploadController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('RequestHandler');
    }
    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->_viewBuilder->layout = false;
        
        // 日付をテーブル用に様式変更
        list($year, $month, $day) = explode('-', $this->request->getData('date'));
        $year = $year - 1988;
        
        $new_date = substr($year, -1,1).substr($year, 0,1).$month.$day;
        
        // 便名、商品コード
        $bin_id = $this->request->getData('shukka');
        $product_code = $this->request->getData('product_code');
        
        // 日付、便名、商品コードでSQLを実行する
		$conn = ConnectionManager::get('default');
		$sql = '
			SELECT tsf.*, mp.name AS productName FROM t_sort_files AS tsf 
			INNER JOIN m_products AS mp ON tsf.cd = mp.cd 
			WHERE tsf.bin_id = '.$bin_id.' AND tsf.hanbai_date = '.$new_date.' AND tsf.cd = '.$product_code;
		$results = $conn->execute($sql)->fetchAll('assoc');
		$this->set(compact('results'));
    }
}
