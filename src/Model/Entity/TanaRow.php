<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * TanaRow Entity
 *
 * @property int $id
 * @property string $product_cd
 * @property int $irisuu
 * @property int $origin_id
 * @property \Cake\I18n\Time $nyuka_date
 * @property string $vendor_cd
 * @property int $stock
 * @property int $quantity
 * @property string $note
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 * @property \Cake\I18n\Time $deleted
 *
 * @property \App\Model\Entity\Tana $tana
 * @property \App\Model\Entity\Origin $origin
 */
class TanaRow extends Entity
{

    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array
     */
    protected $_accessible = [
        '*' => true,
        'id' => false
    ];

    public function toTanzakuCsvData()
    {
        return [
            $this->nyuka_date->i18nFormat('yyyyMMdd'),
            $this->barcode,
            $this->vendor->name,
            $this->product->name,
            $this->origin ? $this->origin->name : '',
            $this->irisuu,
            $this->quantity,
            '',
        ];
    }

//    public function stockCode()
//    {
//        return $this->nyuka_date->i18nFormat('yyyyMMdd')
//            . $this->vendor_cd
//            . $this->product_cd
//            . sprintf("%03d", $this->origin_id)
//            . sprintf("%03d", $this->irisuu);
//    }

    protected function _getBarcode()
    {
        return $this->_fields['nyuka_date']->i18nFormat('yyyyMMdd')
            . $this->_fields['vendor_cd']
            . $this->_fields['product_cd']
            . sprintf("%03d", $this->_fields['origin_id'])
            . sprintf("%03d", $this->_fields['irisuu']);
    }
}
