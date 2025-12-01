<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * IchibaKenpinRow Entity
 *
 * @property int $id
 * @property \Cake\I18n\Time $syukka_date
 * @property int $center_id
 * @property string $location_cd
 * @property string $product_cd
 * @property int $origin_id
 * @property int $irisuu
 * @property \Cake\I18n\Time $nyuka_yotei_date
 * @property \Cake\I18n\Time $nyuka_date
 * @property int $total
 * @property int $quantity
 * @property string $dest_location_cd
 * @property int $staff_id
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 *
 * @property \App\Model\Entity\Center $center
 * @property \App\Model\Entity\Origin $origin
 * @property \App\Model\Entity\Staff $staff
 */
class IchibaKenpinRow extends Entity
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
