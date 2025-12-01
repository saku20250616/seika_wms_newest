<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * NyukaRow Entity
 *
 * @property int $id
 * @property \Cake\I18n\Time $nyuka_date
 * @property string $vendor_cd
 * @property \Cake\I18n\Time $hacchu_date
 * @property int $seq_no
 * @property int $row_no
 * @property int $center_id
 * @property int $product_cd
 * @property int $origin_id
 * @property int $org_origin_id
 * @property float $irisuu
 * @property int $org_irisuu
 * @property bool $genryo_flg
 * @property bool $binshitei_flg
 * @property float $quantity
 * @property string $note
 * @property int $nyuka_yotei_row_id
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 * @property \Cake\I18n\Time $deleted
 *
 * @property \App\Model\Entity\Center $center
 * @property \App\Model\Entity\Origin $origin
 * @property \App\Model\Entity\Origin $org_origin
 * @property \App\Model\Entity\NyukaYoteiRow $nyuka_yotei_row
 * @property \App\Model\Entity\Vendor $vendor
 */
class NyukaRow extends Entity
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

    public function tanzakuCsvData()
    {
        return [
            $this->nyuka_date->i18nFormat('yyyyMMdd'),
            $this->stockCode(),
            $this->vendor->name,
            $this->product->name,
            $this->origin ? $this->origin->name : '',
            $this->irisuu,
            '',
            $this->note,
        ];
    }

    public function stockCode()
    {
        return $this->nyuka_date->i18nFormat('yyyyMMdd')
            . $this->vendor_cd
            . $this->product_cd
            . sprintf("%03d", $this->origin_id)
            . sprintf("%03d", $this->irisuu);
    }
}
