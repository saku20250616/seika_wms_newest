<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ChecklistResult Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenDate $date
 * @property int $checklist_id
 * @property int $user_id
 * @property bool $check_flag
 * @property \Cake\I18n\FrozenTime $check_datetime
 *
 * @property \App\Model\Entity\Checklist $checklist
 * @property \App\Model\Entity\User $user
 */
class ChecklistResult extends Entity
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
        'date' => true,
        'checklist_id' => true,
        'user_id' => true,
        'check_flag' => true,
        'check_datetime' => true,
        'checklist' => true,
        'user' => true,
    ];
}
