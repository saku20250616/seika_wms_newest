<template>
  <div class="mobile">
    <div class="content-header mb-2">
      <div class="row">
        <div class="col col-sm-12">
          <h3>{{myLocation.name}}検品</h3>
        </div>
      </div>

      <div class="row">
        <div class="col-sm-4">
          <input-date v-model="date" :my-class="'form-control form-control-lg mr-sm-2'" :allow-empty="false"
                      style="max-width:160px"></input-date>
        </div>
        <div class="col-sm-2 offset-sm-6 text-right">
          <button class="btn btn-outline-secondary btn-lg" @click="print" :disabled="rows.length === 0"><i
              class="fa fa-print"></i>伝票印刷
          </button>
        </div>
      </div>
    </div>
    <div class="content body">
      <table id="table1" ref="table" class="table table-sm">
        <thead>
        <tr class="table-info">
          <th>在庫場所</th>
          <th>ベンダー</th>
          <th>商品</th>
          <th>産地</th>
          <th class="text-center">入数</th>
          <th class="text-center">総数</th>
          <th class="text-center" style="width:100px">入荷実績</th>
          <th class="text-center">便</th>
          <th class="text-center">出荷</th>
          <th class="text-center">確定</th>
          <th class="text-center">拾買</th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="(row, index) in rows" :class="{'table-danger': row.checked_flg}" :key="index">
          <td v-text="type(row)"></td>
          <td v-text="row.vendor.name"></td>
          <td>
            <input-product v-if="isNew(row)" v-model="row.product" @input="updateProduct(row, $event)"></input-product>
            <a v-else class="uchiwake-popup-link"
               @click="popupUchiwake(row)">{{ row.product ? row.product.name : '' }}</a>
          </td>
          <td>
            <input-origin v-if="isNew(row)" v-model="row.origin_id" :origin-areas="origins"
                          @input="updateOrigin(row, $event)" position="fixed"></input-origin>
            <span v-else v-text="row.origin ? row.origin.name : ''"></span>
          </td>
          <td class="text-center">
            <input v-if="isNew(row)" type="number" v-model="row.irisuu" class="form-control text-center">
            <span v-else v-text="row.irisuu" class="text-center"></span>
          </td>
          <td class="text-center" v-text="row.total"></td>
          <td class="text-center">
            <input _v-if="isNyukaYotei(row)" type="text" v-model.number="row.quantity" style="width:80px"
                   class="form-control text-center" autocomplete="off" pattern="\d*"
                   :class="{'is-invalid': !isNumber(row.quantity) }" @change="changeQuantity(row)"
                   :disabled="!isEditable">
          </td>
          <td class="text-center bin" v-text="row.delivery_id  ? row.delivery_id + '便' : ''"></td>
          <td class="text-center">
            <span v-text="row.shipping_total"></span>
          </td>
          <td class="text-center">
            <button v-if="isNew(row)" class="btn btn-danger" @click="removeRow(row)">ｷｬﾝｾﾙ</button>
            <button v-else
                    :class="{btn: true, 'btn-secondary': !row.checked_flg, 'btn-success': row.checked_flg}"
                    @click="changeCheckedFlg(row)"
                    v-text="row.checked_flg ? '確認済' : '確&emsp;認'" :disabled="!isEditable"></button>
          </td>
          <td class="text-center">
            <button v-if="isNew(row)" class="btn btn-success" @click="saveNewRow(row)">保存</button>
            <button v-else-if="row.nyuka_yotei_flg" class="btn btn-light" @click="appendNewRow(row)"><i
                class="fa fa-plus"></i></button>
          </td>
        </tr>
        </tbody>
      </table>
    </div>

    <v-dialog></v-dialog>

    <modal name="popup-uchiwake" width="540" height="auto" :scrollable="true"
           @before-open="beforeOpenUchiwake"
           @before-close="beforeCloseUchiwake">
      <div class="table-wrapper" style="position:relative;margin:10px">

        <div class="table-header" _style="position:absolute;height:100px;width:100%">
          <div class="row">
            <div class="col-10">
              <h2 style="margin:5px 0">内訳</h2>
            </div>
            <div class="col-2 text-right">
              <a href="javascript:void(0)"
                 @click="$modal.hide('popup-uchiwake')"><i class="fa fa-times fa-2x text-blue"></i></a>

            </div>
          </div>

          <div class="box-border">

          </div>
          <div style="overflow-y:scroll">
            <table class="table table-bordered table-condensed"
                   style="table-layout:fixed;margin-bottom:0;width:100%">
              <thead>
              <tr class="info">
                <th>等級</th>
                <th>サイズ</th>
                <th>数量</th>
              </tr>
              </thead>
            </table>
          </div>
        </div>

        <div class="table-body" style="height:375px;overflow-y:scroll">
          <form style="margin:0;padding:0">
            <table class="table table-bordered table-condensed" style="table-layout:fixed">
              <tbody>
              <tr class="my-row" v-for="(uchiwake_row, index) in uchiwakeRows" :key="index">
                <td v-text="uchiwake_row.grade"></td>
                <td v-text="uchiwake_row.size"></td>
                <td v-text="uchiwake_row.quantity"></td>
              </tr>
              </tbody>
            </table>
          </form>
        </div>
      </div>
    </modal>
  </div>
