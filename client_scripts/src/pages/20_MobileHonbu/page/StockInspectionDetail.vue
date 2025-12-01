<template>
  <div class="stock-inspection">
    <div class="content-header mb-3">
      <div class="float-sm-right">
        <router-link :to="{name: 'stock-inspection'}" class="btn btn-outline-secondary">一覧に戻る</router-link>
      </div>
      <h4>入荷検品
        <small>{{ hacchu_no|hacchu_no_format }} {{ vendor }}</small>
      </h4>
    </div>

    <div class="content-body">
      <table ref="table" class="table table-hover table-valign-middle">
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
          <th style="width:80px"></th>
          <th style="width:90px"></th>
        </tr>
        </thead>
        <tbody>
        <template v-for="yRow in rows">
          <template v-for="(nRow, index) in yRow.nyuka_rows">
            <tr class="my-row" :key="index">
              <td>
                <a class="text-blue" v-if="nRow.id && nRow.checked_flg" href="javascript:void(0)"
                   @click="openPrintTanzaku(yRow)">{{ yRow.product.name }}</a>
                <span v-else>{{ yRow.product.name }}</span>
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
                              :my-class="{'form-control': true,  'input-lg':true, 'text-center':true}" min="0"/>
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
                <button :class="[nRow.checked_flg ? 'btn btn-success' : 'btn btn-secondary']"
                        style="width:100%" v-text="nRow.checked_flg ? '入&emsp;荷' : '未入荷'"
                        @click="toggleCheck(nRow)"></button>
              </td>
            </tr>
          </template>
        </template>
        </tbody>
      </table>

      <div class="row mb-3" v-if="rows.length > 0">
        <div class="col-sm-3 offset-sm-3">
          <router-link :to="{name: 'stock-inspection'}" class="btn btn-outline-secondary btn-lg btn-block">キャンセル
          </router-link>
        </div>
        <div class="col-sm-3">
          <button class="btn btn-primary btn-lg btn-block" @click="save">保&emsp;存</button>
        </div>
      </div>
    </div>

    <modal name="modal-tanaku-print" width="600" height="280" @before-open="beforeOpenPrintTanzaku">
      <div class="modal-header">
        <h4>短冊 再印刷</h4>
      </div>
      <div class="modal-body">
        <form class="form">
          <div class="form-group row">
            <label class="col-sm-2 col-form-label col-form-label-lg">印刷数</label>
            <div class="col-sm-2">
              <input-number v-model="tanzakuModal.num" :class-name="'form-control form-control-lg'"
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

<script>
import mState from '../mapState'
import moment from 'moment'
import fetch from '@/lib/fetch'
// eslint-disable-next-line camelcase
import hacchu_no_format from '@/lib/filters/hacchuNoFormat'

export default {
  props: ['hacchu_no'],
  data () {
    return {
      nyuka_yotei_date_from: moment(new Date()).format('YYYY/MM/DD'),
      nyuka_yotei_date_to: moment(new Date()).format('YYYY/MM/DD'),
      // hacchu_no: '',
      vendor_cd: '',
      rows: [],
      currentRow: null,
      position: {
        position: 'fixed',
        bottom: '15px',
        right: '15px'
      },
      tanzakuModal: {
        num: 1
      }
    }
  },
  beforeRouteEnter (to, from, next) {
    next(vm => {
      vm.load()
    })
  },
  mounted () {
    $(this.$refs.table).floatThead({
      top: $('nav.navbar').height() + 12,
      zIndex: 999
    })
  },
  methods: {
    load () {
      fetch('nyuka/kenpin-detail-index', {
        data: {
          center_id: this.user.center_id,
          hacchu_no: this.hacchu_no
        }
      })
        .then(
          res => {
            this.rows = this.makeNyukaRows(res.rows)
            this.$nextTick(() => {
              $(this.$refs.table).trigger('reflow')
            })
          },
          err => { this.$showError(err.message) }
        )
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
          })
        }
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
    toggleCheck (row) {
      row.checked_flg = !row.checked_flg
      //
      // if (row.checked_flg) {
      //     row.nyuka_date = moment(new Date()).format('YYYY/MM/DD')
      // } else {
      //     row.nyuka_date = null;
      // }
    },

    save () {
      const nyukaRows = []
      const today = moment(new Date()).format('YYYY-MM-DD')
      this.rows.forEach(r => {
        r.nyuka_rows.forEach(nRow => {
          const row = Object.assign({}, nRow)
          row.org_origin_id = nRow.org_origin_id || 0
          row.origin_id = nRow.origin_id || 0
          if (row.checked_flg && !row.nyuka_date) {
            row.nyuka_date = today
          } else if (!row.checked_flg && row.nyuka_date) {
            row.nyuka_date = null
          }

          nyukaRows.push(row)
        })
      })

      fetch('nyuka/kenpin-save', { method: 'POST', data: nyukaRows })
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
      this.$modal.show('modal-tanaku-print')
    },
    closePrintTanzaku () {
      this.currentRow = null
      this.$modal.hide('modal-tanaku-print')
    },
    printTanzaku () {
      const tanzakuDataRows = []
      const row = this.currentRow
      for (let i = 0; i < this.tanzakuModal.num; i++) {
        tanzakuDataRows.push([
          moment(row.nyuka_date).format('YYYYMMDD'),
          this.makeBarcode(row),
          row.vendor.short_name || row.vendor.name,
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
            print_data: tanzakuDataRows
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
    }
  },
  filters: {
    hacchu_no_format,
    date_short (value) {
      return moment(value).format('YY/MM/DD')
    }
  },
  computed: {
    center () {
      const center = this.centers.find(c => c.id === this.user.center_id)
      return center ? center.name : ''
    },
    location () {
      const location = this.locations.find(l => l.cd === this.user.location_cd)
      return location ? location.name : ''
    },
    vendor () {
      const vendorCd = this.hacchu_no.substr(0, 4)
      if (vendorCd === '9999') {
        return '市場持帰'
      } else {
        const vendor = this.vendors.find(v => v.cd === vendorCd)
        return vendor ? vendor.name : 'ベンダー不明'
      }
    },
    ...mState
  }
}
</script>
