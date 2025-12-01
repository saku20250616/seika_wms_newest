<template>
  <transition name="fade">
    <div v-if="show">
      <content-header>
        <h1>リフト出荷指示</h1>
      </content-header>
      <content-body style="position: relative">
        <content-box>
          <div slot="header">
            <form class="form-inline" @submit.prevent>
<!--              <div class="form-group">-->
<!--                <select class="form-control" v-model="center_id">-->
<!--                  <option v-for="center in centers" :value="center.id" :key="center.id">{{ center.name }}</option>-->
<!--                </select>-->
<!--              </div>-->
              <div class="form-group" style="margin-left:1em">
                <label class="control-label">出荷日:</label>
                <input-date v-model="syukka_date" :icon="true"></input-date>
              </div>

              <div class="form-group">
                <select class="form-control" v-model="delivery_id">
                  <option value="">便選択</option>
                  <option v-for="delivery in deliveries" :value="delivery.id" :key="delivery.id">{{ delivery.name }}</option>
                </select>
              </div>

              <div class="form-group">
                <select class="form-control" v-model="location_cd">
                  <option value="">倉庫</option>
                  <option v-for="souko in soukos" :value="souko.cd" v-text="souko.name" :key="souko.cd"></option>
                </select>
              </div>
              <div class="form-group">
                <button class="btn btn-default" @click="print">伝票印刷</button>
              </div>
              <div class="form-group pull-right">
                <input type="text" class="form-control" v-model="barcode" placeholder="バーコード読み取り"
                       @keydown.enter.prevent="scanBarcode">
              </div>
            </form>
          </div>

          <form name="myForm" @submit.prevent style="height:100%">
            <scrollable-table-wrapper>
              <table class="table" style="table-layout:fixed;margin-bottom:150px">
                <thead>
                <tr class="info">
                  <th style="width:60px">No.</th>
                  <th style="width:90px">在庫区分</th>
                  <th style="width:150px">ベンダー名</th>
                  <th>商品名</th>
                  <th style="width:150px">産地</th>
                  <th class="text-center" style="width:80px">入数</th>
                  <th class="text-center" style="width:100px">指示数量</th>
                  <th class="text-center" style="width:100px">出荷数量</th>
                  <th style="width:50px">便</th>
                  <th style="width:150px" class="text-center">確認</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="(row, index) in filteredRows"
                    class="my-row"
                    :class="{ danger: row.collect_flg, active: !row.collect_flg && (row.hacchu_no && !row.nyuka_quantity) }"
                    :key="index"
                    :data-tanzaku="tanzaku(row)">
                  <td v-text="row.no" class="text-center"></td>
                  <td class="text-center">{{ row.zaiko_kubun }}</td>
                  <td v-text="row.vendor.name"></td>
                  <td v-text="row.product ? row.product.name : ''"></td>
                  <td v-text="row.origin ? row.origin.name : ''"></td>
                  <td v-text="row.irisuu" class="text-center"></td>
                  <td v-text="row.total" class="text-center"></td>
                  <td class="text-center">
                    <div class="form-group" :class="{ 'has-error': row.total > row.quantity }">
                      <input type="text" v-model="row.quantity" class="form-control text-center quantity">
                    </div>
                  </td>
                  <td class="text-center">{{row.delivery.name}}</td>
                  <td>
                    <button class="btn" style="width:100%"
                            :class="[row.collect_flg ? 'btn-info' : 'btn-default']" @click="collected(row)">確&emsp;認
                    </button>
                  </td>
                </tr>
                </tbody>
              </table>
            </scrollable-table-wrapper>
          </form>
        </content-box>
        <content-footer></content-footer>
      </content-body>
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
  /*background-color: aliceblue;*/
  /*margin-top: -25px;*/
  /*margin-bottom: -25px;*/
}
</style>

<script>
// import moment from 'moment'
// import fetch from '@/lib/fetch'
import loadMasters from '@/lib/loadMasters'
import ModalMixin from '@/lib/mixin/ModalMixin'
import { scanTanzaku } from '@/lib/utils'
// import $ from 'jquery'

// import ContentBody from '@/components/layouts/ContentBody'
// import ContentHeader from '@/components/layouts/ContentHeader'
// import ContentBox from '@/components/layouts/ContentBox'
// import ContentFooter from '@/components/layouts/ContentFooter'
// import ScrollableTableWrapper from '@/components/table/ScrollableTableWrapper'

function resizeWindow () {
  $('div.content.body').css('margin-top', $('.content-header-fixed').height() + 'px')
}

