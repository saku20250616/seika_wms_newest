<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * SyukaShiziAllocation Entity
 *
 * @property int $id
 * @property int $syukka_shizi_row_id
 * @property string $location_cd
 * @property int $quantity
 *
 * @property SyukkaShiziRow $syukka_shizi_row
 * @property Location $location
 */
class SyukkaShiziAllocation extends Entity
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
