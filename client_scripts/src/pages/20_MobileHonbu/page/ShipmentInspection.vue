<template>
  <div class="stock-inspection">
    <div class="content-header mb-3">
      <!--
                  <div class="float-sm-right"><router-link :to="{name: 'menu'}" class="btn btn-outline-secondary">メニュー</router-link></div>
      -->
      <h4>リフト出荷指示
        <small><my-location/></small>
      </h4>
    </div>

    <div class="content-body">
      <div class="row">
        <div class="col-sm-9">
          <form class="form-inline" @submit.prevent>
            <label class="">出荷日</label>
            <input-date :value="date" @input="updateDate"
                        :my-class="'form-control form-control-lg mb-2 mr-sm-2 date'"
                        :allow-empty="false"></input-date>
            <label class="sr-only">便</label>
            <select :value="delivery_id" @change="updateDeliveryId($event.target.value)"
                    class="form-control form-control-lg mr-sm-2 mb-2">
              <option value="">便指定</option>
              <option v-for="delivery in deliveries" :value="delivery.id" :key="delivery.id">{{
                  delivery.name
                }}
              </option>
            </select>

            <button class="btn btn-outline-secondary btn-lg mb-2" @click="print12"><i
                class="fa fa-print"></i>伝票印刷
            </button>
          </form>
        </div>
        <div class="col-sm-3 text-sm-right">
          <label class="sr-only">バーコード読み取り</label>
          <input type="text" :value="barcode" @input="updateBarcode($event.target.value)"
                 class="form-control form-control-lg barcode mb-2" placeholder="バーコード読取り"
                 @keypress.enter="scanBarcode">
        </div>
      </div>

      <table ref="table" class="table table-hover table-valign-middle">
        <thead>
        <tr class="table-info">
          <th style="white-space:nowrap">在庫区</th>
          <th style="white-space:nowrap">No.</th>
          <th>ベンダー</th>
          <th>商品名</th>
          <th>産地</th>
          <th style="width:60px">入数</th>
          <th style="width:80px">指示数量</th>
          <th style="width:80px">出荷数量</th>
          <th style="width:80px">パレット</th>
          <th style="width:60px">〇表</th>
          <th style="width:50px">便</th>
          <th style="width:120px"></th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="(row, index) in rows"
            :class="{
                        'table-danger': row.collect_flg,
                        'table-secondary': !row.nyukazumi_flg
                    }"
            :data-tanzaku="tanzaku(row)" :key="index">
          <td style="text-space:nowrap">{{ row.zaiko_kubun }}</td>
          <td style="text-space:nowrap">{{ row.print_row_no }}</td>
          <td v-text="row.vendor.name"></td>
          <td v-text="row.product ? row.product.name : ''"></td>
          <td v-text="row.origin ? row.origin.name : ''"></td>
          <td v-text="row.irisuu" class="text-center"></td>
          <td v-text="row.total" class="text-center"></td>
          <td class="text-center">
            <input type="text"
                   v-model.number="row.quantity"
                   style="width:80px"
                   class="form-control text-center quantity"
                   autocomplete="off"
                   pattern="\d*"
                   :disabled="!!row.collect_flg">
          </td>
          <td>
            <select class="form-control"
                    :value="row.pallet_num"
                    :disabled="!!row.collect_flg"
                    @change="updateRow({row, data: {pallet_num: $event.target.value}})">
              <option v-for="n in 15" :value="n" :key="n">{{ n }}</option>
            </select>
          </td>
          <td class="text-center" v-text="row.print_flg ? '〇' : ''"></td>
          <td>{{row.delivery.name}}</td>
          <td>
            <button class="btn btn-block"
                    :class="[row.collect_flg ? 'btn-success' : 'btn-outline-secondary']"
                    @click="collected(row)">確&emsp;認
            </button>
          </td>
        </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<style>
.form-control.date {
  width: 140px;
}

.table-valign-middle tbody td {
  vertical-align: middle;
}

.table th, .table td {
  padding: 0.5rem;
}
</style>

