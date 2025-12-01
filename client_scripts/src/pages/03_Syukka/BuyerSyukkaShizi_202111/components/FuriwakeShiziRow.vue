<template>
  <tbody>
  <tr class="first" :class="{ 'expanded': expanded }">
    <td class="left col1">
      <a href="#" @click="$emit('update:expanded', !expanded)"><i :class="`fa fa-${btnClass}`"></i> {{ row.product_name }}</a>
    </td>
    <td class="left col2 text-right">{{ row.irisuu }}</td>
    <td class="left col3"><!-- 産地 --></td>
    <td class="left col4"><!-- 入荷日 --></td>
    <td class="left col5"><!-- ベンダー --></td>
    <td class="left col6"><!-- 出荷元 --></td>
    <td class="left col7"><!-- 便 --></td>
    <td class="left col8"><!-- 在庫数 --></td>
    <td class="left col9 text-right">{{ syukkaTotal }}</td>
    <td class="left col10 text-right" style="font-weight:bold">
      <plus-minus :value="syukkaTotal - orderTotal"></plus-minus>
    </td>
    <td v-for="(store, index) in stores"
        class="text-right"
        :key="store.cd">
      <plus-minus :value="storeSyukkaSubTotals[index] - row.store_order_allocations[index].quantity"></plus-minus>
    </td>
  </tr>
  <tr class="second">
    <td class="left col1">
    </td>
    <td class="left col2"></td>
    <td class="left col3"><!-- 産地 --></td>
    <td class="left col4"><!-- 入荷日 --></td>
    <td class="left col5"><!-- ベンダー --></td>
    <td class="left col6"><!-- 出荷元 --></td>
    <td class="left col7"><!-- 便 --></td>
    <td class="left col8"><!-- 在庫数 --></td>
    <td class="left col9 text-right color" style="white-space:nowrap;text-overflow:clip">発注総数</td>
    <td class="left col10 text-right color">{{ orderTotal }}</td>
    <td v-for="(store, index) in stores"
        class="store text-right color"
        :key="store.cd">{{ row.store_order_allocations[index].quantity || '' }}
    </td>
  </tr>
  <template v-for="stockRow in row.stock_rows">
    <!-- 出荷指示レコードでループ -->
    <furiwake-shizi-stock-row
        v-for="(ssRow, index) in stockRow.syukka_shizi_rows"
        v-show="expanded && isShow(stockRow)"
        :key="`sr-${stockRow.row_type}-${stockRow.id}-${index}`"
        :stock-row="stockRow"
        :syukka-shizi-row="ssRow"
        :stores="stores"
        :index="index"
        @add-row="$emit('add-row', $event)"
        @open-furiwake-box="$emit('open-furiwake-box', $event)"
    />
  </template>
  <tr class="secondary" v-show="expanded">
    <td colspan="10" style="position:sticky;left:0" class="text-right">
      <div class="buttons">
        <button class="btn btn-sm btn-secondary" @click="cancelHandler">キャンセル</button>
        <button class="btn btn-sm btn-primary" @click="$emit('save', row)"> 保&emsp;存 </button>
      </div>
    </td>
    <td v-for="store in stores"
        class="text-right"
        :key="store.cd">
    </td>
  </tr>
  </tbody>
</template>

<script>
import FuriwakeShiziStockRow from '@/pages/03_Syukka/BuyerSyukkaShizi_202111/components/FuriwakeShiziStockRow'
import PlusMinus from '@/pages/03_Syukka/BuyerSyukkaShizi_202111/components/partial/PlusMinus'
import { calculateSyukkaTotal } from '@/pages/03_Syukka/BuyerSyukkaShizi_202111/functions'

export default {
  name: 'FuriwakeShiziRow',
  components: { PlusMinus, FuriwakeShiziStockRow },
  props: {
    stores: Array,
    // deliveries: Array,
    row: Object,
    expanded: Boolean,
    filters: Object
  },
  // data () {
  //   return {
  //     expanded: false
  //   }
  // },
  methods: {
    // plusMinus (value) {
    //   if (value > 0) {
    //     return '+' + value
    //   } else if (value < 0) {
    //     return value
    //   }
    //   return ''
    // },
    cancelHandler () {
      // this.expanded = false
      this.$emit('cancel', this.row)
    },
    isShow (stockRow) {
      return (this.filters.vendor_cd === '' || stockRow.vendor_cd === this.filters.vendor_cd) &&
          (this.filters.location_cd === '' || stockRow.location_cd === this.filters.location_cd)
    }
  },
  computed: {
    btnClass () {
      return this.expanded ? 'minus' : 'plus'
    },
    caseTotal () {
      return this.row.store_order_allocations.reduce((carry, item) => carry + item.quantity, 0)
    },
    pieceTotal () {
      return this.caseTotal * this.row.irisuu
    },
    // 出荷指示ケース数（振分指示入数で換算）
    syukkaTotal () {
      // // バラで合計
      // const totalPieces = this.row.stock_rows.reduce((carry, stockRow) => {
      //   return carry + stockRow.syukka_shizi_rows.reduce((carry1, ssRow) => {
      //     if (ssRow.delivery_id < 1) return carry1
      //     return carry1 + ssRow.allocations
      //       .reduce((carry2, allocation) =>
      //         Number(allocation.no) < 99 ? carry2 + allocation.quantity * stockRow.irisuu : carry2
      //       , 0)
      //   }, 0)
      // }, 0)
      // // 店舗発注の入数でケース数に換算
      // return Math.floor(totalPieces / this.row.irisuu)
      return calculateSyukkaTotal(this.row)
    },
    orderTotal () {
      return this.row.store_order_allocations.reduce((carry, allocation) => carry + allocation.quantity, 0)
    },
    storeSyukkaSubTotals () {
      const storePieces = []
      this.row.stock_rows.forEach(row => {
        row.syukka_shizi_rows.forEach(ssRow => {
          ssRow.allocations.forEach((alloc, index) => {
            if (Number(alloc.no) < 99) {
              storePieces[index] = (storePieces[index] || 0) + alloc.quantity * row.irisuu
            }
          })
        })
      })
      return storePieces.map(pieces => Math.floor(pieces / this.row.irisuu))
    }
  }
}
</script>

<style scoped>
  .table>tbody>tr.first>td,
  .table>tbody>tr.second>td.color { background-color: lightyellow; }
  /* .table>tbody>tr.secondary>td { background-color: lightgray; } */
  .expanded td { font-weight: bold; }
  .buttons button {
    width: 100px;
    margin: 0 8px;
  }
</style>
