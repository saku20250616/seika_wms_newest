<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * FuriwakeAllocation Entity
 *
 * @property int $id
 * @property int $furiwake_row_id
 * @property int $store_no
 * @property int $quantity
 * @property string $location_cd
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 *
 * @property \App\Model\Entity\FuriwakeRow $furiwake_row
 */
class FuriwakeAllocation extends Entity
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
