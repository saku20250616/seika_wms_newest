<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * FuriwakeRow Entity
 *
 * @property int $id
 * @property int $center_id
 * @property int $delivery_id
 * @property string $product_cd
 * @property int $staff_cd
 * @property int $kakou_kbn
 * @property string $shipping_cd
 * @property \Cake\I18n\Time $syukka_date
 * @property \Cake\I18n\Time $irisuu
 * @property string $irisuu_unit
 * @property int $stock_quantity
 * @property int $order_quantity
 * @property int $origin_id
 * @property string $origin_name
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 * @property \Cake\I18n\Time $deleted
 *
 * @property \App\Model\Entity\Center $center
 * @property \App\Model\Entity\Delivery $delivery
 * @property \App\Model\Entity\Origin $origin
 */
class FuriwakeRow extends Entity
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

    public function isFuriwake()
    {
        return !$this->keppin_flg;
    }

    public function isKaitsuke()
    {
        return !!$this->keppin_flg;
    }
}
