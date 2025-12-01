<template>
  <tr :class="{'not-first': index > 0}">
    <td class="left col1">
      <button class="btn btn-sm" style="padding:2px 5px" @click="emitAddRow"><i class="fa fa-plus"></i></button>
      <span v-if="isNyukaYotei">入荷予定:{{stockRow.hacchu_no|hacchuNoFormat}}</span>
      <span v-else>在&emsp;&emsp;庫</span>
    </td>
    <td class="left col2 text-right">
      <div v-if="isEditable" class="form-group">
        <input type="number" min="0" max="999" v-model.number="stockRow.irisuu" class="form-control text-right">
      </div>
      <template v-else>
        {{ stockRow.irisuu }}
      </template>
    </td>
    <td class="left col3">
      <input-origin-portal v-if="isEditable" v-model="stockRow.origin_id" :origin-areas="masters.origins" position="fixed"></input-origin-portal>
      <template v-else>
        {{ stockRow.origin_name }}
      </template>
    </td>
    <td class="left col4 text-center">{{ stockRow.nyuka_date.slice(-5) }}</td>
    <td class="left col5">{{ stockRow.vendor_name }}</td>
    <td class="left col6">
      <from-location
          :stock-row="stockRow"
          :syukka-shizi-row="syukkaShiziRow"
      />
    </td>
    <td class="left col7">
      <div class="form-group" :class="{'has-error': total > 0 && !syukkaShiziRow.delivery_id }">
        <select
            v-model="syukkaShiziRow.delivery_id"
            class="form-control"
        >
          <option value></option>
          <option
              v-for="delivery in masters.deliveries"
              v-text="delivery.name"
              :value="delivery.id"
              :key="delivery.id"
          ></option>
          <option value="0">中止</option>
        </select>
      </div>
    </td>
    <td class="left col8 text-right" :class="{ 'red': stockNum < total }">
      <div v-if="isEditable" class="form-group">
        <input type="number" min="0" max="999" v-model.number="stockRow.stock" class="form-control text-right">
      </div>
      <template v-else>
        {{stockNum}}
      </template>
    </td>
    <td class="left col9 text-right">{{total}}</td>
    <td class="left col10 text-center">
      <a href="#" class="btn" @click="$emit('open-furiwake-box', {stockRow, syukkaShiziRow, stockNum})">
        <i class="fa fa-edit"></i>
      </a>
    </td>
    <td v-for="(store, index) in stores" :key="store.cd">
      <div class="form-group">
        <input type="number" min="0" max="9999" :value="quantity(index)" class="form-control text-right" @input="syukkaShiziRow.allocations[index].quantity=parseInt($event.target.value || 0)">
      </div>
    </td>
  </tr>
</template>

<script>
import hacchuNoFormat from '@/lib/filters/hacchuNoFormat'
import FromLocation from '@/pages/03_Syukka/BuyerSyukkaShizi_202111/components/partial/FromLocation'
import InputOriginPortal from '@/components/InputOriginPortal'

export default {
  name: 'FuriwakeShiziStockRow',
  components: {
    FromLocation,
    InputOriginPortal
  },
  props: {
    furiwakeRow: Object,
    stockRow: Object,
    syukkaShiziRow: Object,
    stores: Array,
    // deliveries: Array,
    index: Number
  },
  // data () {
  //   return {
  //     editable: {
  //       irisuu: false,
  //       origin: false,
  //       zaiko: false
  //     }
  //   }
  // },
  inject: ['masters'],
  filters: {
    hacchuNoFormat
  },
  methods: {
    quantity (storeIndex) {
      return this.syukkaShiziRow.allocations[storeIndex].quantity || ''
    },
    emitAddRow () {
      // const newRow = { ...this.syukkaShiziRow, ...{ id: null, delivery_id: '' } }
      // newRow.syukka_shizi_rows = this.syukkaShiziRow.allocations.map(alloc => ({
      //   no: alloc.no,
      //   location_cd: alloc.location_cd,
      //   quantity: 0
      // }))
      this.$emit('add-row', { syukka_shizi_row_index: this.index, stock_row: this.stockRow })
    }
    // changeEdit (field) {
    //   if (this.isNyukaYotei === false) return
    //   this.editable[field] = true
    // }
  },
  computed: {
    isNyukaYotei () {
      return this.stockRow.hacchu_no !== null
    },
    total () {
      return this.syukkaShiziRow.allocations.reduce((carry, allocation) => carry + allocation.quantity, 0)
    },
    // 在庫数
    stockNum () {
      if (this.index === 0) return this.stockRow.stock
      let stock = this.stockRow.stock
      for (let i = 0; i < this.index; i++) {
        // 便が中止の場合は、処理せずスキップ
        if (parseInt(this.stockRow.syukka_shizi_rows[i].delivery_id) === 0) {
          continue
        }
        // 対象行の前までの出荷数量分を初期在庫数から引いていく
        stock -= this.stockRow.syukka_shizi_rows[i].allocations.reduce((carry, alloc) => carry + alloc.quantity, 0)
      }
      return stock
    },
    isEditable () {
      return this.isNyukaYotei && this.index === 0
    }
  }
}
</script>

<style scoped>
  input[type=number]::-webkit-outer-spin-button,
  input[type=number]::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin:0;
  }
  .col1 {
    padding-left: 1.2em;
  }
  tr.not-first > td.col1,
  tr.not-first > td.col2,
  tr.not-first > td.col3,
  tr.not-first > td.col4,
  tr.not-first > td.col5 {
    color: lightgray;
  }
  tr>td.col8 {
    background-color: aliceblue!important;
  }
  /*.form-control {*/
  /*  height: 28px;*/
  /*  padding: 0;*/
  /*}*/
</style>
