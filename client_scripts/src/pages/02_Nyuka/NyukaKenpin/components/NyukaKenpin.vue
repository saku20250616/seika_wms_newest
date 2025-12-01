<template>
  <transition name="fade">
    <div v-if="show">
      <div class="content-header content-header-fixed">
        <h1>入荷検品</h1>

        <div class="my-box" style="margin-top:10px">

          <form class="form" style="padding-bottom:15px" @submit.prevent>
            <div class="form-inline">
<!--              <div class="form-group">-->
<!--                <select class="form-control" v-model="search.center_id">-->
<!--                  <option value="">センター選択</option>-->
<!--                  <option v-for="center in centers" :value="center.id" v-text="center.name" :key="center.id"></option>-->
<!--                </select>-->
<!--              </div>-->
              <div class="form-group">
                <select class="form-control" v-model="search.location_cd">
                  <option v-for="location in filteredLocations" :value="location.cd" v-text="location.name" :key="location.cd"></option>
                </select>
              </div>
              <div class="form-group">
                <select class="form-control" v-model="search.vendor_cd">
                  <option value="">ベンダー選択</option>
                  <option v-for="vendor in vendors" :value="vendor.cd" v-text="vendor.name" :key="vendor.cd"></option>
                </select>
              </div>
              <div class="form-group">
                <input type="text" v-model="search.q" class="form-control" placeholder="商品名">
              </div>
              <div class="form-group">
                <input class="form-control" v-model="search.hacchu_no" type="text" placeholder="発注書No"
                       style="width:200px" maxlength="14">
              </div>
              <button class="btn btn-default" @click="load">検索</button>
            </div>

            <div class="form-inline" style="margin-top:10px">
              <div class="form-group">
                <label class="control-label control-label-lg">入荷予定日:</label>
                <input-date v-model="search.nyuka_yotei_date_from" :icon="true" :allow-empty="false"
                            my-style="width:180px"></input-date>
                ～
                <input-date v-model="search.nyuka_yotei_date_to" :icon="true" :allow-empty="false"
                            my-style="width:180px"></input-date>
              </div>
            </div>

          </form>

          <table class="table table-bordered" style="table-layout:fixed;margin-bottom:0">
            <thead>
            <tr class="info">
              <th>商品名</th>
              <th style="width:100px">産地(予)</th>
              <th style="width:70px" class="text-center">入数(予)</th>
              <th style="width:70px" class="text-center">数量(予)</th>
              <th style="width:110px" class="text-center">入荷予定日</th>
              <th style="width:110px">産地</th>
              <th class="text-center" style="width:70px">入数</th>
              <th class="text-center" style="width:70px">数量</th>
              <th style="width:70px" class="text-center">短冊</th>
              <th style="width:130px" class="text-center">確認</th>
            </tr>
            </thead>
          </table>
        </div>
      </div>

      <div class="content body">

        <div class="my-box">
          <table class="table table-bordered" style="table-layout:fixed;font-size:12pt">
            <colgroup>
              <col>
              <col style="width:100px">
              <col style="width:70px">
              <col style="width:70px">
              <col style="width:110px">
              <col style="width:110px">
              <col style="width:70px">
              <col style="width:70px">
              <col style="width:70px">
              <col style="width:130px">
            </colgroup>
            <tbody>
            <template v-for="yRow in rows">
              <template v-for="(nRow, index) in yRow.nyuka_rows">
                <tr class="my-row" :key="index">
                  <td v-text="yRow.product ? yRow.product.name : ''"></td>
                  <td class="text-center" v-text="yRow.origin ? yRow.origin.name : ''"></td>
                  <td class="text-center" v-text="yRow.irisuu"></td>
                  <td class="text-center" v-text="yRow.quantity"></td>
                  <td>{{ yRow.nyuka_yotei_date }}</td>
                  <td>
                    <div class="form-group">
                      <input-origin :origin-areas="origins" v-model="nRow.origin_id" :my-class="'form-control input-lg'"
                                    position="fixed"></input-origin>
                    </div>
                  </td>
                  <td class="text-right">
                    <div class="form-group"><input type="number" v-model="nRow.irisuu"
                                                   class="form-control input-lg text-center" min="0"></div>
                  </td>
                  <td class="text-right" :class="{
                                danger: nRow.quantity < yRow.quantity,
                            }">
                    <div class="form-group"><input type="number" v-model="nRow.quantity"
                                                   class="form-control input-lg text-center"
                                                   :class="{ 'text-red' : nRow.quantity < yRow.quantity}" min="0"></div>
                  </td>
                  <td class="text-right">
                    <div class="form-group">
                      <input type="number" v-model="nRow.tanzaku_num" class="form-control input-lg text-center">
                    </div>
                  </td>
                  <td class="text-center">
                    <button class="btn btn-lg" :class="[nRow.checked_flg ? 'btn-info' : 'btn-default']"
                            style="width:100%" v-html="nRow.checked_flg ? '入&emsp;荷' : '未入荷'"
                            @click="toggleCheck(nRow, yRow)"></button>
                  </td>
                </tr>
              </template>
            </template>
            </tbody>
          </table>
        </div>

        <div class="bottom-buttons">
          <button class="btn btn-primary btn-lg" @click="save">保&emsp;存</button>
        </div>

      </div>
    </div>
  </transition>
