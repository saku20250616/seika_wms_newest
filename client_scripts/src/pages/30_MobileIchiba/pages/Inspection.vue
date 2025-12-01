<template>
  <div class="mobile">
    <div class="content-header mb-2">
      <div class="row">
        <div class="col col-sm-4">
          <h3>持帰検品</h3>
        </div>
        <div class="col col-sm-8">
          <div class="form-inline float-right">
            <input-date v-model="date" :my-class="'form-control form-control-lg mr-sm-2'" :allow-empty="false"
                        style="max-width:160px"></input-date>
            <input class="form-control form-control-lg hacchu-no" v-model="barcode" @keydown.enter="scan"
                   placeholder="発注NOバーコード">
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-sm-4">
          <span style="font-size:1.4rem;margin-bottom:0;diplay:inline-block">発注NO：{{ formattedHacchuNo }}</span>
        </div>
        <div class="col-sm-2">
          <button class="btn btn-outline-secondary btn-lg" @click="print" :disabled="rows.length === 0"><i
              class="fa fa-print"></i>伝票印刷
          </button>
        </div>
      </div>
    </div>
    <div class="content body">
      <!--<div class="p-2 my-2 rounded well">-->
      <!--</div>-->
      <table class="table">
        <thead>
        <tr class="table-info">
          <th>商品</th>
          <th>産地</th>
          <th>入数</th>
          <th>発注</th>
          <th>数量</th>
          <th></th>
          <th>検品</th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="(row, index) in rows" :class="{'table-danger': row.collect_flg }" :key="index">
          <td><a class="uchiwake-popup-link" href="javascript:void(0)" @click="popupUchiwake(row)">{{
              row.product ? row.product.name :
                  ''
            }}</a></td>
          <td v-text="row.origin ? row.origin.name : ''">xxxx</td>
          <td v-text="row.irisuu"></td>
          <td v-text="row.hacchu_quantity"></td>
          <td v-text="row.collect_flg ? row.quantity : row.total"></td>
          <td v-text="noteText(row)"></td>
          <td>
            <button class="btn btn-lg w100"
                    :class="{'btn-success': row.collect_flg, 'btn-default': !row.collect_flg }"
                    @click="showInputForm(row)" v-text="row.collect_flg ? '検品済' : '未検品'"></button>
          </td>
        </tr>
        </tbody>
      </table>
    </div>

    <modal name="input-form" @before-open="beforeOpen" @before-close="beforeClose" height="480px" pivotY="0.25">
      <div class="modal-header">
        <h5 class="modal-title">検品入力</h5>
        <button type="button" class="close" @click="hideInputForm"><span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form class="form form-horizontal input-form" style="padding: 15px" @submit.prevent>

        <div class="body">

          <table ref="table" class="table table-lg" style="table-layout:fixed">
            <colgroup>
              <col style="width:25%">
              <col style="width:75%">
            </colgroup>
            <tbody>
            <tr>
              <th>商&emsp;品</th>
              <td>{{ currentRow.product ? currentRow.product.name : '' }}</td>
            </tr>
            <tr>
              <th>産&emsp;地</th>
              <td>{{ currentRow.origin ? currentRow.origin.name : '' }}</td>
            </tr>
            <tr>
              <th>入&emsp;数</th>
              <td>{{ currentRow.irisuu }}</td>
            </tr>
            <tr>
              <th>指示数</th>
              <td>{{ currentRow.total }}</td>
            </tr>
            <tr>
              <th>数&emsp;量</th>
              <td>
                <div style="width:180px" class="clearfix">
                  <!--
                                              <button class="btn btn-lg input-number-btn" @click="decrement">－</button>
                                              <input type="number" v-model.number="quantity" class="input-number" style="font-size:20px">
                                              <button class="btn btn-lg input-number-btn" @click="increment">＋</button>
                  -->
                  <input-number :my-class="'form-control form-control-lg'"
                                v-model="quantity"></input-number>
                </div>
              </td>
            </tr>
            </tbody>
          </table>
        </div>
        <div class="row mt-4">
          <div class="col-sm-4 offset-sm-1">
            <button class="btn btn-lg btn-block" @click="save(false)">未検品</button>
          </div>
          <div class="col-sm-4 offset-sm-2">
            <button class="btn btn-lg btn-primary btn-block" @click="save(true)">検品済</button>
          </div>
        </div>
      </form>
    </modal>
    <v-dialog></v-dialog>

    <modal name="popup-uchiwake" width="540" height="500" :scrollable="true"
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
            <!--<p v-if="currentRow" style="font-size:120%">-->
            <!--<span>発注数：</span> <span v-text="currentRow.quantity"></span>-->
            <!--<span>小計：</span> <span v-text="uchiwakeTotal"></span>-->
            <!--<span>残り：</span> <span :class="{ 'text-red': currentRow.quantity !== uchiwakeTotal }" v-text="currentRow.quantity - uchiwakeTotal"></span>-->
            <!--</p>-->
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
.mobile .table {
  font-size: 18px;
}

.form-group-lg .control-label {
  font-size: 18px;
}

