<template>
  <transition name="fade">
    <div v-if="show">
      <content-header>
        <div class="pull-right form-inline">
          〇表印刷先:
          <select class="form-control" v-model="printer_id">
            <option :value="null">デフォルト</option>
            <option v-for="printer in myPrinters" :key="printer.id" v-text="printer.name" :value="printer.id"></option>
          </select>
        </div>
        <h1 style="margin:0;font-size:24px">センター集品表/〇表印刷</h1>
      </content-header>

      <content-body style="position:relative">
        <content-box>
          <div slot="header">
            <form class="form-inline" style="margin-bottom:10px" @submit.prevent>
<!--              <div class="form-group">-->
<!--                <select class="form-control" v-model="search.center_id">-->
<!--                  <option v-for="center in centers" :value="center.id" v-text="center.name" :key="center.id"></option>-->
<!--                </select>-->
<!--              </div>-->

              <div class="form-group">
                <input-date v-model="search.syukka_date" :icon="true" :allow-empty="false"
                            _maxDate="maxDate"></input-date>
              </div>

              <div class="form-group">
                <select class="form-control" v-model="search.location_cd">
                  <option value="">出庫元</option>
                  <option v-for="souko in soukos" :value="souko.cd" v-text="souko.name" :key="souko.cd"></option>
                </select>
              </div>

              <div class="form-group">
                <select class="form-control" v-model="search.type">
                  <option value="">在庫区分</option>
                  <option :value="1">前日在庫</option>
                  <option :value="2">入荷予定</option>
                </select>
              </div>

              <div class="form-group">
                <select class="form-control" v-model.number="search.delivery_id">
                  <option value="">出荷便</option>
                  <option v-for="delivery in deliveries" v-text="delivery.name"
                          :value="delivery.id" :key="delivery.id"></option>
                </select>
              </div>

              <div class="form-group hidden-print">
                <button class="btn btn-info" @click="$modal.show('import-form')"
                        :disabled="!importFormEnable">
                  早朝データ取込
                </button>
              </div>

              <div class="form-group hidden-print" style="float:right">
                <button class="btn btn-default" style="margin-right:15px"
                        @click="printFuriwake">出荷印刷
                </button>
                <button class="btn btn-default" style="margin-right:15px" :disabled="!isPrintable"
                        @click="print1">〇表印刷
                </button>
                <!--                <button class="btn btn-default" style="margin-right:15px" :disabled="hasNewRow"-->
                <!--                        @click="print2">-->
                <!--                  荷出表-->
                <!--                </button>-->
                <form :action="printNidashihyoUrl" method="get" target="_blank"
                      style="padding:0;display:inline-block;margin: 0 15px 0 0;">
                  <input type="hidden" name="center_id" :value="search.center_id">
                  <input type="hidden" name="delivery_id" :value="search.delivery_id">
                  <input type="hidden" name="location_cd" :value="search.location_cd">
                  <input type="hidden" name="staff_id" :value="search.staff_id">
                  <input type="hidden" name="syukka_date" :value="search.syukka_date">
                  <input type="hidden" name="type" :value="search.type">
                  <button class="btn btn-default" :disabled="hasNewRow" type="submit">荷出表</button>
                </form>
                <button class="btn btn-default" style="margin-right:15px" :disabled="hasNewRow"
                        @click="openPrintDialog">集品表(店別)
                </button>
                <button class="btn btn-default" style="margin-right:15px" :disabled="hasNewRow"
                        @click="print5">
                  店別入荷情報
                </button>
                <!--
                <button class="btn btn-default">出荷指示CSV取込</button>
                -->

                <!--<input v-if="enableFile" @change="fileSelected" type="file" name="file" v-show="false" ref="file">-->
                <!--<button class="btn btn-default" @click="upload">出荷指示取込</button>-->
              </div>
            </form>
          </div>

          <form id="myForm" @submit.prevent>
            <scrollable-table-wrapper ref="wrapper">
              <table id="table1" class="table table-condensed" style="margin-bottom:150px">
                <thead>
                <tr class="info">
                  <th style="width:120px">ベンダー名</th>
                  <th class="product">商品名</th>
                  <th style="width:90px">産地</th>
                  <th style="width:50px">入数</th>
                  <th style="width:90px">出庫元</th>
                  <th style="width:80px">出荷便</th>
                  <th style="width:60px">在庫数</th>
                  <th style="width:60px">出荷数</th>

                  <th class="store-quantity" style="width:60px" v-for="store in stores"
                      v-text="store.yokomochi_location_cd ? store.short_name : store.no"
                      :key="store.no"></th>

                  <th class="right hidden-print" style="width:50px;right:110px">振分</th>
                  <th class="right hidden-print" style="width:60px;right:50px">印刷 <input type="checkbox"
                                                                                        class="all_checkbox"
                                                                                        v-model="all_check_flg"></th>
                  <th class="right hidden-print" style="width:50px;left:0">削除</th>
                </tr>
                </thead>

                <tbody>
                <tr v-for="(row, index) in filteredRows"
                    :key="row._key"
                    :class="{
                      'my-row': true,
                      danger: !isNyukazumi(row),
                      mochikaeri: isMochikaeri(row),
                      direct: zaikoKubun(row) === '直送',
                      modified: isModified(row),
                      'line-break': index > 0 && index % 25 === 0,
                      'delete-row': row === deleteRow
                    }">
                  <td v-text="row.vendor.name"></td>
                  <td class="product" v-text="row.product ? row.product.name : ''"
                      :title="row.product ? row.product.name : ''"></td>
                  <td v-if="row.hacchu_no" v-text="row.origin ? row.origin.name : ''" class="text-center"></td>
                  <td v-else>
                    <!--
                    <input-origin v-model="row.input_origin_id" :origin-areas="origins"
                                  position="fixed" @input="dirty(row)"></input-origin>
                                  -->

                    <input readonly
                           class="form-control"
                           :value="originsName(row)" @focus="openOriginsModal(row)">
                  </td>
                  <td v-if="row.hacchu_no" class="text-center" v-text="row.irisuu"></td>
                  <td v-else><input type="number" v-model.number="row.input_irisuu"
                                    class="form-control" @change="dirty(row)"></td>
                  <td class="text-center" v-text="row.from_location.name"></td>
                  <td>
                    <div class="form-group">
                      <select v-model.number="row.delivery_id" class="form-control print-center"
                              @keydown.enter="focusNext($event)" :disabled="readonly"
                              @change="dirty(row)">
                        <option v-for="delivery in deliveries" :value="delivery.id"
                                v-text="delivery.name" :key="delivery.id"></option>
                        <option value="0">中止</option>
                      </select>
                    </div>
                  </td>

                  <td class="text-center" v-text="row._stock"></td>
                  <td class="text-center" v-text="storeTotal(row)"
                      :class="{'text-danger': storeTotal(row) > row._stock }"></td>

                  <td class="store-quantity" v-for="store  in stores" :key="store.no" style="width:60px">
                    <div class="form-group">
                      <input type="number"
                             class="form-control"
                             min="0"
                             v-model="row.allocationsHash[store.cd].quantity"
                             @keydown.enter="focusNext($event)"
                             :readonly="readonly"
                             @change="dirty(row)">
                    </div>
                  </td>

                  <td class="text-center right hidden-print" style="width:50px;right:110px">
                    <a href="#" class="btn" @click="allocationsEdit(row)"><i class="fa fa-edit"></i></a>
                  </td>
                  <td class="text-center right hidden-print" :class="{printed: row.print_flg }"
                      style="width:60px;right:50px">
                    <div class="form-group">
                      <input type="checkbox" class="large" v-model="row.print_check"
                             @change="dirty(row)"
                             @keydown.enter="focusNext($event)">
                    </div>
                  </td>
                  <td class="text-center right hidden-print" style="width:50px;right:0">
                    <a href="javascript:void(0)" class="btn btn-link" @click="showDeleteModal(row)">
                      <i class="fa fa-trash-o text-red"/>
                    </a>
                  </td>
                </tr>
                </tbody>
              </table>
            </scrollable-table-wrapper>
          </form>
        </content-box>
      </content-body>

      <content-footer class="hidden-print">
        <div class="buttons">
          <button class="btn btn-success"
                  @click="showZaikoSearchModal"
                  :disabled="readonly">商品追加
          </button>
          <button class="btn btn-primary"
                  @click="save"
                  :disabled="readonly">更新処理
          </button>
        </div>
      </content-footer>

      <!--      <modal v-if="modal.show" @close="modal.show = false" :mode="modal.mode" :callback="modal.callback">-->
      <!--        <h3 slot="header" v-html="modal.title"></h3>-->
      <!--        <p slot="body" v-html="modal.body"></p>-->
      <!--      </modal>-->

      <!-- 集品表（店別）の印刷ダイアログ -->
      <modal name="print-dialog" width="540" height="300" @before-open="beforeOpenPrintDialog">
        <div class="box box-info" style="margin:0">
          <div class="box-header with-border">
            <h3 class="box-title">集品表印刷</h3>
          </div>
          <form class="form" @submit.prevent>
            <div class="box-body" style="padding:10px;height:174px">
              <p>印刷対象の店舗NO範囲を指定してください</p>
              <div class="form-group">
                <div class="form-inline">
                  <label>店舗NO</label>
                  <select class="form-control" v-model="store_no_from">
                    <option v-for="store in stores" :value="store.no" :key="store.no">
                      {{ store.yokomochi_location_cd ? store.short_name : store.no }}
                    </option>
                  </select>
                  <span>～</span>
                  <select class="form-control" v-model="store_no_to">
                    <option v-for="store in stores" :value="store.no" :key="store.no">
                      {{ store.yokomochi_location_cd ? store.short_name : store.no }}
                    </option>
                  </select>
                </div>
              </div>
            </div>
            <div class="box-footer">
              <div class="text-right">
                <button class="btn btn-default" @click="closePrintDialog">キャンセル</button>
                <button class="btn btn-primary" @click="print3">印&emsp;刷</button>
              </div>
            </div>
          </form>
        </div>
      </modal>

      <modal name="allocations-edit" :draggable="true" height="auto" @before-close="target=null">
        <div class="box">
          <div class="box-header with-border">
            <h3 class="box-title">振分設定</h3>
          </div>
          <div class="box-body">
            <table v-if="target" class="maruhyou table table-bordered table-condensed">
              <tbody v-for="(cols, index) in dividedLocations" :key="index">
                <tr class="info">
                  <th class="no text-center" v-for="location in cols" :key="location.cd">
                    <span>{{ location.yokomochi_location_cd ? location.short_name : location.no }}</span>
                  </th>
                </tr>
                <tr class="my-row">
                  <td v-for="location in cols" :key="location.cd"
                      :class="{disabled:target.from_location_cd === location.yokomochi_location_cd}">
                    <div class="form-group">
                      <input type="number"
                             v-model.number="target.allocationsHash[location.cd].quantity"
                             @change="updateQuantity(target)"
                             class="form-control input-lg text-center text-bold"
                             :disabled="target.from_location_cd === location.yokomochi_location_cd"
                      >
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="box-footer text-right">
            <button class="btn btn-default" @click="closeModal">閉じる</button>
          </div>
        </div>
      </modal>

      <modal name="import-form" height="350" @before-open="importFormBeforeOpen" :clickToClose="false">
        <div class="box">
          <div class="box-header with-border">
            <h3 class="box-title">早朝データ取込</h3>
          </div>
          <div class="box-body" style="min-height:250px">
            <h4>{{ importFormMessage }}</h4>
            <div class="row">
              <div class="col-sm-offset-1 col-sm-10">
                <table class="table table-bordered table-striped table-">
                  <tbody>
                  <tr>
                    <td>棚卸データ</td>
                    <td v-text="tanaDate"></td>
                  </tr>
                  <tr>
                    <td>振分データ</td>
                    <td v-text="syukkaDate"></td>
                  </tr>
                  <tr>
                    <td>買付データ</td>
                    <td v-text="syukkaDate"></td>
                  </tr>
                  </tbody>
                </table>

                <div style="margin-top:1.5em; font-size:16pt">
                  <span v-html="message"></span>
                </div>

              </div>
            </div>
          </div>
          <div class="box-footer text-right">
            <button class="btn btn-default" @click="$modal.hide('import-form')"
                    v-text="importFormEnable ? 'キャンセル' : '閉じる'"></button>
            <button class="btn btn-primary" @click="importEarlyData" :disabled="!importFormEnable">取込開始
            </button>
          </div>
        </div>
      </modal>

      <origins-modal v-model="originsModalOpened" :origin-areas="origins"
                     :current-origin-id="target ? target.origin_id : null"
                     @select="selectOriginId($event)"></origins-modal>
    </div>
  </transition>