</template>

<style>

</style>

<script>
// import moment from 'moment'
// import fetch from '@/lib/fetch'
import dateFormat from '@/lib/filters/dateFormat'
import hacchuNoFormat from '@/lib/filters/hacchuNoFormat'
// import InputDate from '@/components/InputDate'
import loadMasters from '@/lib/loadMasters'

// import $ from 'jquery'

function resizeWindow () {
  $('div.content.body').css('margin-top', $('.content-header-fixed').height() + 'px')
}

export default {
  name: 'NyukaKenpin',
  props: {
    login_user: Object,
    defaultCenterId: Number
  },
  data () {
    return {
      search: {
        center_id: '',
        vendor_cd: '',
        group_cd: '',
        hacchu_no: '',
        location_cd: '',
        nyuka_yotei_date_from: moment(new Date()).format('YYYY/MM/DD'),
        nyuka_yotei_date_to: moment(new Date()).format('YYYY/MM/DD'),
        q: ''
      },
      centers: [],
      vendors: [],
      origins: [],
      locations: [],
      rows: [],
      show: false
    }
  },
  filters: {
    dateFormat,
    hacchuNoFormat
  },
  created () {
    // this.search.center_id = this.login_user.profile.center_id

    loadMasters()
      .then(data => {
        this.centers = data.centers
        this.vendors = data.vendors
        this.origins = data.origins
        this.locations = data.locations
        // this.search.center_id = this.centers.length ? this.centers[0].id : 1
        this.show = true
        // this.search.location_cd = (this.login_user.profile.location_cd || this.locations[0].cd)
        // this.search.location_cd = this.locations[0].cd
        this.search.center_id = this.defaultCenterId
        this.$nextTick(() => {
          this.load()
        })
      })
  },
  mounted () {
    $(window).resize(resizeWindow).trigger('resize')
  },
  destroyed () {
    $(window).unbind('resize', resizeWindow)
  },
  methods: {
    async load () {
      try {
        const { rows } = await fetch('/nyuka/kenpin-detail-index', {
          data: this.search
        })
        this.rows = this.makeNyukaRows(rows).sort((a, b) => a.nyukazumi_flg - b.nyukazumi_flg)
        this.$nextTick(() => {
          $(window).trigger('resize')
        })
      } catch (error) {
        this.$showError(error.message)
      }
      // .then(
      //   data => {
      //     this.rows = this.makeNyukaRows(data.rows)
      //     this.$nextTick(() => {
      //       $(window).trigger('resize')
      //     })
      //   },
      //   () => { this.rows = [] }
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
              // 予定の商品CD、産地、入数に変更
              nRow.product_cd = yRow.product_cd
              nRow.irisuu = yRow.irisuu
              nRow.org_irisuu = yRow.irisuu
              nRow.origin_id = yRow.origin_id
              nRow.org_origin_id = yRow.origin_id
              nRow.quantity = yRow.quantity
            }
          })
        }
        yRow.nyukazumi_flg = yRow.nyuka_rows.some(row => row.checked_flg)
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
    hacchu_no (row) {
      return row.vendor_cd + '-' + moment(row.hacchu_date).format('YYYYMMDD') + '-' + ('0' + row.seq_no).substring(-2)
    },
    toggleCheck (row, yoteiRow) {
      row.checked_flg = !row.checked_flg

      if (row.checked_flg) {
        // row.nyuka_date = moment(new Date()).format('YYYY/MM/DD')
        row.nyuka_date = yoteiRow.nyuka_yotei_date
      } else {
        row.nyuka_date = null
      }
    },
    save () {
      const nyukaRows = []
      this.rows.forEach(r => {
        r.nyuka_rows.forEach(nRow => {
          nyukaRows.push(nRow)
        })
      })

      fetch('nyuka/kenpin-save', { method: 'POST', data: nyukaRows })
        .then(
          res => {
            if (res.result) {
              this.$showToast('保存されました', 'success')
              this.load()
            } else {
              this.$showError('保存処理中にエラーが発生しました。\n' + res.message)
            }
          },
          err => {
            this.$showToast(err.message, 'error')
          }
        )
    }
  },
  watch: {
    'search.center_id': function () {
      this.search.location_cd = this.filteredLocations.length ? this.filteredLocations[0].cd : ''
    }
  },
  computed: {
    filteredLocations () {
      return this.locations.filter(location => {
        return location.type === 1 && location.center_id === this.search.center_id
      })
    }
    // locationCd () {
    //   const location = this.locations.find(location => {
    //     return location.center_id === this.search.center_id &&
    //         location.no === 1
    //   })
    //   return location.cd
    // }
  }
}
</script>
