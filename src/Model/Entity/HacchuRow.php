<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * HacchuRow Entity
 *
 * @property int $id
 * @property \Cake\I18n\Time $hacchu_date
 * @property int $seq_no
 * @property int $row_no
 * @property \Cake\I18n\Time $nyuka_yotei_date
 * @property int $center_id
 * @property string $vendor_cd
 * @property int $product_cd
 * @property int $origin_id
 * @property int $irisuu
 * @property bool $genryo_flg
 * @property bool $binshitei_flg
 * @property float $quantity
 * @property string $note
 * @property int $staff_id
 * @property bool $commit_flg
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 * @property \Cake\I18n\Time $deleted
 *
 * @property \App\Model\Entity\Center $center
 * @property \App\Model\Entity\Product $product
 * @property \App\Model\Entity\Origin $origin
 */
class HacchuRow extends Entity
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
    
    protected function _setOriginId($value)
    {
        if (!$value) {
            return 0;
        }
        return $value;
    }

    public function commit()
    {
        if (! $this->isCommit()) {
            $this->commit_flg = 1;
        }
    }

    public function isCommit()
    {
        return $this->commit_flg === 1;
    }
}
