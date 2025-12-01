<template>
  <transition name="fade">
    <div v-if="show">
      <content-header>
        <div class="pull-right">
          <a class="btn btn-default" @click="exportData">
            <i class="fa fa-download"></i>ダウンロード
          </a>
          <a class="btn btn-default" @click="toggleImportForm">
            <i class="fa fa-plus"></i>インポート
          </a>
        </div>

        <h1>
          旧バイヤー出荷指示
        </h1>

        <div id="importForm" class="form-inline well well-sm collapse" style="margin:10px 0 0 0">
          <label class="label-control">インポートファイル</label>
          <div class="form-group">
            <input v-if="enableFile" type="file" @change="fileSelected"/>
          </div>
          <div class="form-group">
            <input type="button" class="btn btn-primary" value="インポート実行" @click="importData"/>
          </div>
        </div>
      </content-header>

      <content-body style="position:relative">
        <content-box>
          <div slot="header">
            <form class="form-inline" @submit.prevent>
              <div class="form-group">
                <input-date
                    v-model="search.syukka_date"
                    :icon="true"
                    :allow-empty="false"
                    :my-style="{width:'160px'}"
                ></input-date>
              </div>
              <div class="form-group">
                <select class="form-control" v-model="search.location_cd" title="倉庫">
                  <option value>{{centerName}}</option>
                  <option
                      v-for="location in soukos"
                      :value="location.cd"
                      :key="location.cd"
                      v-text="location.name"
                  ></option>
                </select>
              </div>
              <div class="form-group">
                <select class="form-control" v-model="search.vendor_cd" title="ベンダー">
                  <option value>ベンダー</option>
                  <option
                      v-for="vendor in vendors"
                      :value="vendor.cd"
                      v-text="vendor.name"
                      :key="vendor.cd"
                  ></option>
                </select>
              </div>
              <div class="form-group">
                <select class="form-control" v-model="search.delivery_id" title="便">
                  <option value>便</option>
                  <option
                      v-for="delivery in deliveries"
                      :value="delivery.id"
                      :key="delivery.id"
                  >{{ delivery.name }}
                  </option>
                </select>
              </div>
              <div class="form-group">
                <select class="form-control" v-model="search.shohin_jokyo">
                  <option :value="null">全商品</option>
                  <option :value="1">入荷予定</option>
                  <option :value="2">入荷済</option>
                  <option :value="3">出荷指示</option>
                </select>
              </div>
              <div class="form-group">
                <select class="form-control" v-model="search.staff_id" title="担当者">
                  <option value>担当者</option>
                  <option v-for="staff in staffs" :value="staff.id" :key="staff.id">{{ staff.name }}</option>
                </select>
              </div>
              <div class="form-group">
                <input
                    type="text"
                    class="form-control"
                    :value="search.keyword"
                    placeholder="商品名で絞込み"
                    @input="inputKeyword($event.target.value)"
                />
              </div>
              <div class="form-group">
                <button
                    class="btn btn-default"
                    :class="{active: search.misyukka_only}"
                    @click="search.misyukka_only = !search.misyukka_only"
                >買付指示商品未出荷分
                </button>
              </div>
            </form>
          </div>

          <form id="myForm" @submit.prevent style="height:100%">
            <scrollable-table-wrapper>
              <table id="table1" class="table table-condensed" style="margin-bottom:150px">
                <thead>
                <tr class="info">
                  <th class="left text-center">発注NO</th>
                  <th class="left text-center">商品名</th>
                  <th class="left text-center">産地</th>
                  <th class="left text-center">入数</th>
                  <th class="left text-center">入荷日</th>
                  <th class="left text-center">ベンダー</th>
                  <th class="left text-center">出庫元</th>
                  <th class="left text-center">出荷便</th>
                  <th class="left text-center">在庫数</th>
                  <th class="left text-center">合計</th>
                  <th
                      class="text-center store-quantity"
                      style="width:60px"
                      v-for="store in stores"
                      v-text="store.yokomochi_location_cd ? store.short_name : store.no"
                      :key="store.no"
                  ></th>
                  <th style="width:50px" class="right text-center">振分</th>
                </tr>
                </thead>

                <tbody v-for="stockRow in filteredRows" :key="stockRow.id">
                  <!-- 欠品行 ここから -->
                  <tr
                      class="my-row keppin-row"
                      v-if="isKeppinRow(stockRow) && search.delivery_id !== 6"
                  >
                    <td class="left"></td>
                    <td class="left" v-text="stockRow.product ? stockRow.product.name : ''"></td>
                    <td class="left" v-text="stockRow.origin ? stockRow.origin.name : ''"></td>
                    <td class="left text-center" v-text="stockRow.irisuu"></td>
                    <td class="left">
                      <span></span>
                    </td>
                    <td class="left">
                      <span></span>
                    </td>
                    <td class="left">
                      <span></span>
                    </td>
                    <td class="left"></td>
                    <td class="left">
                      <span></span>
                    </td>
                    <td class="left text-center">
                      <span v-text="stockRow.shortage_quantity"></span>
                    </td>
                    <td
                        v-for="store in stores"
                        class="text-center store-quantity"
                        :key="store.cd"
                    >
                      <span v-text="stockRowQuantity(stockRow, store.cd)"></span>
                    </td>
                    <td class="right" style="right:0">
                      <span></span>
                    </td>
                  </tr>
                  <!-- 欠品行 ここまで -->
                  <!-- 入荷予定 or 在庫行 ここから-->
                  <tr
                      v-else
                      v-show="!search.delivery_id || row.delivery_id===search.delivery_id"
                      v-for="(row, i) in stockRow.syukka_shizi_rows"
                      :key="row.key"
                      :data-key="row.key"
                      class="my-row"
                      :class="{danger: row.error}"
                  >
                    <td class="left">
                      <button class="btn btn-xs btn-default" @click="addNewProductRow(stockRow, row)">
                        <i class="fa fa-plus"></i>
                      </button>
                      <span
                          :class="{'text-gray': !isFirstRow(i, row)}"
                      >{{ row.hacchu_no|hacchuNoFormat }}</span>
                    </td>
                    <td class="left">
                      <span :class="{'text-gray': !isFirstRow(i, row)}">{{ stockRow.product_name }}</span>
                    </td>
                    <td class="left">
                      <input
                          v-if="isEditableRow(row, i) && isNyukaYotei(row)"
                          type="text"
                          readonly
                          class="form-control"
                          :value="originsName(row)"
                          @focus="openOriginsModal(stockRow, row)"
                      />
                      <span
                          v-else
                          :class="{'text-gray': !isFirstRow(i, row)}"
                      >{{ stockRow.origin_name }}</span>
                    </td>
                    <td class="left text-center">
                      <div v-if="isEditableRow(row, i)" class="form-group">
                        <input
                            type="number"
                            v-model="row.irisuu"
                            class="form-control"
                            @change="updateNyukaYotei(stockRow, row)"
                        />
                      </div>
                      <span v-else :class="{'text-gray': !isFirstRow(i, row)}">{{ stockRow.irisuu }}</span>
                    </td>
                    <td class="left text-center">
                        <span
                            v-text="dateFormatMD(stockRow.nyuka_date)"
                            :class="{'text-gray': !isFirstRow(i, row)}"
                            v-once
                        ></span>
                    </td>
                    <td class="left">
                        <span
                            v-text="stockRow.vendor_name"
                            :class="{'text-gray': !isFirstRow(i, row)}"
                            v-once
                        ></span>
                    </td>
                    <td class="left" v-text="fromLocation(row)"
                        :style="{color: !row.nyukazumi_flg ? 'red' : 'black'}"></td>
                    <td class="left text-center">
                      <div
                          class="form-group"
                          :class="{'has-error': row.total > 0 && (row.delivery_id === '' || row.delivery_id === null)}"
                      >
                        <select
                            v-model="row.delivery_id"
                            class="form-control"
                            @keydown.enter="focusNext($event)"
                            @change="updateDelivery(stockRow, row)"
                        >
                          <option value></option>
                          <option
                              v-for="delivery in deliveries"
                              :value="delivery.id"
                              v-text="delivery.name"
                              :key="delivery.id"
                          ></option>
                          <option value="0">中止</option>
                        </select>
                      </div>
                    </td>
                    <td class="left text-center" :class="{'text-danger': row.total > row.stock }">
                      <div v-if="isEditableRow(row, i)" class="form-group">
                        <input
                            type="number"
                            v-model.number="row.stock"
                            class="form-control"
                            @change="updateNyukaYotei(stockRow, row)"
                        />
                      </div>
                      <span v-else v-text="row.stock"></span>
                    </td>
                    <td
                        v-text="row.total"
                        class="left text-center"
                        :class="{'text-danger': row.total > row.stock }"
                    ></td>
                    <td
                        v-for="store in stores"
                        class="text-center store-quantity"
                        v-text="row.allocationsHash[store.cd] ? row.allocationsHash[store.cd].quantity : ''"
                        :key="store.cd"
                    ></td>
                    <td class="right">
                      <a href="#" class="btn" @click="allocationsEdit(stockRow, row)">
                        <i class="fa fa-edit"></i>
                      </a>
                    </td>
                  </tr>
                  <!-- 入荷予定 or 在庫行 ここまで -->
                </tbody>
              </table>
            </scrollable-table-wrapper>
          </form>
        </content-box>
      </content-body>

      <content-footer></content-footer>

      <modal
          name="allocations-edit"
          height="auto"
          :draggable="true"
          @before-open="beforeOpenAllocationsEditModal"
          @before-close="beforeCloseAllocationsEditModal"
      >
        <div v-if="target" class="box" style="margin-bottom:0">
          <div class="box-header with-border">
            <div class="col-sm-6">
              <h2 class="box-title">振分設定</h2>
            </div>
            <div class="col-sm-6" style="font-size:14pt">
              <div class="col col-sm-6">
                在庫：
                <span v-text="target.stock"></span>
              </div>
              <div class="col col-sm-6">
                合計：
                <span
                    v-text="target.total"
                    :class="{ 'text-danger': target.stock < target.total }"
                ></span>
              </div>
            </div>
          </div>
          <div class="box-body">
            <table class="maruhyou table table-bordered table-condensed">
              <tbody v-for="(cols, index) in dividedLocations" :key="index">
                <tr class="info">
                  <th
                      v-for="location in cols" :key="location.cd"
                      class="no text-center"
                      :class="{'bg-danger': location.no === 99 || location.no === 100}"
                  >
                    <span>{{ location.yokomochi_location_cd ? location.short_name : location.no }}</span>
                  </th>
                </tr>
                <tr class="info">
                  <th
                      class="text-center"
                      :class="{'bg-danger': location.no === 99 || location.no === 100}"
                      v-for="location in cols"
                      style="padding: 2px 0"
                      :key="location.cd"
                  >
                    <span class="text-danger">{{ furiwakeAllocationNum(location) }}</span>
                  </th>
                </tr>
                <tr class="my-row">
                  <td
                      v-for="location in cols"
                      :class="{disabled:target.from_location_cd === location.yokomochi_location_cd}"
                      :key="location.cd"
                  >
                    <div class="form-group">
                      <input
                          type="number"
                          :value="target.allocationsHash[location.cd].quantity"
                          @input="updateNum(targetStockRow, target, location.cd, $event.target.value)"
                          @change="dirty(target)"
                          class="form-control text-center text-bold"
                          :disabled="target.from_location_cd === location.yokomochi_location_cd"
                      />
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="box-footer">
            <div class="row">
              <div class="col col-sm-2">
                <button class="btn btn-danger" @click="clear">クリア</button>
              </div>
              <div class="col col-sm-4 col-sm-offset-6 text-right">
                <button class="btn btn-default" @click="closeModal">キャンセル</button>
                <button class="btn btn-primary" @click="saveAndCloseModal">保 存</button>
              </div>
            </div>
          </div>
        </div>
      </modal>

      <origins-modal
          v-model="originsModalOpened"
          :origin-areas="origins"
          :current-origin-id="target ? target.origin_id : null"
          @select="selectOriginId($event)"
      ></origins-modal>

      <input-product-suggest-list></input-product-suggest-list>
    </div>
  </transition>
