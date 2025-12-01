<template>
  <div class="stock-inspection">
    <select-printer-modal/>
    <div class="content-header mb-4">
      <div class="float-right ml-4">
        <span class="text-bold mr-1">印刷先：{{currentPrinter}}</span>
        <button class="btn btn-secondary" @click="$modal.show('select-printer-modal')">変更</button>
      </div>
      <div class="float-right">
        <input type="text" :value="hacchu_no" @input="updateHacchuNo($event.target.value)"
               class="form-control barcode mb-2" placeholder="発注書NO."
               @keypress.enter="searchByHacchuNo">
      </div>
      <h4>入荷検品 <small><my-location/></small></h4>
    </div>
    <div class="content-body" style="clear:both">
      <form class="form-inline clearfix" @submit.prevent>
        <input-date :value="date_from" @input="updateDateFrom"
                    :my-class="'form-control form-control-lg mb-2 date'" :allow-empty="false"></input-date>
        <span>～</span>
        <input-date :value="date_to" @input="updateDateTo"
                    :my-class="'form-control form-control-lg date mb-2 mr-sm-2'"
                    :allow-empty="false"></input-date>
        <select :value="vendor_cd" @change="updateVendorCd($event.target.value)"
                class="form-control form-control-lg mr-sm-2 mb-2">
          <option value="">ベンダー選択</option>
          <option v-for="vendor in vendors" :value="vendor.cd" :key="vendor.cd">{{ vendor.name }}</option>
        </select>
        <input type="text" v-model="keyword"
               class="form-control form-control-lg mr-sm-2 mb-2" placeholder="商品名">
        <button type="button" class="btn btn-lg btn-primary mb-2 mr-sm-2" @click="search">検索</button>
<!--        <button type="button" class="btn btn-lg btn-secondary mb-2" @click="$modal.show('select-printer-modal')">プリンター選択</button>-->
      </form>
      <table ref="table" class="table table-sm table-hover table-valign-middle" style="table-layout:fixed">
        <thead>
        <tr class="table-info">
          <th>商品名</th>
          <th style="width:90px">産地</th>
          <th style="width:60px">入数</th>
          <th style="width:60px">数量</th>
          <th style="width:90px">入荷予定</th>
          <th style="width:120px">産地</th>
          <th style="width:75px">入数</th>
          <th style="width:75px">数量</th>
          <th style="width:75px">短冊</th>
          <th style="width:60px"></th>
          <th style="width:60px">分納</th>
          <th style="width:90px"></th>
        </tr>
        </thead>
        <tbody>
        <template v-for="(yRow, index1) in rows">
<!--          <template v-for="(nRow, index) in yRow.nyuka_rows">-->
            <tr v-for="(nRow, index) in yRow.nyuka_rows" class="my-row" :class="{'bg-mochikaeri': isMochikaeri(yRow)}" :key="`key-${index1}-${index}`">
              <td>
                <small>{{ nRow.hacchu_no|hacchu_no_format }}</small>
                <br/>
                <a class="text-blue" v-if="nRow.id && nRow.checked_flg" href="javascript:void(0)"
                   @click="openPrintTanzaku(yRow)">{{ yRow.product ? yRow.product.name : '' }}</a>
                <span v-else>{{ yRow.product ? yRow.product.name : ''}}</span>
              </td>
              <td class="text-center" v-text="yRow.origin ? yRow.origin.name : ''"></td>
              <td class="text-center" v-text="yRow.irisuu"></td>
              <td class="text-center" v-text="yRow.quantity"></td>
              <td>{{ yRow.nyuka_yotei_date|date_short }}</td>
              <td>
                <input-origin :origin-areas="origins" v-model="nRow.origin_id"
                              :my-class="'form-control'" position="fixed"></input-origin>
              </td>
              <td class="text-right">
                <input-number v-model="nRow.irisuu" :position="position"
                              :my-class="{'form-control': true,  'input-lg':true, 'text-center':true}"
                              min="0"/>
              </td>
              <td class="text-right" :class="{ danger: nRow.quantity < yRow.quantity }">
                <input-number v-model="nRow.quantity" :position="position"
                              :my-class="{'form-control': true,  'input-lg':true, 'text-center':true}"
                              :class="{'text-red' : nRow.quantity < yRow.quantity}"/>
              </td>
              <td class="text-right">
                <input-number v-model="nRow.tanzaku_num" :position="position"
                              :my-class="{'form-control': true,  'input-lg':true, 'text-center':true}"/>
              </td>
              <td>
                <div v-if="yRow.binshitei_flg">2便</div>
                <div v-if="yRow.genryo_flg">原料</div>
              </td>
              <td class="text-center">
                <button class="btn btn-link" v-if="!yRow.isBunnou" @click="insertBunnou(nRow, yRow)"><i class="fa fa-plus"></i></button>
                <button class="btn btn-link text-danger" v-else @click="removeBunnou(yRow)"><i class="fa fa-minus"></i></button>
              </td>
              <td class="text-center">
                <button :class="[nRow.checked_flg ? 'btn btn-success' : 'btn btn-secondary']"
                        style="width:100%" v-text="nRow.checked_flg ? '入荷済' : '未入荷'"
                        @click="toggleCheck(nRow, yRow)"></button>
              </td>
            </tr>
