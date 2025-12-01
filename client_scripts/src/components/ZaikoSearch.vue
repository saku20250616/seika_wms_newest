<template>
    <div ref="wrapper" style="height:100%">
        <div ref="header" class="header">
            <h1>在庫商品検索</h1>

            <form class="form form-inline well well-sm" @submit.prevent>
                <div class="form-group">
                    <select class="form-control" v-model="search.center_id">
                        <option v-for="center in centers" v-text="center.name" :value="center.id" :key="center.id"></option>
                    </select>
                </div>
                <div class="form-group">
                    <select class="form-control" v-model="search.location_cd">
                        <option v-for="souko in soukos" v-text="souko.name" :value="souko.cd" :key="souko.cd"></option>
                    </select>
                </div>
                <!--
                                <div class="form-group">
                                    <select class="form-control">
                                        <option>商品区分</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <select class="form-control">
                                        <option>商品グループ</option>
                                        <option v-for="group in groups" :value="group.cd" v-text="group.name"></option>
                                    </select>
                                </div>
                -->
                <div class="form-group">
                    <select class="form-control" v-model="search.vendor_cd">
                        <option value="">ベンダー選択</option>
                        <option v-for="vendor in vendors" v-text="vendor.name" :value="vendor.cd" :key="vendor.cd"></option>
                    </select>
                </div>
                <div class="form-group">
                    <input type="text" class="form-control" placeholder="文字列検索" v-model="search.q">
                </div>

                <button class="btn btn-default" @click="doSearch">検索</button>

            </form>
        </div>

        <div id="main">
            <scrollable-table-wrapper>
                <table class="table table-condensed" style="table-layout:fixed">
                    <thead>
                    <tr class="info">
                        <th style="width:140px">発注書NO</th>
                        <th style="width:75px">商品ｺｰﾄﾞ</th>
                        <th>商品名</th>
                        <th class="text-center" style="width:60px">入数</th>
                        <th style="width:100px">産地</th>
                        <th style="width:70px">在庫数</th>
                        <th style="width:100px">ベンダー</th>
                        <th class="text-center" style="width:90px">選択</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="row in rows" class="my-row" :key="uniqueKey(row)">
                        <td style="font-size:95%">{{row.hacchu_no|hacchuNoFormat}}</td>
                        <td v-text="row.product_cd"></td>
                        <td v-text="row.product ? row.product.name : ''"
                            :title="row.product.name ? row.product.name : ''"></td>
                        <td class="text-center" v-text="row.irisuu"></td>
                        <td v-text="row.origin ? row.origin.name : ''"></td>
                        <td class="text-center" v-text="row.stock"></td>
                        <td v-text="row.vendor ? row.vendor.name : ''"></td>
                        <td class="text-center">
                            <button @click="select(row)" class="btn"
                                    :class="[ selectedIndex(row) !== -1 ? 'btn-info' : 'btn-default' ]"
                                    v-text="selectedIndex(row)!== -1 ? '選択済' : '選 択'"></button>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </scrollable-table-wrapper>
        </div>

        <div ref="footer" class="footer">
            <div class="row">
                <div class="col-sm-5">
                    <div style="margin-top:20px">{{paginationText}}</div>
                </div>

                <div class="col-sm-7 text-right">
                    <paginate ref="paginate"
                              v-model="paging.page"
                              :page-count="paging.pageCount"
                              :click-handler="changePage"
                              prev-text="&#8810;前頁"
                              next-text="次頁&#8811;"
                              container-class="pagination"></paginate>
                </div>
            </div>
            <div class="row">
                <div class="col-md-2 col-md-offset-4 col-sm-3 col-sm-offset-3">
                    <button @click="ok" class="btn btn-primary btn-block">追&emsp;加</button>
                </div>
                <div class="col-md-2 col-sm-3">
                    <button @click="cancel" class="btn btn-default btn-block">キャンセル</button>
                </div>
            </div>
            <!--
            <div class="text-center">
                <button @click="ok" class="btn btn-primary">追&emsp;加</button>
                <button @click="cancel" class="btn btn-default">キャンセル</button>
            </div>
            -->
        </div>
    </div>
</template>

<style scoped>
    .vodal-dialog h1 {
        font-size: 140%;
        margin: 10px;
    }
    .header {
        height: 100px;
        position: absolute;
        top: 0;
        left:15px;
        right:15px;
    }
    #main {
        height:100%;
        padding-top:100px;
        padding-bottom:100px;
        -webkit-box-sizing: border-box;
        -moz-box-sizing: border-box;
        box-sizing: border-box;
    }
    .footer {
        height:110px;
        position:absolute;
        bottom:15px;
        left:15px;
        right:10px;
    }
</style>

