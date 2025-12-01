<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * StoreOrderAllocation Entity
 *
 * @property int $id
 * @property int $store_order_id
 * @property int $store_no
 * @property string $location_cd
 * @property int $quantity
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 *
 * @property \App\Model\Entity\StoreOrder $store_order
 */
class StoreOrderAllocation extends Entity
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
        'store_order_id' => true,
        'store_no' => true,
        'location_cd' => true,
        'quantity' => true,
        'created' => true,
        'modified' => true,
        'store_order' => true,
    ];

    protected $_hidden = [
        'created',
        'modified'
    ];
}
