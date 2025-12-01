<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * IdouRow Entity
 *
 * @property int $id
 * @property \Cake\I18n\Time $date
 * @property int $from_center_id
 * @property string $from_location_cd
 * @property int $to_center_id
 * @property string $to_location_cd
 * @property \Cake\I18n\Time $nyuka_date
 * @property string $vendor_cd
 * @property string $product_cd
 * @property int $origin_id
 * @property int $irisuu
 * @property int $stock
 * @property \Cake\I18n\Time $syukka_date
 * @property int $quantity
 * @property \Cake\I18n\Time $ukeire_date
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 * @property \Cake\I18n\Time $deleted
 *
 * @property \App\Model\Entity\FromCenter $from_center
 * @property \App\Model\Entity\ToCenter $to_center
 * @property \App\Model\Entity\Origin $origin
 */
class IdouRow extends Entity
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