</template>

<style scoped>
#table1 {
  table-layout: fixed;
  border-collapse: separate;
}

#table1 > tbody > tr > td {
  position: sticky;
  background-color: white;
  z-index: 1;
}

#table1 > tbody > tr.danger > td {
  background-color: #f2dede;
}

#table1 thead > tr > th {
  position: sticky;
  top: 0;
  z-index: 3;
  text-align: center;
}

#table1 tr > th:first-child,
#table1 tr > td:first-child {
  width: 120px;
  left: 0px;
}

#table1 tr > th:nth-child(2),
#table1 tr > td:nth-child(2) {
  width: 260px;
  left: 120px;
}

#table1 tr > th:nth-child(3),
#table1 tr > td:nth-child(3) {
  width: 90px;
  left: 380px;
}

#table1 tr > th:nth-child(4),
#table1 tr > td:nth-child(4) {
  width: 50px;
  left: 470px;
}

#table1 tr > th:nth-child(5),
#table1 tr > td:nth-child(5) {
  width: 90px;
  left: 520px;
}

#table1 tr > th:nth-child(6),
#table1 tr > td:nth-child(6) {
  width: 80px;
  left: 610px;
}

#table1 tr > th:nth-child(7),
#table1 tr > td:nth-child(7) {
  width: 60px;
  left: 690px;
}