</template>

<style scoped>
#table1 > tbody > tr.danger > td {
  background-color: #f2dede;
}

#table1 tr > th:first-child,
#table1 tr > td:first-child {
  width: 150px;
  left: 0;
}

#table1 tr > th:nth-child(2),
#table1 tr > td:nth-child(2) {
  width: 260px;
  left: 150px;
}

#table1 tr > th:nth-child(3),
#table1 tr > td:nth-child(3) {
  width: 90px;
  left: 410px;
}

#table1 tr > th:nth-child(4),
#table1 tr > td:nth-child(4) {
  width: 50px;
  left: 500px;
}

#table1 tr > th:nth-child(5),
#table1 tr > td:nth-child(5) {
  width: 60px;
  left: 550px;
}

#table1 tr > th:nth-child(6),
#table1 tr > td:nth-child(6) {
  width: 90px;
  left: 610px;
}

#table1 tr > th:nth-child(7),
#table1 tr > td:nth-child(7) {
  width: 100px;
  left: 700px;
}

#table1 tr > th:nth-child(8),
#table1 tr > td:nth-child(8) {
  width: 60px;
  left: 800px;
}

#table1 tr > th:nth-child(9),
#table1 tr > td:nth-child(9) {
  width: 60px;
  left: 860px;
}