<!--          </template>-->
        </template>
        </tbody>
      </table>

      <div class="row mb-3" v-if="rows.length > 0">
        <div class="col-sm-4 offset-sm-4">
          <button class="btn btn-primary btn-lg btn-block" @click="save">保&emsp;存</button>
        </div>
      </div>
    </div>

    <modal name="modal-tanzaku-print" width="600" height="280" @before-open="beforeOpenPrintTanzaku">
      <div class="modal-header">
        <h4>短冊 再印刷</h4>
      </div>
      <div class="modal-body">
        <form class="form">
          <div class="form-group row">
            <label class="col-sm-2 col-form-label col-form-label-lg">印刷数</label>
            <div class="col-sm-2">
              <input-number
                  v-model="tanzakuModal.num"
                  :my-class="{'form-control': true, 'form-control-lg': true}"
                  :position="position"/>
            </div>
            <label class="col-sm-1 col-form-label col-form-label-lg">枚</label>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-lg btn-secondary" @click="closePrintTanzaku">閉じる</button>
        <button type="button" class="btn btn-lg btn-primary" @click="printTanzaku">印&emsp;刷</button>
      </div>
    </modal>
  </div>
</template>

<style>
.bg-mochikaeri {
  background-color: #f2dede;
}
</style>

<script>
import mState from '../mapState'
import { mapGetters, mapMutations } from 'vuex'
import moment from 'moment'
// eslint-disable-next-line camelcase
import hacchu_no_format from '@/lib/filters/hacchuNoFormat'
import MyLocation from '@/pages/20_MobileHonbu/components/MyLocation'
import SelectPrinterModal from '@/pages/20_MobileHonbu/components/SelectPrinterModal.vue'

