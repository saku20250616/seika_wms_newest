<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * NyukaYoteiRow Entity
 *
 * @property int $id
 * @property string $vendor_cd
 * @property \Cake\I18n\Time $hacchu_date
 * @property int $seq_no
 * @property \Cake\I18n\Time $nyuka_yotei_date
 * @property int $row_no
 * @property int $center_id
 * @property int $product_cd
 * @property int $origin_id
 * @property float $irisuu
 * @property bool $genryo_flg
 * @property bool $binshitei_flg
 * @property float $quantity
 * @property string $note
 * @property int $yokomochi_syukka_shizi_row_id
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 * @property \Cake\I18n\Time $deleted
 *
 * @property \App\Model\Entity\NyukaYotei $nyuka_yotei
 * @property \App\Model\Entity\Center $center
 * @property \App\Model\Entity\Origin $origin
 */
class NyukaYoteiRow extends Entity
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
     * 横持の入荷予定であるか？
     * @return bool
     */
    public function isYokomochi(): bool
    {
        return $this->has('yokomochi_syukka_shizi_row_id') &&
            !!$this->yokomochi_syukka_shizi_row_id;
    }

    /**
     * 持帰の入荷予定であるか？
     * @return bool
     */
    public function isMochikaeri(): bool
    {
        return $this->has('hacchu_no') && preg_match('/^9999\d+$/', $this->hacchu_no);
    }
}