export default {
  name: 'RiftSyukkaShizi',
  // components: {
  //   ContentHeader,
  //   ContentBody,
  //   ContentFooter,
  //   ContentBox,
  //   ScrollableTableWrapper
  // },
  mixins: [/* ToastMixin, */ModalMixin],
  props: {
    login_user: Object,
    defaultCenterId: Number
  },
  data () {
    return {
      rows: [],
      centers: [],
      deliveries: [],
      locations: [],
      syukka_date: moment(new Date()).format('YYYY/MM/DD'),
      center_id: '',
      delivery_id: '',
      location_cd: '',
      barcode: '',
      show: false
    }
  },
  created () {
    // this.center_id = this.login_user.profile.center_id
    loadMasters()
      .then(data => {
        this.centers = data.centers
        this.deliveries = data.deliveries
        this.locations = data.locations
        // this.center_id = this.centers[0].id
        this.location_cd = ''
        this.show = true
        this.center_id = this.defaultCenterId
        this.$nextTick(() => {
          this.load()
        })
      })
  },
  mounted () {
  },
  destroyed () {
    $(window).unbind('resize', resizeWindow)
  },
  watch: {
    center_id: function () {
      this.$nextTick(() => {
        if (this.location_cd !== '') {
          this.location_cd = ''
        } else {
          this.load()
        }
      })
    },
    syukka_date: function () {
      this.load()
    }
    // 'delivery_id': function () {
    //   this.load()
    // },
    // 'location_cd': function () {
    //   this.load()
    // }
  },
  methods: {
    load () {
      return fetch('syukka/collect-index', {
        data: {
          center_id: this.center_id,
          syukka_date: this.syukka_date
          // delivery_id: this.delivery_id,
          // from_location_cd: this.location_cd
        }
      })
        .then(
          res => {
            res.rows.forEach((r, index) => {
              if (!r.total) {
                r.total = 0
              }
              if (!r.id) {
                r.quantity = r.total
              }
              r.no = index + 1
            })
            this.rows = res.rows
          },
          err => {
            // this.showModal('alert', 'エラー', err.message);
            this.$showError(err.message)
          }
        )
    },
    save (row) {
      fetch('syukka/collect-save', { method: 'POST', data: row })
        .then(
          res => {
            if (res.result) {
              Object.assign(row, res.row)
            } else {
              row.collect_flg = res.row.collect_flg
              // this.showModal('alert', 'エラー', '保存処理に失敗しました');
              this.$showError('保存処理に失敗しました')
            }
          },
          err => {
            // this.showModal('alert', 'エラー', err.message);
            this.$showError(err.message)
          }
        )
    },

    type (row) {
      if (row.hacchu_no) {
        return '産直'
      } else {
        const no = row.from_location_cd.slice(-1)
        if (no === '1' || no === '3') {
          return '本部在庫'
        } else if (no === '2') {
          return '市場持帰'
        }
      }
    },

    collected (row) {
      row.collect_flg = !row.collect_flg
      this.save(row)
    },

    scanBarcode () {
      const obj = scanTanzaku(this.barcode)
      if (obj) {
        const rows = this.rows.filter(row => {
          return row.vendor_cd === obj.vendor_cd &&
              row.product_cd === obj.product_cd &&
              row.origin_id === obj.origin_id &&
              row.irisuu === obj.irisuu &&
              row.nyuka_date === obj.nyuka_date
        })

        if (rows.length) {
          rows.forEach(row => {
            if (!row.collect_flg) {
              this.collected(row)
            }
          })

          this.scrollTo(rows[0])
        } else {
          this.$showToast('出荷商品ではありません', 'danger')
        }
      }
      this.barcode = ''
    },

    scrollTo (row) {
      const tanzaku = this.tanzaku(row)
      const elements = document.querySelectorAll(`[data-tanzaku="${tanzaku}"]`)
      if (elements.length > 0) {
        elements[0].scrollIntoView({ behavior: 'smooth' })
        $(elements[0]).find('.quantity').focus()
      }
    },

    print () {
      // リフト出荷指示伝票印刷
      fetch('syukka/print12', {
        method: 'post',
        data: {
          center_id: this.center_id,
          // location_no: 2,
          syukka_date: this.syukka_date,
          delivery_id: this.delivery_id
        }
      })
        .then(
          res => {
            if (res.result) this.$showToast('リフト出荷指示伝票が印刷されました', 'info')
          },
          err => {
            this.$showToast(err.message, 'error')
          }
        )
    },
    tanzaku (row) {
      return moment(row.nyuka_date).format('YYYYMMDD') +
          row.vendor_cd +
          row.product_cd +
          ('00' + row.origin_id).slice(-3) +
          ('00' + row.irisuu).slice(-3)
    }
  },
  computed: {
    soukos () {
      return this.locations.filter(location => {
        return location.type === 1 &&
            location.center_id === this.center_id &&
            location.no !== 2
      })
    },
    filteredRows () {
      return this.rows
        .filter(row => (this.delivery_id === '' || row.delivery_id === this.delivery_id))
        .filter(row => (this.location_cd === '' || row.from_location_cd === this.location_cd))
    }
  }
}
</script>
