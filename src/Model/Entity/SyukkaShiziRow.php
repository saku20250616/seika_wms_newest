<?php
namespace App\Model\Entity;

use App\Model\Table\LocationsTable;
use Cake\ORM\Entity;

/**
 * SyukkaShiziRow Entity
 *
 * @property int $id
 * @property int $center_id
 * @property string $hacchu_no
 * @property \Cake\I18n\Time $hacchu_date
 * @property int $hacchu_seq_no
 * @property \Cake\I18n\Time $syukka_date
 * @property int $staff_id
 * @property string $product_cd
 * @property int $irisuu
 * @property int $origin_id
 * @property string $vendor_cd
 * @property string $from_location_cd
 * @property \Cake\I18n\Time $nyuka_date
 * @property int $delivery_id
 * @property int $total
 * @property int $stock
 * @property bool $print_flg
 * @property bool $collect_flg
 * @property int $furiwake_row_id
 * @property int $keppin_row_id
 * @property int $tana_row_id
 * @property int $nyuka_yotei_row_id
 * @property int $mochikaeri_yotei_row_id
 * @property int $hacchu_row_id
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 *
 * @property \App\Model\Entity\Center $center
 * @property \App\Model\Entity\Staff $staff
 * @property \App\Model\Entity\Origin $origin
 * @property \App\Model\Entity\Vendor $vendor
 * @property \App\Model\Entity\SyukkaShiziAllocation[] $allocations
 * @property \App\Model\Entity\Delivery $delivery
 * @property \App\Model\Entity\Location $from_location
 * @property \App\Model\Entity\Product $product
 * @property \App\Model\Entity\SyukkaRow $syukka_row
 * @property \App\Model\Entity\MochikaeriRow $mochikaeri_row
 * @property \App\Model\Entity\HacchuRow $hacchu_row
 * @property \App\Model\Entity\NyukaYoteiRow $nyuka_yotei_row
 * @property \App\Model\Entity\NyukaYoteiRow $mochikaeri_yotei_row
 */
class SyukkaShiziRow extends Entity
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

    public function isDelivery($deliveryId)
    {
        return $this->delivery_id === $deliveryId;
    }

    public function zaikoKubunName()
    {
        $soukoNo = (int)substr($this->from_location_cd, -3);

        $text = $this->isNyukaYotei() ? '入荷予定' : '在庫';

        if ($soukoNo === LocationsTable::LOCATION_NO_ICHIBA) {
            return '持帰' . $text;
        } elseif ($soukoNo === LocationsTable::LOCATION_NO_KAKOUJYO) {
            return '加工所' . $text;
        } elseif ($soukoNo === LocationStable::LOCATION_NO_HONBU) {
            return '本部' . $text;
        }
    }

    /**
     * 入荷予定に対する出荷指示か？
     * @return bool
     */
    public function isNyukaYotei()
    {
        return !!$this->hacchu_no;
    }

    /**
     * 持帰となる出荷指示か？
     * @return bool
     */
    public function isMochikaeriShizi()
    {
        return $this->has('mochikaeri_yotei_row_id')
            && $this->mochikaeri_yotei_row_id;
    }
}