export default {
  name: 'StockInspectionPage',
  components: { SelectPrinterModal, MyLocation },
  data () {
    return {
      // rows: [],
      currentRow: null,
      position: {
        position: 'fixed',
        bottom: '15px',
        right: '15px'
      },
      tanzakuModal: {
        num: 1
      },
      keyword: ''
    }
  },
  mounted () {
    $(this.$refs.table).floatThead({
      top: $('nav.navbar').height() + 12,
      zIndex: 10
    })
    this.setDefault()
  },
  methods: {
    setDefault () {
      this.updateDateFrom(moment().format('YYYY/MM/DD'))
      this.updateDateTo(moment().format('YYYY/MM/DD'))
      this.updateVendorCd('')
      this.updateHacchuNo('')
      this.setRows([])
    },
    async load (params = null) {
      if (!params) {
        params = {
          center_id: this.user.center_id,
          location_cd: this.user.location_cd,
          nyuka_yotei_date_from: this.date_from,
          nyuka_yotei_date_to: this.date_to,
          vendor_cd: this.vendor_cd,
          q: this.keyword.trim()
        }
      }

      try {
        const { rows } = await fetch('nyuka/kenpin-detail-index', {
          data: params
        })
        this.setRows(this.makeNyukaRows(rows).sort((a, b) => a.nyukazumi_flg - b.nyukazumi_flg))
        this.$nextTick(() => {
          $(this.$refs.table).trigger('reflow')
        })
      } catch (error) {
        this.$showError(error.message)
      }
      // .then(
      //   res => {
      //     // this.rows = this.makeNyukaRows(res.rows)
      //     this.setRows(this.makeNyukaRows(res.rows))
      //     this.$nextTick(() => {
      //       $(this.$refs.table).trigger('reflow')
      //     })
      //   },
      //   err => { this.$showError(err.message) }
      // )
    },
    makeNyukaRows (yoteiRows) {
      yoteiRows.forEach(yRow => {
        // まだレコードが生成されていない
        if (!yRow.nyuka_rows || !yRow.nyuka_rows.length) {
          yRow.nyuka_rows = [this.createNewNyukaRow(yRow)]
        } else {
          yRow.nyuka_rows.forEach(nRow => {
            if (nRow.tanzaku_num === null) nRow.tanzaku_num = ''
            nRow.genryo_flg = yRow.genryo_flg
            nRow.note = yRow.note
            if (!nRow.checked_flg) {
              // 入荷レコードの生成後に入荷予定ReFaxで商品CD、産地、入数が変更されている可能性があるので
              nRow.product_cd = yRow.product_cd
              nRow.irisuu = yRow.irisuu
              nRow.org_irisuu = yRow.irisuu
              nRow.origin_id = yRow.origin_id
              nRow.org_origin_id = yRow.origin_id
              nRow.quantity = yRow.quantity
            }
          })
        }
        yRow.nyukazumi_flg = yRow.nyuka_rows.some(nRow => nRow.checked_flg) ? 1 : 0
      })

      return yoteiRows
    },
    createNewNyukaRow (yoteiRow) {
      return {
        id: null,
        nyuka_date: null,
        vendor_cd: yoteiRow.vendor_cd,
        hacchu_date: yoteiRow.hacchu_date,
        seq_no: yoteiRow.seq_no,
        hacchu_no: yoteiRow.hacchu_no,
        row_no: yoteiRow.row_no,
        center_id: yoteiRow.center_id,
        location_cd: yoteiRow.location_cd,
        product_cd: yoteiRow.product_cd,
        origin_id: yoteiRow.origin_id,
        org_origin_id: yoteiRow.origin_id,
        irisuu: yoteiRow.irisuu,
        org_irisuu: yoteiRow.irisuu,
        genryo_flg: yoteiRow.genryo_flg,
        binshitei_flg: yoteiRow.binshitei_flg,
        quantity: yoteiRow.quantity,
        note: yoteiRow.note || '',
        tanzaku_num: 1,
        nyuka_yotei_row_id: yoteiRow.id,
        checked_flg: false
      }
    },
    toggleCheck (row, yRow) {
      row.checked_flg = !row.checked_flg
      if (row.checked_flg) {
        row.nyuka_date = yRow.nyuka_yotei_date
      } else {
        row.nyuka_date = null
      }
    },

    save () {
      const nyukaRows = []
      // const today = moment(new Date()).format('YYYY-MM-DD')
      this.rows.forEach(r => {
        r.nyuka_rows.forEach(nRow => {
          const row = Object.assign({}, nRow)
          row.org_origin_id = nRow.org_origin_id || 0
          row.origin_id = nRow.origin_id || 0
          // if (row.checked_flg && !row.nyuka_date) {
          //   // 2023-05-09 入荷日は入荷予定日と同じに変更
          //   // row.nyuka_date = today
          //   row.nyuka_date = r.nyuka_yotei_date
          // } else if (!row.checked_flg && row.nyuka_date) {
          //   row.nyuka_date = null
          // }

          // 2023-06-24 入荷予定レコードが分納で行追加されたものの場合、入荷予定データを仕込んでおく
          if (!r.id) {
            row.nyuka_yotei_row = r
            row.nyuka_yotei_row.quantity = row.quantity
          }
          nyukaRows.push(row)
        })
      })

      const printerId = this.$store.state.printer ? this.$store.state.printer.id : null

      // fetch('nyuka/kenpin-save', { method: 'POST', data: nyukaRows })
      fetch('nyuka/kenpin-save2', { method: 'POST', data: { nyuka_rows: nyukaRows, printer_id: printerId } })
        .then(
          res => {
            if (res.result) {
              this.$showMessage('メッセージ', '保存されました')
              this.load()
            }
          },
          err => {
            this.$showError(err.message)
          }
        )
    },
    beforeOpenPrintTanzaku () {
      this.tanzakuModal.num = 1
    },
    openPrintTanzaku (row) {
      this.currentRow = row
      this.$modal.show('modal-tanzaku-print')
    },
    closePrintTanzaku () {
      this.currentRow = null
      this.$modal.hide('modal-tanzaku-print')
    },
    printTanzaku () {
      const tanzakuDataRows = []
      const row = this.currentRow
      const vendor = row.origin_vendor || row.vendor
      for (let i = 0; i < this.tanzakuModal.num; i++) {
        tanzakuDataRows.push([
          moment(row.nyuka_date).format('YYYYMMDD'),
          this.makeBarcode(row),
          // row.vendor.short_name || row.vendor.name,
          vendor.short_name || vendor.name,
          row.product.name,
          row.origin ? row.origin.name : '',
          row.irisuu,
          '',
          ''
        ])
      }

      fetch('tanas/print_tanzaku',
        {
          method: 'post',
          data: {
            center_id: this.user.center_id,
            location_cd: this.user.location_cd,
            print_data: tanzakuDataRows,
            printer_id: this.$store.state.printer ? this.$store.state.printer.id : null
          }
        })
        .then(
          (res) => {
            if (res.result) {
              this.$showToast('短冊印刷が実行されました', 'info')
            }
          },
          (err) => { this.toast(err.message, 'error') }
        )

      this.closePrintTanzaku()
    },
    makeBarcode (row) {
      return moment(row.nyuka_date).format('YYYYMMDD') + row.vendor_cd + row.product_cd +
          ('000' + row.origin_id).slice(-3) + ('000' + row.irisuu).slice(-3)
    },
    search () {
      this.load()
    },
    searchByHacchuNo () {
      setTimeout(() => {
        if (this.hacchu_no.length >= 14) {
          const hacchuNo = this.hacchu_no.replace(/-/g, '').slice(0, 14)
          this.updateHacchuNo(hacchuNo)
          this.load({
            center_id: this.user.center_id,
            location_cd: this.user.location_cd,
            hacchu_no: hacchuNo
          })
        }
      }, 300)
    },
    isMochikaeri (yRow) {
      return !!yRow.hacchu_no.match(/^9999/)
    },
    ...mapMutations('stockInspection', [
      'setRows',
      'updateDateFrom',
      'updateDateTo',
      'updateVendorCd',
      'updateHacchuNo'
    ]),
    insertBunnou (nRow, yRow) {
      const quantity = yRow.quantity - nRow.quantity
      const newNyukaRow = {
        ...nRow,
        ...{
          id: null,
          quantity,
          checked_flg: false,
          nyuka_yotei_row_id: null
        }
      }
      const newYoteiRow = {
        ...yRow,
        ...{
          nyuka_rows: [newNyukaRow],
          id: null,
          quantity,
          syukka_shizi_row_id: null
        },
        isBunnou: true
      }
      const index = this.rows.findIndex(row => row === yRow)
      if (index !== -1) {
        this.rows.splice(index + 1, 0, newYoteiRow)
      }
    },
    removeBunnou (yRow) {
      const index = this.rows.findIndex(row => row === yRow)
      if (index !== -1) {
        this.rows.splice(index, 1)
      }
    }
  },
  filters: {
    hacchu_no_format,
    date_short (value) {
      return moment(new Date(value)).format('YY/MM/DD')
    }
  },
  computed: {
    // center () {
    //   const center = this.centers.find(c => c.id === this.user.center_id)
    //   return center ? center.name : ''
    // },
    // location () {
    //   const location = this.locations.find(l => l.cd === this.user.location_cd)
    //   return location ? location.name : ''
    // },
    currentPrinter () {
      return this.$store.state.printer ? this.$store.state.printer.name : 'デフォルト'
    },
    // myPrinters () {
    //   return this.printers.filter(printer => printer.center_id === this.user.center_id)
    // },
    vendor () {
      const vendorCd = this.hacchu_no.substr(0, 4)
      if (vendorCd === '9999') {
        return '市場持帰'
      } else {
        const vendor = this.vendors.find(v => v.cd === vendorCd)
        return vendor ? vendor.name : 'ベンダー不明'
      }
    },
    ...mapGetters('stockInspection', [
      'date_from',
      'date_to',
      'vendor_cd',
      'hacchu_no',
      // 'keyword',
      'rows'
    ]),
    ...mapGetters(['myLocation']),
    ...mState
  }
}
</script>
