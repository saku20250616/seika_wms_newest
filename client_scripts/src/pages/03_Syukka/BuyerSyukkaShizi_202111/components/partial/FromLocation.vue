<template>
  <span :class="{'text-red': isNyukazumi === false}">{{fromName}}</span>
</template>

<script>
export default {
  name: 'FromLocation',
  props: ['stockRow', 'syukkaShiziRow'],
  inject: ['masters'],
  methods: {
    fromLocationName () {
      const fromLocation = this.masters.locations.find(location => location.cd === this.syukkaShiziRow.from_location_cd)
      return fromLocation.short_name
    },
    honbuLocationName () {
      const honbuLocation = this.masters.locations.find(
        location => location.center_id === this.syukkaShiziRow.center_id &&
              location.type === 1 &&
              location.no === 1
      )
      return honbuLocation.short_name
    }
  },
  computed: {
    fromName () {
      const isHonbu = this.syukkaShiziRow.from_location_cd.slice(-3) === '001'
      const isNyukaYotei = !!this.syukkaShiziRow.hacchu_no // 入荷予定か？
      const isSyukka = this.syukkaShiziRow.allocations.reduce((carry, alloc) => carry + alloc.quantity, 0) > 0 // 出荷指示がかかっているか？
      // const isNyukazumi = (this.syukkaShiziRow.is_mochikaeri === false && this.stockRow.nyukazumi_flg) ||
      //     (this.syukkaShiziRow.is_mochikaeri === true && this.syukkaShiziRow.mochikaeri_nyukazumi_flg)

      if (isHonbu) {
        return this.honbuLocationName() + (isNyukaYotei && this.isNyukazumi === false ? '入荷予定' : '在庫')
      } else {
        if (isSyukka && this.isNyukazumi) {
          return this.honbuLocationName() + '在庫'
        } else if (isSyukka && !this.isNyukazumi) {
          return this.fromLocationName() + '持帰'
        } else {
          return this.fromLocationName() + '在庫'
        }
      }
    },
    isNyukazumi () {
      return parseInt(this.stockRow.row_type) === 1 ||
          (this.syukkaShiziRow.is_mochikaeri === false && this.stockRow.nyukazumi_flg) ||
          (this.syukkaShiziRow.is_mochikaeri === true && this.syukkaShiziRow.mochikaeri_nyukazumi_flg)
    }
  }
}
</script>

<style scoped>

</style>
