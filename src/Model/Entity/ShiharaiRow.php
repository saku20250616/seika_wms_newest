<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ShiharaiRow Entity
 *
 * @property int $id
 * @property string $vendor_cd
 * @property \Cake\I18n\Time $hacchu_date
 * @property int $seq_no
 * @property \Cake\I18n\Time $nyuka_yotei_date
 * @property int $row_no
 * @property int $center_id
 * @property string $location_cd
 * @property int $product_cd
 * @property int $origin_id
 * @property float $irisuu
 * @property float $quantity
 * @property float $unit_cost
 * @property string $note
 * @property int $staff_id
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 * @property \Cake\I18n\Time $deleted
 *
 * @property \App\Model\Entity\Center $center
 * @property \App\Model\Entity\Origin $origin
 * @property \App\Model\Entity\Staff $staff
 */
class ShiharaiRow extends Entity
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
