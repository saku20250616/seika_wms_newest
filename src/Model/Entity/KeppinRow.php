<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * KeppinRow Entity
 *
 * @property int $id
 * @property int $center_id
 * @property int $delivery_id
 * @property string $product_cd
 * @property int $staff_cd
 * @property \Cake\I18n\Time $syukka_date
 * @property int $irisuu
 * @property int $order_quantity
 * @property int $shortage_quantity
 * @property int $origin_id
 * @property int $furiwake_row_id
 * @property \Cake\I18n\Time $processed
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 * @property \Cake\I18n\Time $deleted
 *
 * @property \App\Model\Entity\Center $center
 * @property \App\Model\Entity\Delivery $delivery
 * @property \App\Model\Entity\Origin $origin
 * @property \App\Model\Entity\FuriwakeRow $furiwake_row
 */
class KeppinRow extends Entity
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
}
