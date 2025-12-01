<template>
  <div>
    <section class="content-header content-header-fixed">
      <h1>在庫調整入力</h1>

      <div class="my-box" style="margin-top:10px">
        <div class="row">
          <div class="col-sm-10">
            <form @submit.prevent class="form-inline" style="margin-bottom:1em">
              <div class="form-group date">
                <!-- 棚卸日 -->
                <input-date v-model="date" :icon="true" :allow-empty="false"></input-date>
              </div>
<!--              <div class="form-group">-->
<!--                <select v-model="center_id" class="form-control">-->
<!--                  <option v-for="center in centers" :value="center.id" v-text="center.name" :key="center.id"></option>-->
<!--                </select>-->
<!--              </div>-->
              <div class="form-group">
                <select v-model="location_cd" class="form-control">
                  <option v-for="location in filteredLocations" :value="location.cd" v-text="location.name" :key="location.cd"></option>
                </select>
              </div>
              <div class="form-group" style="margin-right:1em">
                <button class="btn btn-success" @click="generate" :disabled="rows.length !== 0">
                  在庫調整レコード生成
                </button>
              </div>

              <div class="form-group" style="margin-right:1em">
                <button class="btn btn-default" @click="print" :disabled="rows.length === 0">一覧表印刷
                </button>
              </div>

              <div class="form-group">
                <input type="text" class="form-control"
                       :value="keyword"
                       @input="updateKeyword($event.target.value)"
                       placeholder="商品検索">

              </div>

            </form>
          </div>
          <div class="col-sm-2 text-right">
            <button class="btn btn-info" @click="addNewRow">新規行追加</button>
          </div>
        </div>

        <table class="table table-bordered table-condensed" style="table-layout:fixed;margin:0">
          <thead>
          <tr class="info">
            <th class="text-center">商品名</th>
            <th class="text-center" style="width:130px">産地</th>
            <th class="text-center" style="width:55px">入数</th>
            <th class="text-center" style="width:90px">入荷日</th>
            <th class="text-center" style="width:150px">ベンダー名</th>
            <th class="text-center" style="width:80px">在庫</th>
            <th class="text-center" style="width:80px">増減数
              <!--<a href="javascript:void(0)"
                                                            @click="orderAsc=!orderAsc"><i class="fa"
                                                                                           :class="{'fa-sort-asc': orderAsc, 'fa-sort-desc': !orderAsc }"></i></a> -->
            </th>
            <th class="text-center" style="width:80px">棚卸</th>
            <th class="text-center" style="width:80px">調整在庫</th>
            <th class="text-center" style="width:120px">訂正理由</th>
          </tr>
          </thead>
        </table>
      </div>
    </section>

    <div class="content body">

      <div class="my-box">
        <form id="myForm" @submit.prevent>

          <table class="table table-bordered table-condensed" style="table-layout:fixed">
            <colgroup>
              <col style="width:auto">
              <col style="width:130px">
              <col style="width:55px">
              <col style="width:90px">
              <col style="width:150px">
              <col style="width:80px">
              <col style="width:80px">
              <col style="width:80px">
              <col style="width:80px">
              <col style="width:120px">
            </colgroup>
            <tbody>
            <template v-for="row in filteredRows" class="my-row">
              <tr v-if="!row.new_flg" class="my-row" :key="row._key" :data-key="row._key">
                <td v-text="row.product ? row.product.name : ''"></td>
                <td v-text="row.origin ? row.origin.name : ''"></td>
                <td v-text="row.irisuu" class="text-center"></td>
                <td class="text-center">{{ row.nyuka_date | dateFormat }}</td>
                <td v-text="row.vendor ? row.vendor.name : ''" :title="row.vendor ? row.vendor.name : ''"></td>
                <td class="text-center" v-text="row.theory_stock"></td>
                <td class="text-center" v-text="diff(row)"></td>
                <td class="text-center" v-text="row.actualy_stock"></td>
                <td class="text-center">
                  <input v-model="row.adjust_stock" class="form-control text-center">
                </td>
                <td class="inputable">
                  <div class="form-group">
                    <select class="form-control" v-model="row.reason_id">
                      <option value=""></option>
                      <option v-for="reason in reasons" v-text="reason.name"
                              :value="reason.id" :key="reason.id"></option>
                    </select>
                  </div>
                </td>
              </tr>
              <tr v-else class="my-row" :key="row._key" :data-key="row._key">
                <td>
                  <input-product v-model="row.product" @input="updateProduct(row, $event)"
                                 @keydown="focusNext($event)"></input-product>
                </td>
                <td>
                  <input-origin v-model="row.origin_id" :origin-areas="origins"
                                @keydown="focusNext($event)"></input-origin>
                </td>
                <td><input v-model="row.irisuu" class="form-control text-center" @keydown.enter="focusNext($event)">
                </td>
                <td>
                  <input-date v-model="row.nyuka_date" @keydown="focusNext($event)"></input-date>
                </td>
                <td>
                  <select v-model="row.vendor_cd" class="form-control"
                          @keydown.enter="focusNext($event)">
                    <option v-for="vendor in vendors" :value="vendor.cd" :key="vendor.cd">{{ vendor.name }}</option>
                  </select>
                </td>
                <td class="text-center" v-text="row.theory_stock"></td>
                <td class="text-center" v-text="diff(row)"></td>
                <td class="text-center" v-text="row.actualy_stock"></td>
                <td class="text-center">
                  <input v-model="row.adjust_stock" class="form-control text-center"
                         @keydown.enter="focusNext($event)">
                </td>
                <td>
                  <div class="form-group">
                    <select class="form-control" v-model="row.reason_id"
                            @keydown.enter="focusNext($event)">
                      <option value=""></option>
                      <option v-for="reason in reasons" v-text="reason.name"
                              :value="reason.id" :key="reason.id"></option>
                    </select>
                  </div>
                </td>
              </tr>
            </template>
            </tbody>
          </table>
        </form>
      </div>

      <div class="bottom-buttons">
        <a class="btn btn-lg btn-primary" @click="save"><i class="fa fa-floppy-o"></i> 保&emsp;存</a>
      </div>

    </div>
    <v-dialog></v-dialog>
  </div>