#table1 tr > th:nth-child(8),
#table1 tr > td:nth-child(8) {
  width: 60px;
  left: 750px;
}

/*#table1 tr > th:nth-child,*/
/*#table1 tr > td:nth-child {*/
/*  width: 50px;*/
/*  padding: 0;*/
/*  left: 0;*/
/*}*/

#table1 thead > tr > th.store-quantity,
#table1 thead > tr > th.right {
  z-index: 2;
}

#table1 > tbody > tr > td.store-quantity {
  position: static;
  z-index: 0;
}

#table1 > tbody > tr > td.right {
  position: sticky;
  z-index: 1;
}

#table1 th, #table1 td {
  border-right: 1px solid #cccccc;
  border-bottom: 1px solid #cccccc;
  -webkit-box-sizing: border-box;
  -moz-box-sizing: border-box;
  box-sizing: border-box;
}

#table1 th.store-quantity:last-child,
#table1 td.store-quantity:last-child {
  border-right: none;
}

#table1 thead > tr > th.right,
#table1 tbody > tr > td.right,
#table1 th:last-child,
#table1 td:last-child {
  border-left: 1px solid #cccccc;
  border-right: none;
}

.table-wrapper .table {
  table-layout: fixed;
}

#table1 tr.warning td {
  background-color: lightyellow
}

#myForm {
  height: 100%;
}

#table1 input[type=number] {
  text-align: center;
}

.buttons {
  text-align: center;
  padding-bottom: 10px;
}

.buttons .btn {
  margin: 0 10px;
  width: 140px;
}

/*
    .table {
        margin-bottom: 0;
    }

    .table-wrapper .table-div {
        height: 100%;
    }

    .table-wrapper .table-right {
    }

    .table-div th {
        text-align: center;
        height: 40px;
    }

    .table-div td.w60 {
        width: 60px;
    }

    .table-div input[type=number] {
        text-align: center;
    }

    .table-div input[type=number]::-webkit-inner-spin-button,
    .table-div input[type=number]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .buttons {
        text-align: center;
        margin-top: 15px;
    }

    .buttons .btn {
        margin: 0 10px;
    }

    .table-wrapper-body .table-div {
        overflow-x: scroll;
        overflow-y: auto;
        -ms-overflow-style: none;
    }

    .custom-scrollbar::-webkit-scrollbar {
        width: 0;
        background: transparent;
    }

    .custom-scrollbar::-webkit-scrollbar:horizontal {
        width: 100%;
        background: transparent;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #CCCCCC;
    }

    .table-wrapper-body .table-div.table-right {
        overflow-y: scroll;
        overflow-x: scroll;
    }

    .table-right::-webkit-scrollbar {
        width: 0;
        backgrond: transparent;
    }

    .table-right::-webkit-scrollbar:vertical {
        width: 12px;
    }

    .table-right::-webkit-scrollbar:horizontal {
        width: 100%;
        background: transparent;
    }

    .table-right::-webkit-scrollbar-thumb {
        background: #CCCCCC;
    }

 */

