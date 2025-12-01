<template>
  <transition name="fade">
    <div v-if="show">
      <content-header>
        <h1>納品単価入力 {{ currentVendor.name }}</h1>
      </content-header>

      <content-body>
        <content-box>
          <div slot="header">
            <div class="form-inline pull-right">
              <span>単価で絞込み</span>
              <select class="form-control" v-model="filterType">
                <option value="all">全て</option>
                <option value="none">未入力</option>
                <option value="inputed">入力済</option>
              </select>
            </div>

            <form class="form-inline" @submit.prevent>
              <div class="form-group">
                <select v-model="select_center_id" class="form-control">
                  <option v-for="center in centers" :value="center.id" v-text="center.name" :key="center.id"></option>
                </select>
              </div>
              <div class="form-group">
                <label class="label-control">入荷日:</label>
                <input-date v-model="date_from" :icon="true" :allow-empty="false"
                            my-style="width:165px"></input-date>
                <span>～</span>
                <input-date v-model="date_to" :icon="true" :allow-empty="false"
                            my-style="width:165px"></input-date>
              </div>

              <button class="btn btn-primary" @click="load">検索</button>
            </form>
          </div>

          <form id="myForm" @submit.prevent style="height:100%">
            <scrollable-table-wrapper>
              <table class="table" style="table-layout:fixed;margin-bottom:100px">
                <thead>
                <tr class="info">
                  <th class="text-center" style="width:110px">入荷日</th>
                  <th class="text-center" style="width:300px">商品名</th>
                  <th class="text-center" style="width:100px">産地</th>
                  <th class="text-center" style="width:60px">入数</th>
                  <th class="text-center" style="width:70px">入荷数</th>
                  <th class="text-center" style="width:90px">単価</th>
                  <th class="text-center" style="width:200px">備考コメント</th>
                  <!--
                  <th class="text-center" style="width:140px">発注書NO.</th>
                  <th class="text-center" style="width:60px"></th>
                  -->
                </tr>
                </thead>
                <tbody>
                <tr is="table-row" v-for="(row, index) in filteredRows" :key="index"
                    :row="row"
                    :origins="origins"
                    @add-new-row="addNewRow($event)"
                    @add-copy-row="addCopyRow($event)"></tr>
                </tbody>
              </table>
            </scrollable-table-wrapper>
          </form>
        </content-box>
      </content-body>
      <content-footer>
        <div class="row">
          <div class="form-group col-sm-2 col-sm-offset-5">
            <a class="btn btn-block btn-primary" @click="save"><i class="fa fa-floppy-o"></i>
              保&emsp;存</a>
          </div>
        </div>
      </content-footer>
    </div>
  </transition>
</template>

<script>
// import ContentBody from '@/components/layouts/ContentBody'
// import ContentHeader from '@/components/layouts/ContentHeader'
// import ContentBox from '@/components/layouts/ContentBox'
// import ContentFooter from '@/components/layouts/ContentFooter'
// import ScrollableTableWrapper from '@/components/table/ScrollableTableWrapper'
// import moment from 'moment'
// import fetch from '@/lib/fetch'
import TableRow from './TableRow'
import TableRowObject from '../table-row'
import loadMasters from '@/lib/loadMasters'

// import $ from 'jquery'