</template>

<style>
/*.mobile .table {*/
/*    font-size: 18px;*/
/*}*/

.form-group-lg .control-label {
  font-size: 18px;
}

.form-group-lg span {
  font-size: 18px;
}

.v--modal-overlay {
  z-index: 1031;
}

.v--modal-box .header {
  border-bottom: 1px solid #ccc;
  background-color: #0088ff;
}

.v--modal-box .header h2 {
  margin: 0;
  font-size: 18px;
  padding: 10px;
  color: white;
  font-weight: bold;
}

.w100 {
  width: 100%;
}

input[type=number].form-control {
  width: 90px;
  display: inline-block;
  text-align: center;
}

/*.input-number {*/
/*  -webkit-appearance: none;*/
/*  !*border: 1px solid #ebebeb;*!*/
/*  float: left;*/
/*  font-size: 18px;*/
/*  height: 40px;*/
/*  margin: 0;*/
/*  outline: none;*/
/*  text-align: center;*/
/*  width: calc(-80px + 100%);*/
/*  padding: 0;*/
/*}*/

input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

/*.input-number-btn {*/
/*  -webkit-appearance: none;*/
/*  transition: background .5s ease;*/
/*  !*background: #387e90;*!*/
/*  border: 0;*/
/*  color: #fff;*/
/*  cursor: pointer;*/
/*  float: left;*/
/*  font-size: 20px;*/
/*  height: 40px;*/
/*  margin: 0;*/
/*  outline: none;*/
/*  width: 40px;*/
/*  padding: 0;*/
/*}*/

.table td,
.table th {
  vertical-align: middle;
}

.well {
  background-color: #eee;
}

.table-lg tr td {
  font-size: 20px;
}

.hacchu-no {
  background-color: transparent;
}

.hacchu-no:focus {
  background-color: lightgreen;
}

.uchiwake-popup-link {
  color: darkblue;
}

#table1 .form-control[readonly] {
  background-color: white !important;
}

td.bin {
  white-space: nowrap;
}
</style>

<script>
import { mapState, mapGetters } from 'vuex'
import { Bus } from '@/lib/Bus'
// import fetch from '../../../lib/fetch'
// import moment from 'moment'
// import InputNumber from '@/components/InputNumber'
import { uniqueStr } from '@/lib/utils'

// moment.locale('ja')

let words = ''
const LimitHour = 18

const scancode = function (e) {
  if (e.charCode === 13) {
    const code = words.substr(0, 14)
    words = ''
    Bus.$emit('scan-barcode', code)
  } else {
    words += String.fromCharCode(e.charCode)
  }
}

