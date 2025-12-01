<template>
  <table id="buyer-furiwake-table" class="table table-condensed">
    <thead>
    <tr class="info">
      <th class="left col1">
        <div class="m-0 p-0" style="position:relative">
          <a href="javascript:void(0)" style="position:absolute;left:2px" :disabled="disabled" @click="clickAllExpand">
            <i :class="`fa fa-${btnClass}`"></i></a>
          <a href="javascript:void(0)" alt="商品コード順で並べ替え" @click="isSorted=false">
            商 品<i class="fa fa-sort-asc" v-show="isSorted===false"></i>
          </a>
        </div>
      </th>
      <th class="left col2 text-center">入数</th>
      <th class="left col3">産地</th>
      <th class="left col4 text-center">入荷日</th>
      <th class="left col5">ベンダー</th>
      <th class="left col6">出庫元</th>
      <th class="left col7">出荷便</th>
      <th class="left col8">在庫数</th>
      <th class="left col9" style="padding-left:0;padding-right:0">
        <a href="javascript:void(0)" alt="出荷合計の降順で並べ替え" @click="syukkaGoukeiSort(true)">
          出荷合計<i class="fa fa-sort-desc" v-show="isSorted===true"></i>
        </a>
      </th>
      <th class="left col10">差異</th>
      <!-- 店舗 -->
      <th v-for="store in stores" :key="store.cd" class="store">{{!store.yokomochi_location_cd ? store.no : store.short_name}}</th>
    </tr>
    </thead>
    <furiwake-shizi-row v-for="row in sortedRows"
                        :filters="filters"
                        :stores="stores"
                        :row="row"
                        :key="row.id"
                        :expanded.sync="row.expanded"
                        @save="$emit('save', $event)"
                        @cancel="$emit('reload', $event)"
                        @add-row="$emit('add-row', $event)"
                        @open-furiwake-box="$emit('open-furiwake-box', $event)"
    />
  </table>
</template>

<script>
import FuriwakeShiziRow from '@/pages/03_Syukka/BuyerSyukkaShizi_202111/components/FuriwakeShiziRow'

// const calculateSyukkaTotal = row => {
//   return row.stock_rows.reduce((carry1, stockRow) => {
//     return carry1 +
//         stockRow.syukka_shizi_rows.reduce((carry2, ssRow) => {
//           return carry2 + ssRow.allocations.reduce((carry3, alloc) => carry3 + (alloc.no < 99 ? alloc.quantity : 0), 0)
//         }, 0)
//   }, 0)
// }

// const calculateFuriwakeTotal = row => row.store_order_allocations.reduce((carry, a) => carry + a.quantity, 0)

export default {
  name: 'FuriwakeShiziTable',
  components: { FuriwakeShiziRow },
  props: {
    stores: Array,
    rows: Array,
    filters: Object
    // deliveries: Array
  },
  data () {
    return {
      btnClass: 'plus',
      disabled: false,
      isSorted: false
    }
  },
  methods: {
    clickAllExpand () {
      const btnClass = this.btnClass === 'plus' ? 'minus' : 'plus'
      const expanded = this.btnClass === 'plus'

      this.btnClass = btnClass
      this.disabled = true
      setTimeout(() => {
        this.$nextTick(() => {
          for (let i = 0; i < this.rows.length; i++) {
            this.rows[i].expanded = expanded
          }
          this.disabled = false
        })
      }, 1)
    },
    syukkaGoukeiSort (flag) {
      this.isSorted = flag
    }
  },
  computed: {
    sortedRows () {
      if (this.isSorted) {
        return [...this.rows].sort((a, b) => b.syukka_total - a.syukka_total)
      } else {
        return this.rows
      }
    }
  }
}
</script>

<style lang="scss">
  #buyer-furiwake-table {
    table-layout: fixed;
    td {
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;

      &.blue, .blue {
        color:blue;
      }
      &.red, .red {
        color:red;
      }
    }
    .col1 { width:260px; left:0; } /* 商品名 */
    .col2 { width:50px; left:260px;} /* 入数 */
    .col3 { width:90px; left:310px;} /* 産地 */
    .col4 { width:60px; left:400px;} /* 入荷日 */
    .col5 { width:100px; left:460px; text-overflow: ellipsis; } /* ベンダー */
    .col6 { width:100px; left:560px;} /* 出庫元 */
    .col7 { width:70px; left:660px;} /* 出荷便 */
    .col8 { width:50px; left:730px;} /* 在庫数 */
    .col9 { width:75px; left:780px;} /* 出荷合計 */
    .col10 { width:60px; left:855px; border-right-width:2px;} /* 差異 */
    .store { width:50px; }
  }
</style>
