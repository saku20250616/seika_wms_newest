<?php
namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\Controller\ComponentRegistry;
use Cake\ORM\TableRegistry;
use Cake\Utility\Hash;

/**
 * ProductService component
 */
class ProductServiceComponent extends Component
{

    /**
     * Default configuration.
     *
     * @var array
     */
    protected $_defaultConfig = [];

    public function __construct(ComponentRegistry $registry, array $config = [])
    {
        parent::__construct($registry, $config);
        $this->Products = TableRegistry::getTableLocator()->get('Products');
    }

    /**
     * 配列に商品データを追加
     * @param array $array
     * @param string $productCdField 配列内の商品コードのフィールド名
     * @return array
     */
    public function setProductToArray($array, $productCdField = 'product_cd')
    {
        $productCdArray = Hash::extract($array, "{n}.$productCdField");

        $productCdArray = array_unique($productCdArray);

        $productMap = [];
        foreach (array_chunk($productCdArray, 100) as $chunkedProductCdArray) {
            $query = $this->Products->find();
            $products = $query
                ->select([
                    'id',
                    'cd',
                    'name',
                ])
                ->where(['cd IN' => $chunkedProductCdArray]);

            foreach($products as $product) {
                $productMap[$product->cd] = $product;
            }
        }

        foreach($array as &$data) {
            $productCd = $data[$productCdField];
            if (isset($productMap[$productCd])) {
                $data['product'] = $productMap[$productCd];
            }
        }

        return $array;
    }
}