export default {
  name: 'Inspection2',
  data () {
    return {
      hacchu_no: '',
      barcode: '',
      date: moment(new Date()).format('YYYY/MM/DD'),
      currentRow: {
        product: { name: '' },
        origin: { name: '' },
        irisuu: '',
        total: ''
      },
      quantity: 0,
      rows: [],
      uchiwakeRows: [],
      showKeyboard: true
    }
  },
  created () {
    Bus.$on('scan-barcode', (code) => {
      if (code.length === 14) {
        this.hacchu_no = code
        this.load()
      } else {
        this.$showToast('無効な値です', 'warning')
        this.hacchu_no = code
        this.hacchu_no = ''
      }
    })
    this.date = moment(new Date()).format('YYYY/MM/DD')
    this.hacchu_no = '9999' + moment(this.date).format('YYYYMMDD') + '01'
    this.load()
  },
  mounted () {
    $(this.$refs.table).floatThead({
      top: $('nav.navbar').height() + 12,
      zIndex: 999
    })
  },
  watch: {
    date: function (newValue) {
      this.hacchu_no = '9999' + moment(newValue).format('YYYYMMDD') + '01'
      this.load()
    }
  },
  methods: {
    scan () {
      const barcode = this.barcode.substr(0, 14)
      if (barcode.length === 14) {
        Bus.$emit('scan-barcode', barcode)
      } else {
        this.$showToast('無効なバーコードです', 'warning')
      }
      this.barcode = ''
    },
    load () {
      fetch('ichiba-kenpin/index', {
        data: {
          center_id: this.center_id,
          location_cd: this.location_cd,
          syukka_date: this.date
        }
      })
        .then(
          res => {
            if (res.rows.length > 0) {
              this.rows = res.rows
              this.rows.forEach(row => {
                row.nyuka_yotei_flg = parseInt(row.nyuka_yotei_flg)
                row.checked_flg = !!row.checked_flg
              })
              this.$nextTick(() => {
                $(this.$refs.table).trigger('reflow')
              })
            } else {
              this.rows = []
              this.$showToast('データが見つかりません', 'danger')
            }
          },
          err => {
            this.$showError(err.message)
          }
        )
    },
    beforeOpen (event) {
      $(document).off('keypress', scancode)
      this.currentRow = event.params.current
      this.quantity = this.currentRow.quantity ? String(this.currentRow.quantity) : ''
    },
    beforeClose (event) {
      $(document).on('keypress', scancode)
    },
    showInputForm (row) {
      if (this.isEditable) {
        this.$modal.show('input-form', { current: row })
      }
    },
    hideInputForm () {
      this.$modal.hide('input-form')
    },
    increment () {
      if (this.quantity < 999) {
        this.quantity = this.quantity + 1
      }
    },
    decrement () {
      if (this.quantity > 0) {
        this.quantity = this.quantity - 1
      }
    },
    changeQuantity (row) {
      if (!this.isNew(row)) {
        this.save(row)
      }
    },
    changeCheckedFlg (row) {
      if (!this.isNew(row)) {
        row.checked_flg = !row.checked_flg
        this.save(row)
      }
    },
    save (row) {
      if (!this.isEditable) {
        this.showError('編集期限を過ぎています')
      }
      this._save(row)
        .then(
          res => {
            if (res.result) {
              this.$toast('保存されました', {
                horizontalPosition: 'center',
                verticalPosition: 'bottom',
                className: ['toast-success'],
                duration: 2000
              })
            } else {
              this.showError('保存処理に失敗しました')
            }
          },
          err => {
            this.showError(err.message)
          }
        )
    },

    saveNewRow (row) {
      if (!this.isEditable) {
        this.showError('編集期限を過ぎています')
      }
      this._save(row)
        .then(
          res => {
            if (res.result) {
              row.new_flg = false
            } else {
              this.showError('保存処理に失敗しました')
            }
          },
          err => {
            this.showError(err.message)
          }
        )
    },

    _save (row) {
      return fetch('ichiba-kenpin/save', { method: 'POST', data: row })
    },

    loadUchiwakeRows (row) {
      const params = {
        center_id: row.center_id,
        location_cd: row.location_cd,
        nyuka_yotei_date: row.nyuka_date,
        product_cd: row.product_cd,
        origin_id: row.origin_id,
        irisuu: row.irisuu

      }
      return fetch('ichiba-kenpin/get-uchiwake', {
        data: params
      })
    },
    popupUchiwake (row) {
      if (this.isNyukaYotei(row)) {
        this.loadUchiwakeRows(row)
          .then(
            res => {
              if (res.rows.length > 0) {
                this.uchiwakeRows = res.rows
                this.$modal.show('popup-uchiwake')
              } else {
                this.$showToast('内訳データはありません', 'info')
              }
            }
          )
      }
    },
    beforeOpenUchiwake () {

    },
    beforeCloseUchiwake () {
      this.uchiwakeRows = []
    },
    isNyukaYotei (row) {
      return !!row.nyuka_yotei_flg
    },
    print () {
      const match = this.hacchu_no.match(/^(\d{4})(\d{8})(\d{2})$/)
      const date = moment(match[2]).format('YYYY-MM-DD')

      fetch('syukka/print4', {
        method: 'post',
        data: {
          center_id: this.center_id,
          location_no: 2,
          syukka_date: date
        }
      })
        .then(
          res => { if (res.result) this.$showToast('持帰り伝票が印刷されました', 'info') },
          err => { this.$showToast(err.message, 'error') }
        )
    },
    noteText (row) {
      const text = []
      if ((row.mochikaeri_yotei_row && row.mochikaeri_yotei_row.binshitei_flg) ||
          (row.nyuka_yotei_row && row.nyuka_yotei_row.binshitei_flg)) {
        text.push('2便')
      }
      if ((row.mochikaeri_yotei_row && row.mochikaeri_yotei_row.genryo_flg) ||
          (row.nyuka_yotei_row && row.nyuka_yotei_row.genryo_flg)) {
        text.push('原料')
      }
      return text.join(' ')
    },
    type (row) {
      if (row.nyuka_yotei_flg) {
        return '予定'
      } else {
        return '在庫'
      }
    },
    // getValue (value) {
    //   console.log(value)
    // },
    // isEditable () {
    //   const now = moment(new Date())
    //   return now.isBefore(this.expireTime)
    // },
    isNumber (numVal) {
      return numVal === null ||
          numVal === '' ||
          Number.isInteger(numVal)
    },
    isNew (row) {
      return !!row.new_flg
    },
    appendNewRow (row) {
      // const staff_id = row.staff_id
      // this.fetchHacchuNo(row)
      //   .then(res => {
      //     if (res.rows.length === 1) {
      //       const newRow = this.createNewRowBy(row)
      //       // newRow.vendor_cd = res.rows[0].vendor_cd
      //       newRow.hacchu_no = res.rows[0].hacchu_no
      //
      //       const index = this.rows.findIndex(r => r === row)
      //       this.rows.splice(index + 1, 0, newRow)
      //     }
      //   })
      const newRow = this.createNewRowBy(row)
      const index = this.rows.findIndex(r => r === row)
      this.rows.splice(index + 1, 0, newRow)
    },
    createNewRowBy (row) {
      return {
        center_id: row.center_id,
        dest_location_cd: row.dest_location_cd,
        irisuu: '',
        location_cd: row.location_cd,
        nyuka_date: row.nyuka_date,
        origin_id: '',
        origin: { name: '' },
        product_cd: '',
        product: { name: '' },
        quantity: '',
        shipping_total: '',
        syukka_date: row.syukka_date,
        total: 0,
        nyuka_yotei_flg: 1,
        checked_flg: false,
        new_flg: true,
        hacchu_no: row.hacchu_no,
        vendor_cd: row.vendor_cd,
        vendor: { name: row.vendor.name },
        staff_id: row.staff_id,
        _key: uniqueStr()
      }
    },
    fetchHacchuNo (row) {
      // 商品CD,産地,入数,入荷予定日を基に発注NO、ベンダーCDの情報を取得する
      return fetch('ichiba-kenpin/get-nyuka-yotei', {
        data: {
          center_id: row.center_id,
          location_cd: row.location_cd,
          nyuka_yotei_date: row.nyuka_date,
          vendor_cd: row.vendor_cd,
          product_cd: row.product_cd,
          origin_id: row.origin_id,
          irisuu: row.irisuu
        }
      })
    },
    removeRow (row) {
      const index = this.rows.findIndex(r => r === row)
      if (index !== -1) {
        this.rows.splice(index, 1)
      }
    },
    updateProduct (row, product) {
      row.product.name = product.name
      row.product.cd = product.cd
      row.product_cd = product.cd
    },

    updateOrigin (row, originId) {
      row.origin_id = originId
      row.origin.name = this._getOriginName(originId)
    },

    _getOriginName (originId) {
      let targetOrigin = null
      this.origins.forEach(originArea => {
        const origin = originArea.origins.find(origin => origin.id === originId)
        if (origin) {
          targetOrigin = origin
          return false
        }
      })

      return targetOrigin ? targetOrigin.name : ''
    },
    showError (message) {
      this.$modal.show('dialog', {
        title: 'エラー',
        text: message,
        button: [
          { title: '閉じる' }
        ]
      })
    }
  },
  computed: {
    ...mapState(['center_id', 'locatoin_cd', 'locations', 'origins']),
    ...mapGetters(['myLocation']),
    formattedHacchuNo () {
      const match = this.hacchu_no.match(/^(\d{4})(\d{8})(\d{2})$/)
      if (match) {
        return match[1] + '-' + match[2] + '-' + match[3]
      } else {
        return ''
      }
    },
    soukoName () {
      const souko = this.locations.find(location => {
        return location.cd === this.location_cd
      })
      return souko ? souko.name : ''
    },
    isEditable () {
      const now = moment(new Date())
      return now.isBefore(this.expireTime)
    },
    expireTime () {
      return moment(this.date).hours(LimitHour).minute(0)
    }
  }
}
</script>