#table1 tr > th:nth-child(10),
#table1 tr > td:nth-child(10) {
  width: 60px;
  left: 920px;
}

#table1 th:last-child,
#table1 td:last-child {
  border-left: 1px solid #cccccc;
  border-right: none;
}

#table1 tr.warning td {
  background-color: lightyellow;
}

input[type="number"] {
  text-align: center;
}

.text-danger {
  font-weight: bold !important;
  color: red !important;
}

.text-gray {
  color: lightgray !important;
}

.box-footer .btn-danger {
  margin-right: 2em;
}

tr.keppin-row td {
  color: red;
  height: 42px;
}
.my-row .form-control[disabled] {
  background-color: #eee;
}
table.table.maruhyou {
  table-layout: fixed;
}
table.maruhyou th.bg-danger {
  background-color: #f2dede!important;
}
</style>

<script>
import loadMasters from '@/lib/loadMasters'
import APP_CONFIG from '@/lib/AppConfig'
import find from 'lodash/find'
import ToastMixin from '@/lib/mixin/ToastMixin'
import chunk from 'lodash/chunk'
import { uniqueStr } from '@/lib/utils'
import hacchuNoFormat from '@/lib/filters/hacchuNoFormat'
import debounce from 'lodash.debounce'
import OriginsModal from '@/components/OriginsModal'
import InputProductSuggestList from '@/components/InputProductSuggestList'

function sameProduct (a, b) {
  if (a.origin_id) {
    return a.product_cd === b.product_cd // && a.irisuu === b.irisuu &&
    // a.origin_id === b.origin_id;
  } else {
    return a.product_cd === b.product_cd // && a.irisuu === b.irisuu
  }
}

function hasSyukkaShiziZumi (row) {
  if (!row.syukka_shizi_rows) {
    return false
  }
  return row.syukka_shizi_rows.some((sRow) => {
    const total = sRow.allocations.reduce((carry, item) => {
      if (item.location_cd.substr(0, 1) === '2') {
        return carry + item.quantity
      } else {
        return carry
      }
    }, 0)
    return sRow.delivery_id && total > 0 && !sRow.dirty_flg
  })
}

