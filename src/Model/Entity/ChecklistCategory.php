<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ChecklistCategory Entity
 *
 * @property int $id
 * @property string $center_cd
 * @property string $location_cd
 * @property string $cd
 * @property string $name
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 * @property string|null $parent_category_cd
 */
class ChecklistCategory extends Entity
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
        'center_cd' => true,
        'location_cd' => true,
        'cd' => true,
        'name' => true,
        'created' => true,
        'modified' => true,
        'parent_category_cd' => true,
    ];
}
