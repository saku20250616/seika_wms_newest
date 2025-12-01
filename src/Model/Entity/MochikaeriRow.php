<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * MochikaeriRow Entity
 *
 * @property int $id
 * @property int $center_id
 * @property \Cake\I18n\Time $hacchu_date
 * @property int $hacchu_seq_no
 * @property \Cake\I18n\Time $syukka_date
 * @property string $product_cd
 * @property int $irisuu
 * @property int $origin_id
 * @property string $vendor_cd
 * @property string $from_location_cd
 * @property \Cake\I18n\Time $nyuka_date
 * @property int $delivery_id
 * @property int $total
 * @property int $quantity
 * @property bool $collect_flg
 * @property int $syukka_shizi_row_id
 * @property int $staff_id
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 *
 * @property \App\Model\Entity\Center $center
 * @property \App\Model\Entity\Origin $origin
 * @property \App\Model\Entity\Delivery $delivery
 * @property \App\Model\Entity\SyukkaShiziRow $syukka_shizi_row
 * @property \App\Model\Entity\Staff $staff
 */
class MochikaeriRow extends Entity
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