export default {
  name: 'BuyerSyukkaShizi',
  components: {
    OriginsModal,
    // InputProduct2,
    InputProductSuggestList
  },
  mixins: [ToastMixin],
  props: [
    'staffs',
    'login_user',
    'defaultCenterId'
  ],
  data () {
    return {
      search: {
        center_id: '',
        location_cd: '',
        syukka_date: moment().format('YYYY/MM/DD'),
        vendor_cd: '',
        keyword: '',
        delivery_id: '',
        staff_id: '',
        misyukka_only: false,
        shohin_jokyo: null
      },
      filterKeyword: '',
      rows: [],
      boxStyle: {
        height: 'auto'
      },
      fixedColWidth: '970px',
      maxDate: new Date(),
      target: null,
      targetStockRow: null,
      furiwakeRow: null,
      enableFile: true,
      selectedFile: '',
      toggle: false,
      originsModalOpened: false,
      centers: [],
      vendors: [],
      locations: [],
      deliveries: [],
      origins: [],
      show: false
    }
  },
  created () {
    // this.search.center_id = this.login_user.profile.center_id
    this.search.center_id = this.defaultCenterId
    loadMasters().then((data) => {
      this.centers = data.centers
      this.vendors = data.vendors
      this.origins = data.origins
      this.deliveries = data.deliveries
      this.locations = data.locations
      this.show = true
    })
  },
  watch: {
    'search.center_id': function () {
      this.rows = []
      this.$nextTick(() => {
        this.load()
      })
    },
    'search.syukka_date': function () {
      this.load()
    },
    'search.staff_id': function () {
      this.load()
    }
  },
  filters: {
    date_format: function (value) {
      return moment(value).format('YYYY/MM/DD')
    },
    hacchuNoFormat
  },
  methods: {
    load () {
      fetch('stocks/index4', {
        data: {
          center_id: this.search.center_id,
          syukka_date: this.search.syukka_date,
          staff_id: this.search.staff_id
        }
      }).then((res) => {
        this.rows = res.stocks.map((row) => {
          if (parseInt(row.row_type) === 3) {
            return row
          } else {
            return this.createNewRow(row)
          }
        })
      })
    },
    setRows (rows) {
      this.rows = rows.map((r) => this.createNewRow(r))
    },
    createNewRow (obj = {}) {
      const row = {
        id: obj.id || null,
        center_id: obj.center_id,
        location_cd: obj.location_cd,
        syukka_date: this.search.syukka_date,
        product_cd: obj.product_cd || '',
        product_name: obj.product ? obj.product.name : '',
        irisuu: obj.irisuu || '',
        origin_id: obj.origin_id || 0,
        origin_name: obj.origin ? obj.origin.name : '',
        nyuka_date: obj.nyuka_date
          ? moment(obj.nyuka_date).format('YYYY/MM/DD')
          : '',
        vendor_cd: obj.vendor_cd || '',
        vendor_name: obj.vendor ? obj.vendor.name : '',
        stock: obj.stock || 0,
        staff_id: obj.staff_id,
        // quantity: obj.quantity,
        hacchu_no: obj.hacchu_no || null,
        binshitei_flg: !!obj.binshitei_flg, // 2便指定フラグ
        syukka_shizi_rows: obj.syukka_shizi_rows || [],
        dirty_flg: !obj.id,
        row_type: obj.row_type,
        error: false,
        modified: obj.modified
        // 入荷予定が入荷検品済みかのフラグ
        // nyukazumi_flg: (obj.nyuka_rows && obj.nyuka_rows[0]) ? !!obj.nyuka_rows[0].checked_flg : false
        // key: uniqueStr()
      }

      row.syukka_shizi_rows.forEach((sRow) => {
        sRow.key = uniqueStr()
        sRow.nyukazumi_flg = this.nyukazumiFlag(obj, sRow)
        sRow.allocationsHash = this._createAllocationsHash(sRow.allocations)
        delete sRow.print_flg
      })

      this.updateStock(row)

      return row
    },
    nyukazumiFlag (stockRow, ssRow) {
      if (parseInt(stockRow.row_type) === 1) {
        return true
      } else if (ssRow.mochikaeri_yotei_row && ssRow.mochikaeri_yotei_row.nyuka_rows[0]) {
        return !!ssRow.mochikaeri_yotei_row.nyuka_rows[0].checked_flg
      } else if (stockRow.nyuka_rows && stockRow.nyuka_rows[0]) {
        return !!stockRow.nyuka_rows[0].checked_flg
      }
      return false
    },
    _createAllocationsHash (allocations) {
      const ret = {}

      this.availableLocations.forEach((s) => {
        const obj = allocations.find((a) => a.location_cd === s.cd)

        if (obj) {
          ret[s.cd] = obj
        } else {
          ret[s.cd] = { location_cd: s.cd, quantity: '', disable_flg: 0 }
          allocations.push(ret[s.cd])
        }
      })

      return ret
    },
    addNewSameProductRow (stockRow, ssRow) {
      if (stockRow.syukka_shizi_rows.length >= 4) {
        this.$showError('同一商品に4行分を超えて追加はできません')
        return
      }

      const defaults = {
        allocations: [],
        allocationsHash: {},
        delivery_id: '',
        dirty_flg: false,
        total: 0,
        key: uniqueStr()
      }

      const newRow = Object.assign({}, ssRow, defaults)

      newRow.allocationsHash = this._createAllocationsHash(newRow.allocations)

      stockRow.syukka_shizi_rows.push(newRow)

      this.updateStock(stockRow)

      this.$nextTick(() => {
        $('tr[data-key=' + newRow.key + ']')
          .find('select:first')
          .focus()
      })
    },
    addNewProductRow (stockRow, ssRow) {
      if (stockRow.hacchu_no) {
        this.addNewProductRowNyukaYotei(stockRow, ssRow)
      } else {
        this.addNewProductRowZaiko(stockRow, ssRow)
      }
    },
    addNewProductRowNyukaYotei (stockRow, ssRow) {
      const ssNewRow = Object.assign({}, ssRow, {
        id: null,
        _new_flg: true,
        // product_cd: '',
        // product: { name: '' },
        // origin_id: 0,
        // origin: { name: '' },
        // irisuu: '',
        total: 0,
        collect_flg: false,
        delivery_id: '',
        dirty_flg: false,
        stock: 0,
        // nyuka_yotei_row_id: null,
        allocations: [],
        allocationsHash: {},
        // from_location_cd: stockRow.location_cd,
        // print_flg: 0,
        key: uniqueStr()
      })

      ssNewRow.allocationsHash = this._createAllocationsHash(
        ssNewRow.allocations
      )
      stockRow.syukka_shizi_rows.push(ssNewRow)
      this.updateStock(stockRow)

      this.$nextTick(() => {
        $('tr[data-key=' + ssNewRow.key + ']')
          .find('.product-input')
          .focus()
      })
    },
    addNewProductRowZaiko (stockRow, ssRow) {
      if (stockRow.syukka_shizi_rows.length < this.deliveries.length) {
        const ssNewRow = Object.assign({}, ssRow, {
          id: null,
          _new_flg: true,
          // product_cd: '',
          // product: {name: ''},
          // origin_id: 0,
          // origin: {name: ''},
          // irisuu: '',
          total: 0,
          collect_flg: false,
          delivery_id: '',
          dirty_flg: false,
          stock: 0,
          nyuka_yotei_row_id: null,
          allocations: [],
          allocationsHash: {},
          key: uniqueStr()
          // print_flg: 0
        })

        ssNewRow.allocationsHash = this._createAllocationsHash(
          ssNewRow.allocations
        )

        stockRow.syukka_shizi_rows.push(ssNewRow)

        this.$nextTick(() => {
          $('tr[data-key=' + ssNewRow.key + ']')
            .find('.product-input')
            .focus()
        })
      }
    },
    focusNext (e) {
      if (document.activeElement) {
        const form = document.forms.myForm
        const elementsCount = form.elements.length

        for (let i = 0; i < elementsCount; i++) {
          if (form.elements[i] === document.activeElement) {
            if (!e.shiftKey && i < elementsCount - 1) {
              form.elements[i + 1].focus()
            } else if (e.shiftKey && i > 0) {
              form.elements[i - 1].focus()
            }
            break
          }
        }
      }
    },
    allocation (allocations, locationCd) {
      return find(allocations, (obj) => obj.location_cd === locationCd)
    },
    total (row) {
      return row.allocations.reduce((prev, current) => {
        return prev + Number(current.quantity || 0)
      }, 0)
    },
    saveIfConfirmOK () {
      if (this.checkValid() === false) {
        this.$showError('未入力の行があります')
        return
      }

      this.checkDuplicateConfirm().then(() => {
        this.save()
      })
    },
    save () {
      Promise.all([this.saveRows(), this.removeEmptyRows()])
        .then((results) => {
          if (results[0].result && results[1].result) {
            this.load()
            this.$showMessage('保存されました')
          } else {
            // this.load()
            this.$showError(
              '保存処理中にエラーが発生しました。\n' +
                  (results[0].message || results[1].message)
            )
          }
        })
        .catch((error) => {
          this.$showToast('エラーが発生しました', 'error')
          console.log(error)
        })
    },
    saveRows () {
      const syukkaShiziRows = this.rows
        .filter(stockRow => stockRow && Object.prototype.hasOwnProperty.call(stockRow, 'syukka_shizi_rows'))
        .map(stockRow => stockRow.syukka_shizi_rows)
        .flat()
        .filter((row) => this.checkRow(row))

      return fetch('syukka/save', {
        method: 'POST',
        data: syukkaShiziRows
      })
    },
    removeEmptyRows () {
      const removeRows = this.rows
        .filter(stockRow => stockRow && Object.prototype.hasOwnProperty.call(stockRow, 'syukka_shizi_rows'))
        .map(stockRow => stockRow.syukka_shizi_rows)
        .flat()
        .filter(row => row.total === 0 && row.id)

      return fetch('syukka/delete-rows', {
        method: 'POST',
        data: removeRows
      })
    },
    // 行単位保存
    saveRow (row) {
      return fetch('syukka/saveRow', {
        method: 'POST',
        data: row
      })
    },
    checkRow (row) {
      return row.total > 0 && row.delivery_id
    },
    isMochikaeri (row) {
      return row.from_location_cd !== this.honbu.cd
    },
    isModified (row) {
      return (
        row.modified_flg ||
          row.origin_id !== row.input_origin_id ||
          row.irisuu !== row.input_irisuu
      )
    },
    renameKakoujyouName (name) {
      return name.replace(/場$/, '')
    },
    allocationsEdit (stockRow, syukkaShiziRow) {
      this.targetStockRow = stockRow
      this.target = syukkaShiziRow
      this.$modal.show('allocations-edit')
    },
    closeModal () {
      this.$modal.hide('allocations-edit')
      this.$nextTick(() => {
        this.targetStockRow = null
        this.target = null
      })
    },
    saveAndCloseModal () {
      this.saveSyukkaShiziRow(this.targetStockRow, this.target)
      this.closeModal()
    },
    saveSyukkaShiziRow (stockRow, row) {
      if (!row.delivery_id) {
        this.$showToast('出荷便を指定してください', 'error')
        return
      }

      const data = Object.assign({}, row, {
        nyuka_yotei_row_modified: stockRow.modified,
        nyuka_date: stockRow.nyuka_date
      })

      this.saveRow(data)
        .then((res) => {
          if (res.result) {
            this.$showToast('更新されました。', 'success')
          } else {
            this.$showError(res.message + '\n再度、入力して下さい。')
          }
          this.load()
        })
        .catch((err) => {
          this.$showError(err.message)
          this.load()
        })
    },
    beforeOpenAllocationsEditModal () {
      this.fetchFuriwakeRows().then((res) => {
        if (res.rows.length > 0) {
          this.furiwakeRow = res.rows[0]
        } else {
          this.furiwakeRow = null
        }
      })
    },
    beforeCloseAllocationsEditModal () {
      this.target = null
      this.targetStockRow = null
      this.furiwakeRow = null
    },
    fetchFuriwakeRows () {
      const data = {
        center_id: this.target.center_id,
        syukka_date: this.target.syukka_date,
        product_cd: this.target.product_cd,
        empty_origin_id: this.target.origin_id,
        irisuu: this.target.irisuu,
        keppin_flg: 1
      }
      return fetch('/furiwake/index', {
        data
      })
    },
    dirty (row) {
      row.dirty_flg = true
    },
    positionRight (index) {
      return (this.honbu_and_kakoujo.length - index - 1) * 60 + 50 + 'px'
    },
    inputKeyword (value) {
      this.search.keyword = value
      this.updateFilterKeyword(value, this)
    },
    updateFilterKeyword: debounce((value, vm) => {
      vm.filterKeyword = value
    }, 250),
    updateNum (stockRow, syukkaShiziRow, storeNo, value) {
      syukkaShiziRow.allocationsHash[storeNo].quantity = value
      syukkaShiziRow.total = this.total(syukkaShiziRow)
      syukkaShiziRow.dirty_flg = 1
      this.updateStock(stockRow)
    },
    updateStock (stockRow) {
      let quantity = stockRow.stock

      stockRow.syukka_shizi_rows.forEach(row => {
        row.stock = quantity
        quantity -= row.total
      })
    },
    fromLocation (sRow) {
      // 出荷指示ありか？
      const isSyukka = sRow.total > 0 && sRow.delivery_id !== 0
      // 本部商品か？
      const isHonbu = sRow.from_location_cd.slice(-3) === '001'
      // 在庫か入荷予定か
      const isNyukaYotei = !!sRow.hacchu_no

      // 状態(在庫:入荷予定）
      if (isHonbu) {
        if (isNyukaYotei && !sRow.nyukazumi_flg) {
          return this.honbu.short_name + '入荷予定'
        } else {
          return this.honbu.short_name + '在庫'
        }
      } else {
        if (isSyukka && sRow.nyukazumi_flg) {
          return this.honbu.short_name + '在庫'
        } else if (isSyukka && !sRow.nyukazumi_flg) {
          return this.locationShortName(sRow.from_location_cd) + '持帰'
        } else {
          return this.locationShortName(sRow.from_location_cd) + '在庫'
        }
      }
    },
    locationShortName (locationCd) {
      const location = this.locations.find(l => l.cd === locationCd)
      return location ? location.short_name : ''
    },
    fileSelected (e) {
      this.selectedFile = e.target.files[0]
    },
    importData () {
      const formData = new FormData()
      formData.append('center_id', this.search.center_id)
      formData.append('file', this.selectedFile)

      fetch('syukka/load-excel-data', {
        method: 'POST',
        data: formData
      }).then((res) => {
        res.rows.forEach((importRow) => {
          if (importRow.vendor_cd === '') {
            return
          }
          const row = this.rows.find((row) => {
            return (
              row.hacchu_no === importRow.hacchu_no &&
                String(row.product_cd) === String(importRow.product_cd) &&
                parseInt(row.origin_id) === parseInt(importRow.origin_id) &&
                row.nyuka_date === importRow.nyuka_date &&
                parseInt(row.irisuu) === parseInt(importRow.irisuu) &&
                String(row.vendor_cd) === String(importRow.vendor_cd) &&
                String(row.location_cd) === String(importRow.location_cd)
            )
          })
          if (row) {
            let sRow
            if (row.syukka_shizi_rows.length === 1) {
              sRow = row.syukka_shizi_rows[0]

              if (!importRow.delivery_id && importRow.allocations.some((alloc) => alloc.quantity > 0)) {
                sRow.delivery_id = 3
              } else {
                sRow.delivery_id = importRow.delivery_id
              }
            } else {
              sRow = row.syukka_shizi_rows.find(
                (sRow) => sRow.delivery_id === importRow.delivery_id
              )
            }

            if (sRow) {
              importRow.allocations.forEach((alloc) => {
                sRow.allocationsHash[alloc.location_cd].quantity =
                    alloc.quantity
              })
              sRow.total = this.total(sRow)
            }

            // this.updateStock(row);
          }
        })
        this.saveRows().then(() => {
          this.load()
        })
        this.$refs.table_wrapper.scrollTop = 0
        this.toggleImportForm()
      })
    },
    toggleImportForm () {
      this.toggle = !this.toggle
      if (this.toggle) {
        $('#importForm').collapse('show')
      } else {
        $('#importForm').collapse('hide')
      }
      setTimeout(() => {
        $(window).trigger('resize')
      }, 1000)
    },

    isFirstRow (index, row) {
      return (
        index === 0 ||
          (row.delivery_id && row.delivery_id === this.search.delivery_id)
      )
    },
    isNyukaYotei: (row) => !!row.hacchu_no,

    isEditableRow (row, index) {
      return this.isNyukaYotei(row) && this.isFirstRow(index, row)
    },

    isNewProductRow (stockRow) {
      return !!stockRow._new_flg
    },

    selectOriginId (event) {
      if (this.target) {
        this.target.origin_id = event.origin_id
      }
      this.closeOriginsModal()
      this.updateNyukaYotei(this.targetStockRow, this.target)
    },

    closeOriginsModal () {
      this.originsModalOpened = false
    },
    openOriginsModal (stockRow, row) {
      this.targetStockRow = stockRow
      this.target = row
      this.originsModalOpened = true
    },

    clear () {
      this.target.allocations.forEach((a) => {
        a.quantity = ''
      })
      this.target.total = this.total(this.target)
      this.updateStock(this.targetStockRow)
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

    exportData () {
      fetch('syukka/export', {
        method: 'POST',
        data: {
          center_id: this.search.center_id,
          syukka_date: this.search.syukka_date,
          staff_id: this.search.staff_id
        },
        blob: true
      }).then((data) => {
        const downloadData = new Blob([data], {
          type:
              'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        })
        const filename =
            '出荷指示振分_' +
            moment(this.search.syukka_date).format('YYYYMMDD') +
            '.xlsx'

        if (window.navigator.msSaveBlob) {
          window.navigator.msSaveBlob(downloadData, filename) // IE用
        } else {
          const downloadUrl = (window.URL || window.webkitURL).createObjectURL(
            downloadData
          )
          const link = document.createElement('a')
          link.href = downloadUrl
          link.download = filename
          link.click();
          (window.URL || window.webkitURL).revokeObjectURL(downloadUrl)
        }
      })
    },
    // 入荷予定行の更新
    updateNyukaYotei (stockRow, row) {
      // 入荷予定未作成の場合はスキップ
      if (!stockRow._new_flg === false) {
        if (stockRow.syukka_shizi_rows[0] === row) {
          stockRow.stock = row.stock
        }
        return
      }

      const data = {
        nyuka_yotei_row_id: stockRow.id,
        nyuka_yotei_row_modified: stockRow.modified,
        syukka_shizi_row_id: row.id || null,
        origin_id: row.origin_id,
        irisuu: row.irisuu,
        quantity: row.stock
      }

      fetch('syukka/update-origin-and-irisuu', {
        method: 'POST',
        data: data
      }).then(
        (res) => {
          if (res.result) {
            this.load()
          } else {
            this.$showError(res.message)
            this.load()
          }
        },
        (err) => {
          this.$showError(err.message)
          row.origin_id = stockRow.origin_id
          row.irisuu = stockRow.irisuu
          row.stock = stockRow.stock
        }
      )
    },

    updateDelivery (stockRow, row) {
      if (row.id || row.allocations.some((item) => item.quantity > 0)) {
        this.saveSyukkaShiziRow(stockRow, row)
      }
    },

    filteredDeliveries (row) {
      if (this.isNyukaYotei(row)) {
        return this.deliveries.filter((r) => r.id !== 1)
      } else {
        return this.deliveries
      }
    },
    dateFormatMD (date) {
      return date.slice(-5)
    },

    furiwakeAllocationNum (location) {
      if (this.furiwakeRow && this.furiwakeRow.furiwake_allocations) {
        const allocation = this.furiwakeRow.furiwake_allocations.find(
          (allocation) => {
            return allocation.location_cd === location.cd
          }
        )

        if (allocation) {
          return allocation.quantity
        }
      }
      return ' '
    },

    setProduct (stockRow, row, product) {
      stockRow.product_name = product.name
      stockRow.product_cd = product.cd
      row.product = product
      row.product_cd = product.cd
    },

    checkValid () {
      const newRows = this.rows
        .filter(stockRow => stockRow && Object.prototype.hasOwnProperty.call(stockRow, 'syukka_shizi_rows'))
        .map(stockRow => stockRow.syukka_shizi_rows)
        .flat()
        .filter((row) => !!row._new_flg)

      const invalidRows = newRows
        .map((row) => {
          this.$set(row, 'error', false)
          return row
        })
        .filter((row) => {
          return (
            row.total && (!row.product_cd || !row.irisuu || !row.delivery_id)
          )
        })
        .map((row) => {
          this.$set(row, 'error', true)
          return row
        })

      if (invalidRows.length !== 0) {
        $('tr[data-key=' + invalidRows[0].key + ']')
          .get(0)
          .scrollIntoView(true)
      }

      return invalidRows.length === 0
    },

    checkDuplicate () {
      // 新規商品行を
      const checkRows = this.rows
        .filter((stockRow) => !!stockRow._new_flg)
        .map((r) => r.syukka_shizi_rows)
        .flat()

      const duplicateRows = checkRows.filter(r => {
        // 自行以外でセンター・発注NO・倉庫・商品コード・産地・入数が一致するレコードが存在するか
        // idxが-1以外なら存在する
        const idx = this.rows
          .map((r) => r.syukka_shizi_rows)
          .flat()
          .findIndex((_r) => {
            return (
              _r !== undefined &&
                  _r !== r &&
                  parseInt(_r.center_id) === parseInt(r.center_id) &&
                  _r.hacchu_no === r.hacchu_no && // 発注NOが一致していればおのずとベンダーCDと発注日は一致する
                  // _r.vendor_cd === r.vendor_cd &&
                  // _r.hacchu_date === r.hacchu_date &&
                  _r.from_location_cd === r.from_location_cd &&
                  _r.product_cd === r.product_cd &&
                  parseInt(_r.origin_id) === parseInt(r.origin_id) &&
                  parseInt(_r.irisuu) === parseInt(r.irisuu)
            )
          })

        return idx !== -1
      })

      duplicateRows.forEach((r) => {
        this.$set(r, 'error', true)
      })

      return duplicateRows.length === 0
    },

    checkDuplicateConfirm () {
      if (this.checkDuplicate() === false) {
        return this.$showConfirm(
          '確認',
          '追加行と同一の入荷予定商品が存在しています。<br/>' +
            '入荷予定数が合計されますがよろしいですか？'
        )
      } else {
        return new Promise((resolve) => {
          resolve()
        })
      }
    },

    stockRowQuantity (stockRow, locationCd) {
      const allocation = stockRow.keppin_allocations.find((allocation) => {
        return allocation.location_cd === locationCd
      })

      if (allocation) {
        return allocation.quantity
      }
    },

    isKeppinRow (stockRow) {
      return parseInt(stockRow.row_type) === 3
    }
  },

  computed: {
    stores () {
      return this.locations.filter(element => {
        return (
          element.center_id === this.search.center_id &&
            element.type === APP_CONFIG.LOCATION_TYPE.STORE
        )
      })
    },
    soukos () {
      return this.locations.filter(element => {
        return (
          element.center_id === this.search.center_id &&
            element.type === APP_CONFIG.LOCATION_TYPE.SOUKO
        )
      })
    },
    honbu () {
      return this.locations.find(element => {
        return (
          element.center_id === this.search.center_id &&
            element.type === APP_CONFIG.LOCATION_TYPE.SOUKO &&
            element.no === 1
        )
      })
    },
    honbu_and_kakoujo () {
      return this.locations.filter(element => {
        return (
          element.center_id === this.search.center_id &&
            element.type === APP_CONFIG.LOCATION_TYPE.SOUKO &&
            element.no !== 2
        )
      })
    },
    availableLocations () {
      // return this.stores.concat(this.honbu_and_kakoujo)
      return this.stores
    },
    dividedLocations () {
      return chunk(this.availableLocations, 10)
    },
    width () {
      return this.honbu_and_kakoujo.length * 60 + 50 + 'px'
    },
    readonly () {
      return this.search.syukka_date < moment(new Date()).format('YYYY/MM/DD')
    },
    filteredRows () {
      let rows = this.rows

      if (this.search.misyukka_only) {
        const keppinRows = this.rows.filter((row) => this.isKeppinRow(row))

        rows = []

        keppinRows.forEach((kRow) => {
          // 欠品行と同一商品の在庫を抽出
          const sameRows = this.rows.filter(
            (row) => kRow !== row && sameProduct(kRow, row)
          )

          // 在庫リストのなかで出荷指示ずみがなければその欠品行は表示対象
          if (!sameRows.some((row) => hasSyukkaShiziZumi(row))) {
            rows.push(kRow)
            // 在庫リストで出荷指示がないもの
            sameRows
              .filter((row) => !hasSyukkaShiziZumi(row))
              .forEach((row) => {
                rows.push(row)
              })
          }
        })
      }

      if (this.search.location_cd) {
        rows = rows.filter((row) => {
          return (
            this.isKeppinRow(row) || row.location_cd === this.search.location_cd
          )
        })
      }

      if (this.search.vendor_cd) {
        rows = rows.filter((row) => {
          return (
            this.isKeppinRow(row) || row.vendor_cd === this.search.vendor_cd
          )
        })
      }

      if (this.search.shohin_jokyo === 1) {
        rows = rows.filter((row) => {
          return row.hacchu_no && row.syukka_shizi_rows.some(r => r.nyukazumi_flg === false)
        })
      } else if (this.search.shohin_jokyo === 2) {
        rows = rows.filter((row) => {
          return row.hacchu_no && row.syukka_shizi_rows.some(r => r.nyukazumi_flg === true)
        })
      } else if (this.search.shohin_jokyo === 3) {
        rows = rows.filter(row => {
          return row.syukka_shizi_rows && row.syukka_shizi_rows.some(r => r.total > 0)
        })
      }

      const keyword = this.filterKeyword.trim()
      if (keyword) {
        const pattern = new RegExp(keyword)
        rows = rows.filter(
          (row) =>
            pattern.test(row.product_name) || pattern.test(row.origin_name)
        )
      }

      return rows
    },
    isFiltered () {
      return !!this.search.delivery_id
    },
    centerName () {
      const index = this.centers.findIndex(center => center.id === this.search.center_id)
      if (index !== -1) {
        return this.centers[index].name
      }
      return '倉庫'
    }
  }
}
</script>
