<template>
  <transition name="fade">
    <div v-if="show">
      <content-header>
        <h1>市場検品／消込</h1>
      </content-header>
      <content-body style="position: relative">
        <content-box>
          <form slot="header" class="form-inline" @submit.prevent>
            <div class="form-group">
              <select class="form-control" v-model="center_id">
                <option v-for="center in centers" :value="center.id" :key="center.id">{{ center.name }}</option>
              </select>
            </div>
            <div class="form-group" style="margin-left:1em">
              <label class="control-label">出荷日:</label>
              <input-date v-model="syukka_date" :icon="true"></input-date>
            </div>
            <div class="form-group">
              <button class="btn btn-default" @click="print">伝票印刷</button>
            </div>
            <div class="form-group">
              <button class="btn btn-default" @click="openPrintDialog">市場内集品リスト印刷</button>
            </div>
          </form>
          <form name="myForm" @submit.prevent style="height:100%">
            <scrollable-table-wrapper>
              <table class="table" style="margin-bottom:150px">
                <thead>
                <tr class="info">
                  <th style="width:150px">在庫場所</th>
                  <th style="width:120px">ベンダー</th>
                  <th>商品名</th>
                  <th style="width:150px">産地</th>
                  <th class="text-center" style="width:100px">入数</th>
                  <th class="text-center" style="width:100px">総数</th>
                  <th class="text-center" style="width:100px">入荷実績</th>
                  <th class="text-center" style="width:100px">出荷</th>
                  <th class="text-center" style="width:60px">拾買</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="row in rows" class="my-row" :key="row._key">
                  <td v-text="type(row)"></td>
                  <td v-text="row.vendor ? row.vendor.name : ''"></td>
                  <td>
                    <input-product v-if="isNew(row)" v-model="row.product"
                                   @input="updateProduct(row, $event)"></input-product>
                    <span v-else v-text="row.product ? row.product.name : ''"></span>
                  </td>
                  <td>
                    <input-origin v-if="isNew(row)" v-model="row.origin_id"
                                  :origin-areas="origins"
                                  @input="updateOrigin(row, $event)"></input-origin>
                    <span v-else v-text="row.origin ? row.origin.name : ''"></span>
                  </td>
                  <td class="text-center">
                    <div v-if="isNew(row)" class="form-group">
                      <input type="number" v-model="row.irisuu" class="form-control text-center">
                    </div>
                    <span v-else v-text="row.irisuu" class="text-center"></span>
                  </td>
                  <td v-text="row.total" class="text-center"></td>
                  <td class="text-center">
                    <div v-if="isNyukaYotei(row)" class="form-group"
                         :class="{'has-error': row.quantity !== '' && row.shipping_total > row.quantity}">
                      <input type="number" v-model="row.quantity"
                             class="form-control text-center" @change="changeQuantity(row)"
                             :disabled="!isEditable">
                    </div>
                  </td>
                  <td v-if="!isNew(row)" class="text-center" v-text="row.shipping_total"></td>
                  <td v-if="!isNew(row)" class="text-center">
                    <button v-if="isNyukaYotei(row)" class="btn btn-default"
                            @click="appendNewRow(row)" :disabled="!isEditable"><i
                        class="fa fa-plus"></i></button>
                  </td>
                  <td v-if="isNew(row)" class="text-center" colspan="2">
                    <button class="btn btn-sm btn-default" @click="removeRow(row)">キャンセル</button>
                    <button class="btn btn-sm btn-success" @click="saveNewRow(row)"
                            :disabled="!isEditable">保 存
                    </button>
                  </td>
                </tr>
                </tbody>
              </table>
            </scrollable-table-wrapper>
          </form>
        </content-box>
      </content-body>
      <content-footer/>
    </div>
  </transition>
</template>

<style>
input[type=number]::-webkit-outer-spin-button,
input[type=number]::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

input[type=number] {
  -moz-appearance: none;
}

.table.table-lg td .form-control {
  padding-left: 6px;
  padding-right: 6px;
}

table.table tbody > tr > td {
  overflow: visible;
}

</style>

<script>
// import Vue from 'vue'
import VeeValidate from 'vee-validate'
// import moment from 'moment'
// import fetch from '../../lib/fetch'
import { scanTanzaku, uniqueStr } from '@/lib/utils'
import zaikoKubun from '@/lib/filters/zaikoKubun'

// import ContentBody from '../../components/layouts/ContentBody'
// import ContentHeader from '../../components/layouts/ContentHeader'
// import ContentBox from '../../components/layouts/ContentBox'
// import ContentFooter from '../../components/layouts/ContentFooter'
// import ScrollableTableWrapper from '../../components/layouts/ScrollableTableWrapper'

import loadMasters from '@/lib/loadMasters'

Vue.use(VeeValidate)
// moment.locale('ja')

const LimitHour = 18