</template>

<script>
// import InputProduct from '@/components/InputProduct'
// import moment from 'moment'
// import fetch from '@/lib/fetch'
import { debounce } from 'lodash'
import { uniqueStr } from '@/lib/utils'

// import $ from 'jquery'

export default {
  name: 'StockAdjust',
  props: [
    'centers',
    'vendors',
    'origins',
    'reasons',
    'locations',
    // 'centerId',
    'defaultCenterId',
    'login_user'
  ],
  // components: {
  //   InputProduct,
  // },
  data () {
    return {
      date: moment(new Date()).format('YYYY/MM/DD'),
      location_cd: '',
      center_id: 1,
      rows: [],
      // centers: [],
      // locations: [],
      // reasons: [],
      orderAsc: true,
      keyword: '',
      regexp: ''
    }
  },
  created () {
    // this.center_id = this.login_user.profile.center_id
    this.center_id = this.defaultCenterId
  },
  mounted () {
    const $fixed = $('.content-header-fixed')
    $('div.content.body').css('margin-top', $fixed.height() + 'px')

    const honbu = this.locations.find(r => r.center_id === this.center_id && r.no === 1)
    this.location_cd = honbu.cd
  },
  watch: {
    date: function () {
      this.load()
    },
    center_id: function () {
      // this.load();
      this.$nextTick(() => {
        this.location_cd = this.filteredLocations[0].cd
      })
    },
    location_cd: function () {
      this.load()
    }
  },
  methods: {
    async load () {
      const params = {
        stock_date: this.date,
        center_id: this.center_id,
        location_cd: this.location_cd
      }

      try {
        const { rows } = await fetch('stocks/adjust-index', { data: params })
        this.rows = rows.map(row => {
          row._key = row.id
          if (row.adjust_stock === null && row.theory_stock && !row.actualy_stock) {
            row.adjust_stock = row.theory_stock
          }
          return row
        })
      } catch (error) {
        this.$showError(error.message)
      }
    },
    async save () {
      const saveRows = this.rows.filter(row => {
        return row.id || (row.product_cd && row.nyuka_date && row.vendor_cd)
      })

      try {
        const { result } = await fetch('stocks/adjust-save', { method: 'POST', data: saveRows })
        if (result) {
          this.$showToast('保存されました')
          await this.load()
        } else {
          this.$showToast('保存できませんでした', 'error')
        }
      } catch (error) {
        this.$showError(error.message)
      }
    },
    diff (row) {
      return row.actualy_stock - row.theory_stock
    },
    async print () {
      try {
        const { result } = await fetch('stocks/print11', {
          method: 'post',
          data: {
            stock_date: this.date,
            center_id: this.center_id,
            location_cd: this.location_cd
          }
        })
        if (result) {
          this.$showToast('一覧表が印刷されました', 'info')
        }
      } catch (error) {
        this.$showToast(error.message)
      }
    },
    addNewRow () {
      const newRow = {
        new_flg: 1,
        id: null,
        center_id: this.center_id,
        product_cd: '',
        product: { name: '' },
        origin_id: 0,
        vendor_cd: '',
        theory_stock: 0,
        actualy_stock: 0,
        reason_id: '',
        nyuka_date: '',
        irisuu: '',
        location_cd: this.location_cd,
        date: moment(this.date).format('YYYY-MM-DD'),
        _key: uniqueStr()
      }

      this.rows.push(newRow)

      this.$nextTick(() => {
        const $tr = $('tr[data-key=' + newRow._key + ']')
        $tr.get(0).scrollIntoView()
        $tr.find('input[type=text]:first').focus()
      })
    },
    updateProduct (row, product) {
      row.product = product
      row.product_cd = product.cd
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
    generate () {
      this.$showConfirm('確認', '本部棚卸実績から在庫調整レコードを生成します。よろしいですか？')
        .then(() => {
          fetch('stocks/generate-adjust', {
            method: 'post',
            data: {
              stock_date: this.date,
              center_id: this.center_id,
              location_cd: this.location_cd
            }
          })
            .then(
              res => {
                if (res.result) this.$showToast('生成されました', 'info')
                this.load()
              },
              err => {
                this.$showToast(err.message, 'error')
              }
            )
        })
    },
    updateKeyword (value) {
      this.keyword = value
      this.updateRegex(value, this)
    },
    updateRegex: debounce((keyword, vm) => {
      if (keyword) {
        vm.regexp = new RegExp(keyword.replace(/[\\^$.*+?()[\]{}|]/g, '\\$&'))
      } else {
        vm.regexp = null
      }
    }, 250)
  },
  computed: {
    filteredLocations () {
      return this.locations.filter(l => l.center_id === this.center_id && l.type === 1)
    },
    sortedRows () {
      return this.filteredRows.slice().sort(
        (a, b) => {
          if (!a.id || !b.id) {
            return (b.id || 0) - (a.id || 0)
          } else {
            return this.orderAsc ? Math.abs(this.diff(a)) - Math.abs(this.diff(b)) : Math.abs(this.diff(b)) - Math.abs(this.diff(a))
          }
        }
      )
    },
    filteredRows () {
      if (this.regexp) {
        // let regexp = new RegExp(this.keyword.replace(/[\\^$.*+?()[\]{}|]/g, '\\$&'));
        return this.rows.filter(row => this.regexp.test(row.product.name))
      } else {
        return this.rows
      }
    }
  }
}
</script>
