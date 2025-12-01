<?php
namespace App\Model\Entity;

use App\Model\Table\LocationsTable;
use Cake\ORM\Entity;

/**
 * Location Entity
 *
 * @property int $id
 * @property string $cd
 * @property int $type
 * @property int $center_id
 * @property int $no
 * @property string $name
 * @property bool $disable_flg
 * @property string $yokomochi_location_cd
 * @property string $yokomochi_vendor_cd
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 * @property \Cake\I18n\Time $deleted
 *
 * @property Center $center
 */
class Location extends Entity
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

    public function isHonbu()
    {
        return $this->isSouko() &&
            $this->no === LocationsTable::LOCATION_NO_HONBU;
    }

    public function isIchiba()
    {
        return $this->isSouko() &&
            $this->no === LocationsTable::LOCATION_NO_ICHIBA;
    }

    public function isKakoujo()
    {
        return $this->isSouko() &&
            $this->no === LocationsTable::LOCATION_NO_KAKOUJYO;
    }

    public function isSouko()
    {
        return $this->type === LocationsTable::LOCATION_TYPE_SOUKO;
    }

    public function isStore()
    {
        return $this->type === LocationsTable::LOCATION_TYPE_TENPO;
    }
}