.table td.text-danger {
  background-color: #f2dede;
}

.table tr.delete-row td {
  color: darkred!important;
  background-color: lightpink!important;
}

input[type="checkbox"].all_checkbox {
  /*-webkit-transform: scale(1.4);*/
  /*-ms-transform: scale(1.4);*/
  transform: scale(1.4);
}

.table tr.mochikaeri td {
  background-color: #d3eecd;
}

.table tr.modified td {
  background-color: lightpink;
}

td.printed {
  background-color: #dbdbdb !important;
}

.my-row .form-control[disabled] {
  background-color: #eee;
}

@media print {
  #table1 {
    margin-bottom: 0 !important;
    font-size: 12px;
    table-layout: auto;
  }

  #table1 th,
  #table1 td {
    padding: 2px !important;
    /*width: auto!important;*/
    position: static !important;
  }

  #table1 tr > th:nth-child(2),
  #table1 tr > td:nth-child(2) {
    width: auto !important;
  }

  #table1 .form-control {
    border: none !important;
    padding: 2px !important;
    font-size: 12px;
    height: auto;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
  }

  #table1 th.store-quantity,
  #table1 td.store-quantity {
    width: auto !important;
    min-width: 2.3em;
    max-width: 34px !important;
  }

  #table1 .store-quantity .form-control {
    text-align: center !important;
  }

  #table1 .print-center {
    text-align: center !important;
  }

  .line-break {
    page-break-before: always !important;
  }
}
</style>

<script>
import loadMasters from '@/lib/loadMasters'
import { Bus } from '@/lib/Bus'
import APP_CONFIG from '@/lib/AppConfig'
import find from 'lodash/find'
import ModalMixin from '@/lib/mixin/ModalMixin'
import chunk from 'lodash/chunk'
import zaikoKubun from '@/lib/filters/zaikoKubun'
import { uniqueStr } from '@/lib/utils'
import { groupBy } from 'lodash'

import OriginsModal from '@/components/OriginsModal'

import BASE_URL from 'BASE_URL'

const spinnerIcon = '<i class="fa fa-spinner fa-spin"></i>'

let resizeHandler