export default {
  name: 'IchibaKenpin',
  // components: {
  //   ScrollableTableWrapper,
  //   ContentBody,
  //   ContentHeader,
  //   ContentFooter,
  //   ContentBox
  // },
  // props: {
  //   centers: Array,
  //   origins: Array
  // },
  data () {
    return {
      rows: [],
      syukka_date: moment(new Date()).format('YYYY/MM/DD'),
      center_id: '',
      barcode: '',
      print09: {
        date_from: '',
        date_to: '',
        vendor_cd: ''
      },
      centers: [],
      origins: [],
      vendors: [],
      show: false
    }
  },
  created () {
    loadMasters()
      .then(data => {
        this.centers = data.centers
        this.origins = data.origins
        this.vendors = data.vendors
        this.center_id = this.centers[0].id
        this.load()
        this.show = true
      })
  },
  watch: {
    center_id: function () {
      this.load()
    },
    syukka_date: function () {
      this.load()
    },
    delivery_id: function () {
      this.load()
    }
  },
  methods: {
    load: function () {
      fetch('ichiba-kenpin', {
        data: {
          center_id: this.center_id,
          // location_no: 2,
          syukka_date: this.syukka_date
        }
      })
        .then(
          res => {
            this.rows = res.rows || []
            this.rows.forEach(row => {
              if (row.quantity === null) {
                row.quantity = ''
                row.nyuka_yotei_flg = parseInt(row.nyuka_yotei_flg)
              }
              row._key = uniqueStr()
            })
          },
          err => {
            this.$showError(err.message)
          }
        )
    },
    changeQuantity (row) {
      if (!this.isNew(row)) {
        this.save(row)
      }
    },
    save (row) {
      if (!this.isEditable) {
        this.$showError('編集期限を過ぎています')
      }
      this._save(row)
        .then(
          res => {
            if (!res.result) {
              this.$showError('保存処理に失敗しました')
            }
          },
          err => {
            this.$showError(err.message)
          }
        )
    },

    saveNewRow (row) {
      if (!this.isEditable) {
        this.$showError('編集期限を過ぎています')
      }
      this._save(row)
        .then(
          res => {
            if (res.result) {
              row.new_flg = false
            } else {
              this.$showError('保存処理に失敗しました')
            }
          },
          err => {
            this.$showError(err.message)
          }
        )
    },

    _save (row) {
      return fetch('ichiba-kenpin/save', { method: 'POST', data: row })
    },

    isNyukaYotei (row) {
      return !!row.nyuka_yotei_flg
    },

    type (row) {
      if (this.isNyukaYotei(row)) {
        return '市場入荷予定'
      } else {
        return '市場在庫'
      }
    },

    collected (row) {
      row.collect_flg = !row.collect_flg
      this.save(row)
    },

    scanBarcode () {
      const obj = scanTanzaku(this.barcode)
      if (obj) {
        const row = this.rows.find(row => {
          return row.nyuka_date === obj.nyuka_date &&
              row.vendor_cd === obj.vendor_cd &&
              row.product_cd === obj.product_cd &&
              row.origin_id === obj.origin_id &&
              row.irisuu === obj.irisuu
        })
        if (row && !row.collect_flg) {
          this.collected(row)
        }
      }
      this.barcode = ''
    },

    setProduct (row, product) {
      row.product_cd = product.cd
      row.product = product
    },

    openPrintDialog () {
      const params = {
        syukka_date: this.syukka_date,
        center_id: this.center_id,
        vendors: this.vendors
      }
      this.$modal.show('print-dialog', params)
    },

    // closePrintDialog () {
    //   this.$modal.hide('print-dialog')
    // },

    print () {
      fetch('syukka/print4', {
        method: 'post',
        data: {
          center_id: this.center_id,
          location_no: 2,
          syukka_date: this.syukka_date,
          delivery_id: this.delivery_id
        }
      })
        .then(
          res => { if (res.result) this.$showToast('持帰り伝票が印刷されました', 'info') },
          err => { this.$showToast(err.message, 'error') }
        )
    },

    appendNewRow (row) {
      this.fetchHacchuNo(row)
        .then(res => {
          if (res.rows.length === 1) {
            const newRow = this.createNewRowBy(row)
            // newRow.vendor_cd = res.rows[0].vendor_cd
            newRow.hacchu_no = res.rows[0].hacchu_no

            const index = this.rows.findIndex(r => r === row)
            this.rows.splice(index + 1, 0, newRow)
          }
        })
    },

    createNewRowBy (row) {
      const newRow = {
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
        new_flg: true,
        hacchu_no: '',
        vendor_cd: row.vendor_cd,
        vendor: { name: row.vendor.name },
        _key: uniqueStr()
      }
      return newRow
    },

    removeRow (row) {
      const index = this.rows.findIndex(r => r === row)
      if (index !== -1) {
        this.rows.splice(index, 1)
      }
    },

    isNew (row) {
      return !!row.new_flg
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

    print_10 () {
      fetch('tanas/print10', {
        method: 'post',
        data: {
          center_id: this.center_id,
          stock_date: this.syukka_date
        }
      })
        .then(
          res => {
            if (res.result) {
              if (res.row_count) {
                this.$showToast('印刷されました', 'info')
              } else {
                this.$showToast('印刷対象がありませんでした', 'error')
              }
            }
          },
          err => { this.$showToast(err.message, 'error') }
        )
    },
    getSuggestsByName () {
      return this._curryFetchSuggests({ min: 2, key: 'q' })
    },

    _curryFetchSuggests ({ min, key }) {
      return function (value) {
        return new Promise(function (resolve, reject) {
          if (value.length >= min) {
            const data = {}
            data[key] = value

            fetch('products/lookup', { data, element: null })
              .then(
                (res) => {
                  resolve(res.products.slice(0, 99))
                },
                (err) => {
                  reject(err)
                }
              )
          } else {
            resolve([])
          }
        })
      }
    },

    focusNext (e) {
      let current = -1

      const a = document.forms.myForm

      for (let i = 0; i < a.elements.length; i++) {
        if (current < 0 && a.elements[i] === document.activeElement) {
          current = i
        }
        if (current > -1) {
          if (e.shiftKey) {
            if (i > 0) {
              a.elements[i - 1].focus()
            }
          } else {
            if (i < a.elements.length - 1) {
              a.elements[i + 1].focus()
            }
          }
          break
        }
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

    zaikoKubun
  },

  computed: {
    isEditable () {
      const now = moment(new Date())
      return now.isBefore(this.expireTime)
    },
    expireTime () {
      return moment(this.syukka_date).hour(LimitHour).minute(0)
    }
  }
}
</script>
