<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * NyukaYotei Entity
 *
 * @property int $id
 * @property int $staff_id
 * @property string $vendor_cd
 * @property \Cake\I18n\Time $hacchu_date
 * @property int $seq_no
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 * @property \Cake\I18n\Time $deleted
 *
 * @property \App\Model\Entity\Vendor $vendor
 * @property \App\Model\Entity\Staff $staff
 */
class NyukaYotei extends Entity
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

    public function hacchuNo($glue = '-')
    {
        $vendorCd = sprintf("%04d", $this->vendor_cd);
        $hacchuDate = $this->hacchu_date->i18nFormat('yyyyMMdd');
        $seqNo = sprintf("%02d", $this->seq_no);

        return implode($glue, [$vendorCd, $hacchuDate, $seqNo]);
    }
}
