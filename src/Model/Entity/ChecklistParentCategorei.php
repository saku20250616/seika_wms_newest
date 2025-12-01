<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ChecklistParentCategorei Entity
 *
 * @property int $id
 * @property string $name
 * @property string $center_cd
 * @property string $location_cd
 * @property string $cd
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 */
class ChecklistParentCategorei extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected $_accessible = [
        'name' => true,
        'center_cd' => true,
        'location_cd' => true,
        'cd' => true,
        'created' => true,
        'modified' => true,
    ];
}