export default {
  name: 'NouhinForm',
  components: {
    // ContentHeader,
    // ContentBody,
    // ContentFooter,
    // ContentBox,
    // ScrollableTableWrapper,
    TableRow
  },
  props: [
    'center_id',
    'vendor_cd'
  ],
  data () {
    return {
      select_center_id: '',
      date_from: '',
      date_to: '',
      centers: [],
      vendors: [],
      origins: [],
      rows: [],
      filterType: 'all',
      show: false
    }
  },
  created () {
    this.date_from = moment(new Date()).add(-2, 'weeks').format('YYYY/MM/DD')
    this.date_to = moment(new Date()).format('YYYY/MM/DD')
    this.select_center_id = this.center_id

    loadMasters()
      .then(data => {
        this.centers = data.centers
        this.vendors = data.vendors
        this.origins = data.origins
        this.show = true
      })
  },

  mounted () {
    this.load()
  },

  methods: {
    load () {
      const data = {
        center_id: this.select_center_id,
        vendor_cd: this.vendor_cd,
        date_from: this.date_from,
        date_to: this.date_to
      }
      fetch('/nouhin/index', { data })
        .then(
          res => {
            this.rows = res.rows.map(row => {
              row.total = parseInt(row.total)
              return new TableRowObject(row)
            })
          },
          err => { this.$showError(err.message) }
        )
    },

    hacchu_no (row) {
      return row.vendor_cd + '-' + moment(row.hacchu_date).format('YYYYMMDD') + '-' + ('0' + row.seq_no).substring(-2)
    },

    save () {
      const data = this.rows
        .filter(row => row.isDirty())
        .map(row => row.data())

      fetch('nouhin/save', { method: 'post', data })
        .then(
          res => {
            if (res.result) {
              this.$showToast('更新されました')
              this.load()
            } else {
              console.log(res)
              this.$showError(res.message)
            }
          },
          err => { this.$showError(err.message) }
        )
    },

    focusNext (e) {
      const curIndex = document.activeElement.tabIndex

      if (curIndex) {
        const a = document.forms.myForm
        const collect = []
        for (let i = 0; i < a.elements.length; i++) {
          if (a.elements[i].tabIndex) {
            if (e.shiftKey && curIndex > a.elements[i].tabIndex) {
              collect.push(a.elements[i])
            } else if (!e.shiftKey && curIndex < a.elements[i].tabIndex) {
              collect.push(a.elements[i])
            }
          }
        }

        let target

        if (collect.length > 1) {
          target = collect.reduce((x, y) => {
            if (e.shiftKey) {
              return x.tabIndex > y.tabIndex ? x : y
            } else {
              return x.tabIndex > y.tabIndex ? y : x
            }
          })
        } else if (collect.length === 1) {
          target = collect[0]
        }

        if (target) target.focus()
      }
    },

    addNewRow (row) {
      const index = this.rows.findIndex(r => r === row)
      const newRow = {
        id: null,
        center_id: row.center_id,
        vendor_cd: row.vendor_cd,
        nyuka_date: row.nyuka_date,
        product_cd: '',
        origin_id: '',
        irisuu: '',
        total: null,
        quantity: null,
        unit_price: '',
        note: '',
        product: { name: '' },
        origin: { name: '' }
      }
      this.rows.splice(index + 1, 0, new TableRowObject(newRow))

      this.$nextTick(() => { this.triggerScroll() })
    },

    addCopyRow (row) {
      const index = this.rows.findIndex(r => r === row)
      const newRow = {
        id: null,
        center_id: row.center_id,
        vendor_cd: row.vendor_cd,
        nyuka_date: row.nyuka_date,
        product_cd: row.product_cd,
        origin_id: row.origin_id,
        irisuu: row.irisuu,
        total: null,
        quantity: null,
        unit_price: row.unit_price,
        note: '',
        product: Object.assign({}, row.product),
        origin: Object.assign({}, row.origin)
      }
      this.rows.splice(index + 1, 0, new TableRowObject(newRow))
      this.$nextTick(() => { this.triggerScroll() })
    },

    getSuggestsByName (value) {
      return new Promise(function (resolve, reject) {
        if (value.length >= 2) {
          const data = { q: value }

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
    },

    setProduct (product, row) {
      row.product = product
      row.product_cd = product.cd
    },

    tabIndex (rowIndex, colIndex) {
      return rowIndex * 7 + colIndex
    },

    isKenpinRow (row) {
      // return !!row.nyuka_yotei_row_id
      return !!row._origin.total
    },

    triggerScroll () {
      $(window).trigger('scroll')
    }
  },

  computed: {
    filteredRows () {
      if (this.filterType === 'none') {
        return this.rows.filter(r => !r.unit_price)
      } else if (this.filterType === 'inputed') {
        return this.rows.filter(r => r.unit_price)
      }
      return this.rows
    },
    currentVendor () {
      return this.vendors.find(v => v.cd === this.vendor_cd)
    }
  }
}
</script>

<style>

</style>