export default {
  name: 'SyuhinhyoMaruhyo',
  components: {
    OriginsModal
  },
  mixins: [ModalMixin],
  props: {
    login_user: Object,
    defaultCenterId: Number
  },
  data () {
    return {
      search: {
        center_id: '',
        syukka_date: moment(new Date()).format('YYYY/MM/DD'),
        staff_id: '',
        delivery_id: '',
        location_cd: '',
        type: ''
      },
      centers: [],
      vendors: [],
      locations: [],
      deliveries: [],
      origins: [],
      staffs: [],
      printers: [],
      rows: [],
      boxStyle: {
        height: 'auto'
      },
      fixedColWidth: '840px',
      maxDate: new Date(),
      enableFile: true,
      store_no_from: '',
      store_no_to: '',
      all_check_flg: false,
      target: null,
      importFormMessage: '',
      importFormEnable: true,
      message: '',
      show: false,
      originsModalOpened: false,
      deleteRow: null,
      printer_id: null
    }
  },
  created () {
    // this.search.center_id = this.login_user.profile.center_id
    this.search.center_id = this.defaultCenterId
    loadMasters()
      .then(data => {
        this.centers = data.centers
        this.vendors = data.vendors
        this.locations = data.locations
        this.deliveries = data.deliveries
        this.origins = data.origins
        this.printers = data.printers
        // this.search.center_id = this.centers[0].id
        this.show = true

        // if (this.myPrinters.length > 0) {
        //   this.printer_id = this.myPrinters[0].id
        // } else {
        //   this.printers.push({
        //     center_id: this.search.center_id,
        //     name: 'デフォルト',
        //     id: null
        //   })
        // }
      })

    Bus.$on('add-products', (products) => {
      products.forEach(p => {
        p.stock_rows.forEach(row => {
          this.addNewRow(row)
        })
      })
    })
  },
  watch: {
    'search.center_id': function () {
      this.load()
    },
    'search.syukka_date': function () {
      this.load()
    },
    // 'search.staff_id': function () {
    //   this.load()
    // },
    'search.delivery_id': function () {
      // this.load()
      this.$refs.wrapper.$refs.wrapper.scrollTop = 0
    },
    'search.location_cd': function () {
      // this.load()
      this.$refs.wrapper.$refs.wrapper.scrollTop = 0
    },
    'search.type': function () {
      this.$refs.wrapper.$refs.wrapper.scrollTop = 0
    },
    all_check_flg: function (newVal) {
      // 一旦全チェックを外す
      if (newVal) {
        this.rows.forEach(row => { row.print_check = false })
      }
      // フィルタがかかってる分だけ変更
      this.filteredRows.forEach(row => {
        row.print_check = newVal
      })
    }
  },
  destroyed () {
    $(window).unbind('resize', resizeHandler)
  },
  filters: {
    date_format: function (value) {
      return moment(value).format('YYYY/MM/DD')
    }
  },
  methods: {
    load () {
      const params = {
        center_id: this.search.center_id,
        syukka_date: this.search.syukka_date
      }
      fetch('syukka/index2', { data: params })
        .then(
          (res) => {
            this.importFormEnable = !res.imported
            this.rows = res.rows.map(row => this.createNewRow(row))
            this.updateStock()
            if (this.$refs.wrapper) {
              this.$refs.wrapper.$refs.wrapper.scrollTop = 0
            }
          },
          (err) => {
            this.rows = []
            this.$showToast(err.message, 'error')
          }
        )
    },
    createNewRow (obj = {}) {
      const row = {
        id: obj.id || null,
        center_id: this.search.center_id,
        syukka_date: this.search.syukka_date,
        product_cd: obj.product_cd || '',
        irisuu: obj.irisuu || '',
        origin_id: obj.origin_id || '',
        _origin_id: obj.origin_id,
        nyuka_date: obj.nyuka_date ? moment(obj.nyuka_date).format('YYYY/MM/DD') : '',
        delivery_id: obj.delivery_id,
        vendor_cd: obj.vendor_cd || '',
        from_location_cd: obj.from_location_cd || obj.location_cd || '',
        total: obj.total || 0,
        product: obj.product || { name: '' },
        vendor: obj.vendor || { name: '' },
        origin: obj.origin || { name: '' },
        stock: obj.stock || 0,
        allocations: obj.allocations || [],
        from_location: obj.from_location || obj.location || { name: '' },
        hacchu_date: obj.hacchu_date || null,
        hacchu_seq_no: obj.hacchu_seq_no || null,
        hacchu_no: obj.hacchu_no || null,
        print_flg: obj.print_flg || false,
        print_check: false,
        modified_flg: obj.modified_flg || 0,
        input_origin_id: obj.origin_id || '',
        input_irisuu: obj.irisuu || '',
        nyuka_yotei_row_id: obj.nyuka_yotei_row_id || null,
        tana_row_id: obj.tana_row_id || null,
        nyuka_yotei_row: obj.nyuka_yotei_row || null,
        mochikaeri_yotei_row_id: obj.mochikaeri_yotei_row_id || null,
        mochikaeri_yotei_row: obj.mochikaeri_yotei_row || null,
        tana_row: obj.tana_row || null,
        dirty_flg: !obj.id,
        _stock: obj.stock || 0,
        _key: uniqueStr(),
        is_furiwake: obj.is_furiwake,
        type: obj.type
      }

      row.allocationsHash = this._createAllocationsHash(row.allocations)

      return row
    },

    _createAllocationsHash (allocations) {
      const ret = {}

      this.availableLocations.forEach(s => {
        const obj = allocations.find(a => a.location_cd === s.cd)

        if (obj) {
          ret[s.cd] = obj
        } else {
          ret[s.cd] = { location_cd: s.cd, quantity: '' }
          allocations.push(ret[s.cd])
        }
      })

      return ret
    },

    addNewRow (obj = {}) {
      // this.rows.push(this.createNewRow(obj));
      this.rows.unshift(this.createNewRow(obj))
    },

    // removeRow (row) {
    //   this.showModal('confirm', '行削除確認', 'この行を削除しますか？', () => {
    //     if (row.id) {
    //       fetch('syukka/delete/' + row.id, { method: 'post' })
    //         .then(
    //           res => {
    //             if (res.result) this._removeRow(row)
    //           },
    //           err => {
    //             // this.showModal('alert', 'エラー', err.message)
    //             this.$showError(err.message)
    //           }
    //         )
    //     } else {
    //       this._removeRow(row)
    //     }
    //   })
    // },
    _removeRow (row) {
      this.rows.some((v, i) => {
        if (v === row) this.rows.splice(i, 1)
      })
    },

    focusNext (e) {
      const curIndex = document.activeElement.tabIndex

      if (curIndex) {
        const a = document.forms.myForm

        for (let i = 0; i < a.elements.length; i++) {
          if ((e.shiftKey && a.elements[i].tabIndex === curIndex - 1) ||
              (!e.shiftKey && a.elements[i].tabIndex === curIndex + 1)) {
            a.elements[i].focus()
          }
        }
      }
    },
    showZaikoSearchModal () {
      Bus.$emit('show-zaiko-search')
    },

    allocation (allocations, locationCd) {
      return find(allocations, obj => obj.location_cd === locationCd)
    },

    total (row) {
      return row.allocations.reduce((prev, current) => {
        return prev + Number(current.quantity || 0)
      }, 0)
    },

    storeTotal (row) {
      let total = 0
      this.stores.forEach(location => {
        if (row.allocationsHash[location.cd]) {
          total += Number(row.allocationsHash[location.cd].quantity || 0)
        }
      })
      return total
    },

    save () {
      // this.rows.forEach(row => {
      //     row.total = this.total(row);
      // });
      const rows = this.rows
        .filter(r => r.dirty_flg)
        .map(obj => {
          const _obj = Object.assign({}, obj)

          if (!_obj.modified_flg) {
            // 産地変更時対応
            if (_obj.origin_id !== _obj.input_origin_id) {
              _obj.orig_oring_id = _obj.origin_id
              _obj.modified_flg = 1
            }
            // 入数変更時対応
            if (_obj.irisuu !== _obj.input_irisuu) {
              _obj.orig_irisuu = _obj.irisuu
              _obj.modified_flg = 1
            }
          }
          _obj.origin_id = _obj.input_origin_id
          _obj.irisuu = _obj.input_irisuu

          delete _obj.input_origin_id
          delete _obj.input_irisuu
          delete _obj.allocationsHash
          _obj.total = this.total(obj)

          return _obj
        })

      fetch('syukka/save', { method: 'POST', data: rows })
        .then(
          () => {
            this.$showToast('保存されました')
            // this.rows = res.rows;
            this.load()
          },
          (err) => {
            this.$showToast(err.message, 'error')
          }
        )
    },
    toast (message, type = 'success') {
      const option = {
        className: ['alert', 'alert-' + type],
        horizontalPosition: 'center'
      }
      this.$toast(message, option)
    },
    printFuriwake () {
      window.print()
    },
    print1 () {
      const ids = this.rows
        .filter(row => row.print_check)
        .map(row => row.id)

      if (ids.length === 0) {
        // this.showModal('error', 'エラー', '印刷対象のレコードにチェックを入れてください');
        this.$showError('印刷対象のレコードにチェックを入れてください')
        return
      }

      fetch('syukka/print1',
        {
          method: 'post',
          data: {
            center_id: this.search.center_id,
            location_cd: this.search.location_cd,
            id: ids,
            printer_id: this.printer_id
          }
        })
        .then(
          (res) => {
            if (res.result) {
              this.rows
                .filter(r => r.print_check)
                .forEach(r => {
                  r.print_flg = true
                  r.print_check = false
                })
              this.$showToast('〇表が印刷されました', 'info')
            } else {
              this.$showError(res.message)
            }
          },
          (err) => { this.$showToast(err.message, 'error') }
        )
    },

    print2 () {
      fetch('syukka/print2',
        {
          method: 'post',
          data: this.search
        })
        .then(
          res => { if (res.result) this.$showToast('個別集品表が印刷されました') },
          err => { this.$showToast(err.message, 'error') }
        )
    },
    openPrintDialog () {
      this.$modal.show('print-dialog')
    },
    closePrintDialog () {
      this.$modal.hide('print-dialog')
    },
    print3 () {
      const params = Object.assign({}, this.search, {
        store_no_from: this.store_no_from,
        store_no_to: this.store_no_to
      })
      fetch('syukka/print3',
        {
          method: 'post',
          data: params
        })
        .then(
          res => { if (res.result) this.$showToast('個別集品表店舗別が印刷されました') },
          err => { this.$showToast(err.message, 'error') }
        )
      this.closePrintDialog()
    },
    print5 () {
      fetch('syukka/print5',
        {
          method: 'post',
          data: this.search
        })
        .then(
          res => { if (res.result) this.$showToast('店別入荷予定表を出力しました') },
          err => { this.$showToast(err.message, 'error') }
        )
    },
    fileSelected (e) {
      e.preventDefault()
      const selectedFile = e.target.files[0]

      if (selectedFile) {
        const formData = new FormData()
        formData.append('csvfile', selectedFile)
        formData.append('center_id', this.search.center_id)

        fetch('syukka/import-from-csv', {
          method: 'post',
          data: formData
        }).then(
          res => {
            if (res.result) {
              this.$showToast('振分データがインポートされました', 'success')
            } else {
              //                                this.toast(res.message, 'error');
              //                                 this.showModal('alert', 'エラー', res.message.replace(/\n/g, '<br>'));
              this.$showError(res.message.replace(/\n/g, '<br>'))
            }
            this.load()
          },
          err => {
            this.$showToast(err.message, 'error')
          }
        )

        this.enableFile = false
      }
    },
    upload () {
      this.enableFile = true

      this.$nextTick(() => {
        const event = document.createEvent('MouseEvent')
        event.initMouseEvent('click', true, true)
        this.$refs.file.dispatchEvent(event)
      })
    },
    beforeOpenPrintDialog () {
      this.store_no_from = this.stores[0].no
      this.store_no_to = this.stores[this.stores.length - 1].no
    },
    isMochikaeri (row) {
      return row.from_location_cd !== this.honbu.cd
    },
    isModified (row) {
      return row.modified_flg ||
          (row.origin_id !== row.input_origin_id) ||
          (row.irisuu !== row.input_irisuu)
    },
    zaikoKubun,
    allocationsEdit (row) {
      this.target = row
      this.$modal.show('allocations-edit')
    },
    closeModal () {
      this.target = null
      this.$modal.hide('allocations-edit')
    },

    _importEarlyData () {
      this.message = spinnerIcon + '商品データのインポート中…'
      Promise.resolve()
        .then(() => {
          return new Promise((resolve/*, reject */) => {
            fetch('data/import-products', {
              method: 'post',
              data: {
                center_id: this.search.center_id
              },
              'loading-message': '取込中…'
            })
              .then(data => {
                if (data.result) {
                  this.message = data.message
                  resolve()
                } else {
                  this.message = data.message
                  // reject()
                }
              })
              .catch(error => {
                // reject()
                this.message = error.message
              })
          })
        })
        .then(() => {
          this.message = spinnerIcon + '棚卸データのインポート中…'
          return new Promise((resolve, reject) => {
            fetch('data/import-tana-rows', {
              method: 'post',
              data: {
                center_id: this.search.center_id,
                tana_date: this.tanaDate
              },
              'loading-message': '取込中…'
            })
              .then(data => {
                this.message = data.message
                resolve()
              })
              .catch(error => {
                this.message = error.message
                reject(error)
              })
          })
        })
        .then(() => {
          this.message = spinnerIcon + '振分データのインポート中…'
          return new Promise((resolve, reject) => {
            fetch('data/import-furiwake-rows', {
              method: 'post',
              data: {
                center_id: this.search.center_id
              },
              'loading-message': '取込中…'
            })
              .then(data => {
                if (data.result !== false) {
                  this.message = data.message
                  resolve(data.result)
                } else {
                  this.message = data.message
                  reject(new Error())
                }
              })
              .catch(error => {
                this.message = error.message
                reject(error)
              })
          })
        })
        .then((idArray) => {
          this.message = spinnerIcon + '出荷指示データ生成中…'
          return new Promise((resolve, reject) => {
            fetch('data/generate-syukka-shizi', {
              method: 'POST',
              data: {
                center_id: this.search.center_id,
                // syukka_date: this.syukka_date,
                furiwake_row_ids: idArray
              },
              'loading-message': '取込中…'
            })
              .then(data => {
                if (data.result) {
                  // his.message = 'データ取込が完了しました'
                  // this.importFormEnable = false;
                  this.message = data.message
                  resolve()
                } else {
                  this.message = data.message
                  reject(new Error())
                }
              })
              .catch(error => {
                this.message = error.message
                reject(error)
              })
          })
        })
        .then(() => {
          this.message = spinnerIcon + '買付指示データのインポート中…'
          return new Promise((resolve, reject) => {
            fetch('data/import-furiwake-rows', {
              method: 'post',
              data: {
                center_id: this.search.center_id,
                keppin_flg: 1
              },
              'loading-message': '取込中…'
            })
              .then(data => {
                if (data.result !== false) {
                  this.message = data.message
                  resolve(data.result)
                } else {
                  this.message = data.message
                  reject(new Error())
                }
              })
              .catch(error => {
                this.message = error.message
                reject(error)
              })
          })
        })
        .then((idArray) => {
          this.message = spinnerIcon + '出荷指示データ生成中…'
          return new Promise((resolve, reject) => {
            fetch('data/generate-syukka-shizi', {
              method: 'POST',
              data: {
                center_id: this.search.center_id,
                furiwake_row_ids: idArray,
                keppin_flg: 1
              },
              'loading-message': '取込中…'
            })
              .then(data => {
                if (data.result) {
                  // his.message = 'データ取込が完了しました'
                  // this.importFormEnable = false;
                  this.message = data.message
                  resolve()
                } else {
                  this.message = data.message
                  reject(new Error())
                }
              })
              .catch(error => {
                this.message = error.message
                reject(error)
              })
          })
        })
        .then(() => {
          fetch('data/save-log', {
            method: 'POST',
            data: {
              center_id: this.search.center_id,
              work_date: this.search.syukka_date,
              process_type: '早朝データ取込'
            }
          })
          this.message = 'データ取込が完了しました'
          this.importFormEnable = false
          this.load()
        })
    },
    async importEarlyData () {
      let response
      try {
        // 商品マスタ取込
        this.message = `${spinnerIcon}商品データのインポート中…`
        await this._importProductsData()

        // 棚卸データ取込
        this.message = `${spinnerIcon}棚卸データのインポート中…`
        await this._importTanaData()

        // 振分データ取込
        this.message = `${spinnerIcon}振分データのインポート中…`
        response = await this._importFuriwakeData()
        // this.message = response.message

        // 振分データから出荷指示データ生成
        this.message = `${spinnerIcon}出荷指示データ生成中…`
        await this._generateSyukkaShiziData(response.result)

        // 買付指示データ取込
        this.message = `${spinnerIcon}買付指示データのインポート中…`
        response = await this._importFuriwakeData(1)
        // this.message = response.message

        // 買付データから出荷指示生成
        this.message = `${spinnerIcon}出荷指示データ生成中`
        await this._generateSyukkaShiziData(response.result)
        // this.message = response.message

        // 発注データ取込
        this.message = `${spinnerIcon}店舗発注データのインポート中`
        await this._importStoreOrdersData()

        await fetch('data/save-log', {
          method: 'POST',
          data: {
            center_id: this.search.center_id,
            work_date: this.search.syukka_date,
            process_type: '早朝データ取込'
          }
        })

        this.message = 'データ取込が完了しました'
        this.importFormEnable = false
        this.load()
      } catch (error) {
        console.log(error)
        this.message = error
      }
    },
    _importProductsData () {
      return fetch('data/import-products', {
        method: 'post',
        data: {
          center_id: this.search.center_id
        },
        'loading-message': '取込中…'
      })
    },
    _importTanaData () {
      return fetch('data/import-tana-rows', {
        method: 'post',
        data: {
          center_id: this.search.center_id,
          tana_date: this.tanaDate
        },
        'loading-message': '取込中…'
      })
    },
    async _importFuriwakeData (keppinFlag = 0) {
      const { result, message } = await fetch('data/import-furiwake-rows', {
        method: 'post',
        data: {
          center_id: this.search.center_id,
          keppin_flg: keppinFlag
        },
        'loading-message': '取込中…'
      })
      return result ? Promise.resolve({ result, message }) : Promise.reject(message)
    },
    async _generateSyukkaShiziData (idArray, keppinFlag = 0) {
      const { result, message } = await fetch('data/generate-syukka-shizi', {
        method: 'POST',
        data: {
          center_id: this.search.center_id,
          furiwake_row_ids: idArray,
          keppin_flg: keppinFlag
        },
        'loading-message': '取込中…'
      })
      return result ? Promise.resolve(message) : Promise.reject(message)
    },
    async _importStoreOrdersData () {
      const { result, message } = await fetch('data/import-store-orders', {
        method: 'post',
        data: {
          center_id: this.search.center_id,
          syukka_date: this.search.syukka_date.replaceAll('/', '-')
        },
        'loading-message': '取込中…'
      })
      return result ? Promise.resolve(message) : Promise.reject(message)
    },
    importFormBeforeOpen () {
      this.importFormMessage = '以下の日付のデータを取り込みます。'
      this.message = ''
    },

    dirty (row) {
      row.dirty_flg = true
    },

    updateQuantity (row) {
      this.dirty(row)
      this.updateStock()
    },

    // scrollToTop () {
    //   this.$refs.scrollBody1.scrollTop = 0
    //   this.$refs.scrollBody2.scrollTop = 0
    //   this.$refs.scrollBody3.scrollTop = 0
    // },

    updateStock () {
      // 入荷予定からの出荷指示分を入荷予定IDでグルーピング
      const rows = groupBy(this.rows, row => {
        return row.tana_row_id !== null ? 'T' + row.tana_row_id : 'N' + row.nyuka_yotei_row_id
      })

      Object.values(rows)
        .forEach(group => {
          group.forEach((row, i) => {
            if (i === 0) {
              if (row.tana_row) {
                row._stock = row.tana_row.quantity
              } else if (row.nyuka_yotei_row) {
                row._stock = row.nyuka_yotei_row.quantity
              } else {
                row._stock = 0
              }
            } else {
              row._stock = group[i - 1]._stock - group[i - 1].total
            }
          })
        })
    },

    originsName (row) {
      for (let i = 0; i < this.origins.length; i++) {
        for (let j = 0; j < this.origins[i].origins.length; j++) {
          if (this.origins[i].origins[j].id === row.origin_id) {
            return this.origins[i].origins[j].name
          }
        }
      }
      return ''
    },
    closeOriginsModal () {
      this.originsModalOpened = false
    },
    openOriginsModal (row) {
      this.target = row
      this.originsModalOpened = true
    },
    selectOriginId (event) {
      if (this.target) {
        this.target.origin_id = event.origin_id
      }
      this.closeOriginsModal()
    },
    isNyukazumi (row) {
      if (row.tana_row_id !== null) {
        return true
      }
      if (this.isMochikaeri(row)) {
        if (row.mochikaeri_yotei_row) {
          return (row.mochikaeri_yotei_row.nyuka_rows &&
              row.mochikaeri_yotei_row.nyuka_rows.length > 0 &&
              row.mochikaeri_yotei_row.nyuka_rows[0].checked_flg)
        }
      } else {
        if (row.nyuka_yotei_row) {
          return (row.nyuka_yotei_row.nyuka_rows &&
              row.nyuka_yotei_row.nyuka_rows.length > 0 &&
              row.nyuka_yotei_row.nyuka_rows[0].checked_flg)
        }
      }
      return false
    },
    async showDeleteModal (deleteRow) {
      this.deleteRow = deleteRow
      try {
        await this.$showConfirm('削除', 'この出荷指示を削除します。よろしいですか？')

        if (deleteRow.id) {
          fetch('syukka/delete/' + deleteRow.id, { method: 'post' })
            .then(
              res => {
                if (res.result) this._removeRow(deleteRow)
              },
              err => {
                this.$showError(err.message)
              }
            )
        }
      } catch (error) {
        if (error.message) {
          this.$showError(error.message)
        }
      } finally {
        this.deleteRow = null
      }
    }
  },
  computed: {
    stores () {
      return this.locations.filter(element => {
        return element.center_id === this.search.center_id &&
            element.type === APP_CONFIG.LOCATION_TYPE.STORE
      })
    },
    soukos () {
      return this.locations.filter(element => {
        return element.center_id === this.search.center_id &&
            element.type === APP_CONFIG.LOCATION_TYPE.SOUKO
      })
    },
    honbu_and_kakoujo () {
      return this.locations.filter((element) => {
        return element.center_id === this.search.center_id &&
            element.type === APP_CONFIG.LOCATION_TYPE.SOUKO &&
            element.no === 1
      })
    },
    availableLocations () {
      return this.stores.concat(this.honbu_and_kakoujo)
    },
    dividedLocations () {
      return chunk(this.stores, 10)
    },
    // sortedRows() {
    //     return this.rows.sort((a, b) => {
    //         return a.delivery_id - b.delivery_id
    //             || Number(a.product_cd) - Number(b.product_cd)
    //             || Number(a.vendor_cd) - Number(b.vendor_cd)
    //             || a.origin_id - b.origin_id
    //             || a.irisuu - b.irisuu
    //             || new Date(a.nyuka_date).getTime() - new Date(b.nyuka_date).getTime()
    //     });
    // },
    readonly () {
      return this.search.syukka_date < moment(new Date()).format('YYYY/MM/DD')
    },
    isPrintable () {
      return !this.hasNewRow && this.hasPrintRow
    },
    hasNewRow () {
      return this.rows.filter(row => !row.id).length > 0
    },
    hasPrintRow () {
      return this.rows.filter(row => row.print_check).length > 0
    },
    honbu () {
      return this.locations.find(element => {
        return element.center_id === this.search.center_id &&
            element.type === APP_CONFIG.LOCATION_TYPE.SOUKO &&
            element.no === 1
      })
    },
    tanaDate () {
      return moment(this.search.syukka_date).add(-1, 'day').format('YYYY/MM/DD')
    },
    syukkaDate () {
      return moment(this.search.syukka_date).format('YYYY/MM/DD')
    },
    filteredRows () {
      let filteredRows = this.rows

      if (this.search.type) {
        filteredRows = filteredRows.filter(row => Number(row.type) === this.search.type)
      }

      if (this.search.location_cd) {
        filteredRows = filteredRows.filter(row => row.from_location_cd === this.search.location_cd)
      }

      if (this.search.delivery_id) {
        filteredRows = filteredRows.filter(row => row.delivery_id === this.search.delivery_id)
      }

      return filteredRows
    },
    printNidashihyoUrl () {
      return BASE_URL + '/print/nidashihyo'
    },
    myPrinters () {
      return this.printers.filter(p => p.center_id === this.search.center_id)
    }
  }
}
</script>