<script>
import mState from '../mapState'
import { mapGetters, mapMutations } from 'vuex'
// import moment from 'moment'
// import fetch from '@/lib/fetch'
import { scanTanzaku } from '@/lib/utils'
import MyLocation from '@/pages/20_MobileHonbu/components/MyLocation'

export default {
  components: { MyLocation },
  created () {
    // this.setDefault();
  },
  watch: {
    date: function () {
      this.load()
    },
    delivery_id: function () {
      this.load()
    }
  },
  mounted () {
    $(this.$refs.table).floatThead({
      top: $('nav.navbar').height() + 12,
      zIndex: 999
    })
    this.setDefault()
  },
  //        beforeRouteEnter (to, from, next) {
  //            next(vm => {
  //                if (from.name === 'stock-inspection-detail') {
  //                    if (this.hacchuNo) {
  //                        this.searchByHacchuNo();
  //                    } else {
  //                        this.search();
  //                    }
  //                } else {
  //                    vm.setDefault();
  //                }
  //            });
  //        },
  methods: {
    setDefault () {
      this.updateDate(moment(new Date()).format('YYYY/MM/DD'))
      this.updateDeliveryId('')
      this.load()
    },
    load () {
      fetch('syukka/collect-index', {
        data: {
          center_id: this.user.center_id,
          from_location_cd: this.user.location_cd,
          syukka_date: this.date,
          delivery_id: this.delivery_id
        }
      })
        .then(
          res => {
            const rows = res.rows.map(r => {
              r.total = r.total || 0
              if (!r.id) r.quantity = r.total
              return r
            })
            this.setRows(rows)

            this.$nextTick(() => { $(this.$refs.table).trigger('reflow') })
          },
          err => { this.$showError(err.message) }
        )
    },
    save (row) {
      fetch('syukka/collect-save', { method: 'POST', data: row })
        .then(
          res => {
            if (res.result) {
              //                                Object.assign(row, res.row);
              this.updateRow({ row, data: res.row })
            } else {
              this.updateRow({ row, data: { collect_flg: !row.collect_flg } })
              this.$showError('保存処理に失敗しました')
            }
          },
          err => {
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
          return '本部'
        } else if (no === '2') {
          return '持帰'
        }
      }
    },
    collected (row) {
      const index = this.rows.indexOf(row)
      this.updateRow({ row, data: { collect_flg: !row.collect_flg } })
      this.$nextTick(() => {
        this.save(this.rows[index])
      })
    },
    scanBarcode () {
      setTimeout(() => {
        const obj = scanTanzaku(this.barcode)
        if (obj) {
          const rows = this.rows.filter(row => {
            return row.vendor_cd === obj.vendor_cd &&
                row.product_cd === obj.product_cd &&
                row.origin_id === obj.origin_id &&
                row.irisuu === obj.irisuu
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
        } else {
          this.$showToast('短冊バーコードではありません', 'danger')
        }
        this.updateBarcode('')
      }, 300)
    },
    scrollTo (row) {
      const tanzaku = this.tanzaku(row)
      const elements = document.querySelectorAll(`[data-tanzaku="${tanzaku}"]`)
      if (elements.length > 0) {
        elements[0].scrollIntoView({ behavior: 'smooth' })
        $(elements[0]).find('.quantity').focus()
      }
    },
    print12 () {
      // リフト出荷指示伝票印刷
      fetch('syukka/print12', {
        method: 'post',
        data: {
          center_id: this.user.center_id,
          // location_no: 2,
          syukka_date: this.date,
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
    },
    ...mapMutations('shipmentInspection', [
      'setRows',
      'updateDate',
      'updateDeliveryId',
      'updateBarcode',
      'updateRow'
    ])
  },
  computed: {
    // center () {
    //   const center = this.centers.find(c => c.id === this.user.center_id)
    //   return center ? center.name : ''
    // },
    // location () {
    //   const location = this.locations.find(l => l.cd === this.user.location_cd)
    //   return location ? location.name : ''
    // },
    ...mapGetters('shipmentInspection', [
      'date',
      'delivery_id',
      'barcode',
      'rows'
    ]),
    ...mState
  }
}
</script>
