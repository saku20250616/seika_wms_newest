<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * StoreOrder Entity
 *
 * @property int $id
 * @property int $center_id
 * @property \Cake\I18n\FrozenDate $syukka_date
 * @property string $product_cd
 * @property int $irisuu
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 *
 * @property \App\Model\Entity\Center $center
 */
class StoreOrder extends Entity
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
        'center_id' => true,
        'syukka_date' => true,
        'product_cd' => true,
        'irisuu' => true,
        'created' => true,
        'modified' => true,
        'center' => true,
        'store_order_allocations' => true,
    ];
}