<script>
import moment from 'moment'
import fetch from '@/lib/fetch'
import APP_CONFIG from '@/lib/AppConfig'
import paginate from 'vuejs-paginate'
import { Bus } from '@/lib/Bus'
import { find, findIndex } from 'lodash'
import hacchuNoFormat from '@/lib/filters/hacchuNoFormat'
import ScrollableTableWrapper from '@/components/table/ScrollableTableWrapper'
import $ from 'jquery'

moment.locale('ja')

export default {
  components: {
    ScrollableTableWrapper,
    paginate
  },
  data () {
    return {
      search: {
        center_id: '',
        location_cd: '',
        vendor_cd: '',
        q: ''
      },
      currentParams: {},
      rows: [],
      centers: [],
      vendors: [],
      locations: [],
      groups: [],
      paging: {
        page: 1,
        count: 0,
        pageCount: 0
      },
      selected: []
    }
  },
  created () {
    Bus.$on('show-zaiko-search', () => {
      this.reset()
    })
  },
  mounted () {
    fetch('stocks/search')
      .then((res) => {
        this.centers = res.centers
        this.vendors = res.vendors
        this.locations = res.locations

        this.search.center_id = this.centers[0].id

        const first = find(this.soukos, location => location.center_id === this.search.center_id)
        if (first) {
          this.search.location_cd = first.cd
        }
        // this.groups = res.vars.groups;
      })
  },
  computed: {
    soukos () {
      return this.locations.filter((element) => {
        return element.center_id === this.search.center_id &&
            element.type === APP_CONFIG.LOCATION_TYPE.SOUKO
      })
    },
    paginationText () {
      if (this.paging.pageCount > 0) {
        const start = (this.paging.page - 1) * this.paging.perPage + 1
        const last = start + this.paging.current - 1

        return `全${this.paging.count}件中、${start}-${last}を表示`
      }

      return '全0件'
    }
  },
  methods: {
    doSearch () {
      this.reset()
      this.currentParams = Object.assign({ stock_date: moment(new Date()).format('YYYY-MM-DD') }, this.search)
      this.changePage(1)
    },
    changePage (page) {
      console.log(page)
      const params = Object.assign({ page }, this.currentParams)
      fetch('stocks/index2', { method: 'get', data: params })
        .then(
          res => {
            this.rows = res.stocks
            this.paging = res.paging
          }
        )
    },
    reset () {
      this.rows = []
      this.paging.pageCount = 0
      // if (this.$refs.paginate) {
      //     this.$refs.paginate.selected = 0;
      // }
      this.currentParams = {}
      this.selected = []
    },
    uniqueKey (row) {
      return moment(row.nyuka_date).format('YYYYMMDD') +
          String(row.vendor_cd) +
          String(row.product_cd) +
          ('000' + row.origin_id).slice(-3) +
          ('000' + row.irisuu).slice(-3)
    },
    selectedIndex (row) {
      return findIndex(this.selected, obj => this.uniqueKey(obj) === this.uniqueKey(row))
    },
    select (row) {
      const index = this.selectedIndex(row)

      if (index === -1) {
        this.getStocks({
          stock_date: moment(new Date()).format('YYYY-MM-DD'),
          center_id: row.center_id,
          vendor_cd: row.vendor_cd,
          hacchu_no: row.hacchu_no || null,
          product_cd: row.product_cd,
          origin_id: row.origin_id,
          irisuu: row.irisuu,
          location_cd: this.search.location_cd
        }).then(
          res => {
            row.stock_rows = res.rows
            this.selected.push(row)
          },
          err => {
            console.log(err.message)
          }
        )
      } else {
        delete row.stock_rows
        this.selected.splice(index, 1)
      }
    },
    ok () {
      Bus.$emit('add-products', this.selected)
      this.cancel()
    },
    cancel () {
      Bus.$emit('hide-zaiko-search')
    },
    bodyHeight () {
      // if (this.show) {
      //
      // }
      const $wrapper = $(this.$refs.wrapper)
      const $header = $(this.$refs.header)
      const $footer = $(this.$refs.footer)

      return $wrapper.height() - $header.height() - $footer.height() - 10
    },
    hacchu_no (row) {
      if (row.hacchu_date && row.hacchu_seq_no) {
        return row.vendor_cd + '-' + moment(row.hacchu_date).format('YYYYMMDD') + '-' + ('0' + row.hacchu_seq_no).substring(-2)
      }
      return ''
    },
    getStocks (params) {
      return fetch('stocks/find', { data: params })
    }
  },
  filters: {
    hacchuNoFormat
  },
  watch: {
    'search.center_id': function () {
      this.search.location_cd = this.soukos[0].cd
    }
  }
}
</script>
