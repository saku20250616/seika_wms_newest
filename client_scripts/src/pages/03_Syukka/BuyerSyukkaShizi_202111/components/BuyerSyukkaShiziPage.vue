<template>
  <section class="page buyer-shukka-shizi">
    <!-- 画面ヘッダー -->
    <content-header>
      <h1>
        新バイヤー出荷指示
      </h1>
    </content-header>
    <!-- 画面コンテンツ -->
    <content-body>
      <content-box>
        <div slot="header">
          <buyer-syukka-shizi-search-form
              v-model="search"
              :staffs="staffs"
          />
        </div>
        <scrollable-table-wrapper>
          <furiwake-shizi-table
              :rows="filteredRows"
              :stores="stores"
              :filters="search"
              @save="saveHandler"
              @reload="reloadHandler"
              @add-row="addRowHandler"
              @open-furiwake-box="openFuriwakeBoxHandler"
          />
        </scrollable-table-wrapper>
      </content-box>
    </content-body>
    <!-- 画面フッター -->
    <content-footer>
    </content-footer>
    <v-dialog/>
    <portal-target name="origin-modal" class="input-origin"/>
  </section>
</template>

<script>
import BuyerSyukkaShiziSearchForm from './BuyerSyukkaShiziSearchForm'
import FuriwakeShiziTable from '@/pages/03_Syukka/BuyerSyukkaShizi_202111/components/FuriwakeShiziTable'
import FuriwakeBox from '@/pages/03_Syukka/BuyerSyukkaShizi_202111/components/partial/FuriwakeBox'
import { calculateSyukkaTotal } from '@/pages/03_Syukka/BuyerSyukkaShizi_202111/functions'

// function _calculateSyukkaTotal (row) {
//   const totalPieces = row.stock_rows.reduce((carry, stockRow) => {
//     return carry + stockRow.syukka_shizi_rows.reduce((carry1, ssRow) => {
//       if (ssRow.delivery_id < 1) return carry1
//       return carry1 + ssRow.allocations
//         .reduce((carry2, allocation) =>
//           Number(allocation.no) < 99 ? carry2 + allocation.quantity * stockRow.irisuu : carry2
//         , 0)
//     }, 0)
//   }, 0)
//   // 店舗発注の入数でケース数に換算
//   return Math.floor(totalPieces / row.irisuu)
// }

function _initRow (row, expanded = false) {
  row.expanded = expanded
  row.syukka_total = calculateSyukkaTotal(row)

  // 入荷予定の産地、入数、数量変更されることがあるので元の値を別で保持しておく
  row.stock_rows.forEach(sRow => {
    if (sRow.hacchu_no) { // 発注Noがあるのは入荷予定
      sRow._origin_id = sRow.origin_id
      sRow._irisuu = sRow.irisuu
      sRow._stock = sRow.stock
    }
  })
  return row
}

async function getData (params) {
  const { data } = await fetch('api/buyer-furiwake.json', {
    data: params
  })
  return data.map(row => _initRow(row))
}

