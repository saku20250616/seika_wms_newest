<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Vendor Entity
 *
 * @property int $id
 * @property string $name
 * @property string $zip
 * @property string $address1
 * @property string $address2
 * @property string $tel
 * @property string $fax
 * @property string $login_userid
 * @property string $login_password
 * @property string $email
 * @property bool $disable_flg
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 * @property \Cake\I18n\Time $deleted
 */
class Vendor extends Entity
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

    /**
     * @return bool
     */
    public function isIchibaKeiyu()
    {
        return !!$this->general_flg1;
    }

    protected function _setCd($cd) {
        return sprintf("%04d", $cd);
    }
}