.form-group-lg span {
  font-size: 18px;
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

.input-number {
  -webkit-appearance: none;
  /*border: 1px solid #ebebeb;*/
  float: left;
  font-size: 18px;
  height: 40px;
  margin: 0;
  outline: none;
  text-align: center;
  width: calc(-80px + 100%);
  padding: 0;
}

input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

.input-number-btn {
  -webkit-appearance: none;
  transition: background .5s ease;
  /*background: #387e90;*/
  border: 0;
  color: #fff;
  cursor: pointer;
  float: left;
  font-size: 20px;
  height: 40px;
  margin: 0;
  outline: none;
  width: 40px;
  padding: 0;
}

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
</style>

<script>
import { mapState } from 'vuex'
import { Bus } from '@/lib/Bus'
// import fetch from '@/lib/fetch'
// import moment from 'moment'
import InputNumber from '@/components/InputNumber'

// moment.locale('ja')

let words = ''

const scancode = function (e) {
  if (e.charCode === 13) {
    const code = words.substr(0, 14)
    words = ''

    //            if (code.length === 14) {
    Bus.$emit('scan-barcode', code)
    //            } else {
    //                this.hacchu_no = '';
    //            }
  } else {
    words += String.fromCharCode(e.charCode)
  }
}

export default {
  name: 'Inspection',
  // props: ['center_id', 'location_cd', 'locations'],
  components: {
    InputNumber
  },
  // beforeRouteEnter(to, from, next) {
  //     next(vm => {
  //         $(document).on('keypress', scancode);
  //     });
  // },
  // beforeRouteUpdate(to, from, next) {
  //     $(document).on('keypress', scancode);
  //     if (this.hacchu_no) {
  //         this.load();
  //     }
  //     next();
  // },
  // beforeRouteLeave(to, from, next) {
  //     $(document).off('keypress', scancode);
  //     next();
  // },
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
      uchiwakeRows: []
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
      fetch('ichiba/mochikaeri-index', {
        data: {
          center_id: this.center_id,
          location_cd: this.location_cd,
          mochikaeri_hacchu_no: this.hacchu_no
        }
      })
        .then(
          res => {
            if (res.rows.length > 0) {
              this.rows = res.rows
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

      if (!this.currentRow.collect_flg) {
        this.quantity = String(this.currentRow.total)
      } else {
        this.quantity = String(this.currentRow.quantity)
      }
    },
    beforeClose (event) {
      $(document).on('keypress', scancode)
    },
    showInputForm (row) {
      this.$modal.show('input-form', { current: row })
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
    save (collectFlg) {
      const row = Object.assign({}, this.currentRow)

      row.quantity = this.quantity
      row.collect_flg = collectFlg ? 1 : 0

      this.hideInputForm()

      fetch('syukka/collect-save2', { method: 'POST', data: row })
        .then(
          res => {
            if (res.result) {
              Object.assign(this.currentRow, res.row)
            } else {
              row.collect_flg = res.row.collect_flg

              this.$modal.show('dialog', {
                title: 'エラー',
                text: '保存処理に失敗しました',
                button: [
                  { title: '閉じる' }
                ]
              })
            }
          },
          err => {
            //                            this.showModal('alert', 'エラー', err.message);
            this.$modal.show('dialog', {
              title: 'エラー',
              text: err.message,
              button: [
                { title: '閉じる' }
              ]
            })
          }
        )
    },
    loadUchiwakeRows (row) {
      return new Promise((resolve, reject) => {
        fetch('nyuka-yotei/row/' + row.nyuka_yotei_row_id, {
          // data: {
          //     // vendor_cd: row.vendor_cd,
          //     // product_cd: row.product_cd,
          //     // origin_id: row.origin_id,
          //     // irisuu: row.irisuu,
          //     // nyuka_yotei_date: row.nyuka_date,
          // }
        })
          .then(
            res => {
              // if (res.rows.length > 0 && res.rows[0].nyuka_yotei_uchiwake_rows) {
              //     resolve(res.rows[0].nyuka_yotei_uchiwake_rows)
              // } else {
              //     reject()
              // }
              if (res.row) {
                resolve(res.row.nyuka_yotei_uchiwake_rows)
              } else {
                reject(res.row)
              }
            },
            err => {
              reject(err)
            }
          )
      })
    },
    popupUchiwake (row) {
      if (row.nyuka_yotei_row_id) {
        this.loadUchiwakeRows(row)
          .then(
            rows => {
              this.uchiwakeRows = rows
              this.$modal.show('popup-uchiwake')
            }
          )
          .catch(
            () => {
              this.$showToast('内訳データはありません', 'info')
            }
          )
      }
    },
    beforeOpenUchiwake () {

    },
    beforeCloseUchiwake () {
      this.uchiwakeRows = []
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
    }
  },
  computed: {
    ...mapState(['center_id', 'location_cd', 'locations']),
    formattedHacchuNo () {
      //                if (this.hacchu_no) {
      const match = this.hacchu_no.match(/^(\d{4})(\d{8})(\d{2})$/)
      if (match) {
        return match[1] + '-' + match[2] + '-' + match[3]
      } else {
        //                        return this.hacchu_no;
        return ''
      }
      //                } else {
      //                    return '';
      //                }
    },
    soukoName () {
      const souko = this.locations.find(location => {
        return location.cd === this.location_cd
      })
      return souko ? souko.name : ''
    }
  }
}
</script>