export default {
  name: 'BuyerSyukkaShiziPage',
  components: {
    FuriwakeShiziTable,
    BuyerSyukkaShiziSearchForm
  },
  props: [
    // 'staffs',
    'login_user',
    'defaultCenterId'
  ],
  inject: ['masters'],
  data: () => ({
    search: {
      center_id: '',
      location_cd: '',
      syukka_date: '',
      vendor_cd: '',
      keyword: '',
      delivery_id: '',
      staff_id: '',
      shohin_jokyo: null
    },
    staffs: [],
    furiwakeRows: [],
    // furiwakeBoxInputRow: null,
    originModal: {
      show: false
    }
  }),
  watch: {
    'search.center_id': function () { this.loadStoreFuriwakeRows() },
    'search.syukka_date': function () { this.loadStoreFuriwakeRows() }
  },
  async created () {
    // this.search.center_id = this.login_user.profile.center_id
    this.search.center_id = this.defaultCenterId
    // this.search.location_cd = this.login_user.profile.location_cd
    this.search.syukka_date = moment(new Date()).format('YYYY/MM/DD')
    // this.masters.staffs = this.staffs
  },
  mounted () {
    this.loadStoreFuriwakeRows()
  },
  methods: {
    async loadStoreFuriwakeRows () {
      const params = {
        center_id: this.search.center_id,
        syukka_date: this.search.syukka_date.replaceAll('/', '-')
      }
      // const { data } = await fetch('api/buyer-furiwake.json', { data: params })
      // this.furiwakeRows = data.map(row => {
      //   row.expanded = false
      //   row.store_order_total = row.store_order_allocations.reduce((carry, a) => carry + a.quantity, 0)
      //   // 入荷予定の産地、入数、数量変更されることがあるので元の値を別で保持しておく
      //   row.stock_rows.forEach(sRow => {
      //     if (sRow.hacchu_no) { // 発注Noがあるのは入荷予定
      //       sRow._origin_id = sRow.origin_id
      //       sRow._irisuu = sRow.irisuu
      //       sRow._stock = sRow.stock
      //     }
      //   })
      //   return row
      // })
      this.furiwakeRows = await getData(params)
    },
    async reloadHandler (row, expanded = true) {
      const params = {
        center_id: this.search.center_id,
        syukka_date: this.search.syukka_date.replaceAll('/', '-'),
        product_cd: row.product_cd
      }
      const { data } = await fetch('api/buyer-furiwake.json', { data: params })
      // const _row = Object.assign(data[0], { expanded })
      // _row.store_order_total = _row.store_order_allocations.reduce((carry, a) => carry + a.quantity, 0)
      const _row = Object.assign(_initRow(data[0]), { expanded })
      const index = this.furiwakeRows.findIndex(furiwakeRow => furiwakeRow.product_cd === row.product_cd)
      if (index !== -1) {
        this.furiwakeRows.splice(index, 1, _row)
      }
    },
    async saveHandler (row) {
      // 出荷指示行を取得する
      const syukkaShiziRows = []
      const nyukaYoteiRows = []
      row.stock_rows.forEach(stockRow => {
        const isChanged = !!stockRow.hacchu_no &&
            (stockRow._irisuu !== stockRow.irisuu ||
              Number(stockRow._origin_id) !== Number(stockRow.origin_id) ||
              stockRow._stock !== stockRow.stock)
        if (isChanged) {
          nyukaYoteiRows.push({
            id: stockRow.id,
            origin_id: stockRow.origin_id,
            irisuu: stockRow.irisuu,
            quantity: stockRow.stock
          })
        }
        stockRow.syukka_shizi_rows.forEach(ssRow => {
          if (ssRow.delivery_id !== 0) {
            ssRow.total = ssRow.allocations.reduce((carry, allocation) => carry + allocation.quantity, 0)
            ssRow.irisuu = stockRow.irisuu
            ssRow.origin_id = stockRow.origin_id
            if (ssRow.total > 0 || !!ssRow.id) {
              syukkaShiziRows.push(ssRow)
            }
          }
        })
      })
      try {
        const response = await fetch('api/buyer-furiwake/bulk-save.json',
          {
            data: {
              syukka_shizi_rows: syukkaShiziRows,
              nyuka_yotei_rows: nyukaYoteiRows
            },
            method: 'POST'
          })

        // 保存した商品関連のレコードを再読み込み
        if (response.result === true) {
          await this.reloadHandler(row, true)
          this.$modal.show('dialog', {
            title: '保存完了',
            text: '正常に保存されました。',
            buttons: [
              {
                title: '閉じる',
                handler: () => {
                  this.$modal.hide('dialog')
                }
              }
            ]
          })
        }
      } catch (error) {
        this.$modal.show('dialog', {
          title: 'エラー',
          text: error.message,
          buttons: [
            {
              title: '閉じる',
              handler: () => {
                this.$modal.hide('dialog')
              }
            }
          ]
        })
      }
    },
    addRowHandler (event) {
      const index = event.syukka_shizi_row_index
      const syukkaShiziRow = event.stock_row.syukka_shizi_rows[index]
      const newRow = { ...syukkaShiziRow, ...{ id: null, delivery_id: '' } }
      newRow.allocations = syukkaShiziRow.allocations.map(alloc => ({
        no: alloc.no,
        location_cd: alloc.location_cd,
        quantity: 0
      }))
      event.stock_row.syukka_shizi_rows.splice(index + 1, 0, newRow)
    },
    openFuriwakeBoxHandler (event) {
      this.$modal.show(
        FuriwakeBox,
        {
          target: event.syukkaShiziRow,
          stockNum: event.stockNum,
          stores: this.stores
        },
        {
          height: 'auto',
          draggable: true
        })
    }
  },
  computed: {
    // centers: () => masters.centers,
    // vendors: () => masters.vendors,
    // locations: () => masters.locations,
    // deliveries: () => masters.deliveries,
    // staffs: () => masters.staffs,
    stores () { return this.masters.locations.filter(location => location.center_id === this.search.center_id && parseInt(location.type) === 2 /* && location.no < 99 */) },
    filteredRows () {
      return this.furiwakeRows.filter(
        furiwakeRow => (
          // ((this.search.location_cd === '' && furiwakeRow.stock_rows.length === 0) ||
          //           furiwakeRow.stock_rows.some(
          //             sRow => (this.search.location_cd === '' || sRow.location_cd === this.search.location_cd)
          //           )) &&
          (this.search.keyword === '' || furiwakeRow.product_name.indexOf(this.search.keyword) !== -1) &&
            ((this.search.vendor_cd === '' && furiwakeRow.stock_rows.length === 0) ||
              furiwakeRow.stock_rows.some(
                sRow => (this.search.vendor_cd === '' || sRow.vendor_cd === this.search.vendor_cd)
              )
            ) &&
            ((this.search.location_cd === '' && furiwakeRow.stock_rows.length === 0) ||
              furiwakeRow.stock_rows.some(
                sRow => (this.search.location_cd === '' || sRow.location_cd === this.search.location_cd)
              )
            )
        )
      )
    }
  }
}
</script>

<style scoped>

</style>
