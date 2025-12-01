<template>
  <div class="stock-inspection">
    <div class="content-header mb-3">
      <h4>入荷検品
        <small><my-location/></small>
      </h4>
    </div>

    <div class="content-body">
      <form class="form-inline clearfix" @submit.prevent>
        <label class="">入荷予定</label>
        <input-date :value="date_from" @input="updateDateFrom"
                    :my-class="'form-control form-control-lg mb-2 date'" :allow-empty="false"></input-date>
        <span>～</span>
        <input-date :value="date_to" @input="updateDateTo"
                    :my-class="'form-cotnrol form-control-lg date mb-2 mr-sm-2'"
                    :allow-empty="false"></input-date>
        <label class="sr-only">ベンダー</label>
        <select :value="vendor_cd" @change="updateVendorCd($event.target.value)"
                class="form-control form-control-lg mr-sm-2 mb-2">
          <option value="">ベンダー選択</option>
          <option v-for="vendor in vendors" :value="vendor.cd" :key="vendor.cd">{{ vendor.name }}</option>
        </select>
        <button type="button" class="btn btn-lg btn-primary mb-2" @click="search">検索</button>

        <label class="sr-only">発注書NO</label>
        <input type="text" :value="hacchu_no" @input="updateHacchuNo($event.target.value)"
               class="form-control form-control-lg barcode ml-sm-3 mb-2" placeholder="発注書NO."
               @keypress.enter="searchByHacchuNo">
      </form>

      <table ref="table" class="table table-hover table-valign-middle">
        <thead>
        <tr class="table-info">
          <th>発注書NO</th>
          <th>商品名</th>
          <th>産地</th>
          <th>入数</th>
          <th>数量</th>
          <th>入荷予定日</th>
          <th>ベンダー</th>
          <th></th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="(row,index) in rows" :key="index">
          <td>{{ row.hacchu_no|hacchu_no_format }}</td>
          <td>{{ row.product.name }}</td>
          <td>{{ row.origin ? row.origin.name : '' }}</td>
          <td>{{ row.irisuu }}</td>
          <td>{{ row.quantity }}</td>
          <td>{{ row.nyuka_yotei_date }}</td>
          <td>{{ row.vendor.name }}</td>
          <td>
            <router-link :class="'btn btn-outline-primary'"
                         :to="{name: 'stock-inspection-detail', params: { hacchu_no: row.hacchu_no }}">選 択
            </router-link>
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
</style>

<script>
import mState from '../mapState'
import { mapGetters, mapMutations } from 'vuex'
// eslint-disable-next-line camelcase
import hacchu_no_format from '@/lib/filters/hacchuNoFormat'
import MyLocation from '@/pages/20_MobileHonbu/components/MyLocation'

export default {
  components: { MyLocation },
  beforeRouteEnter (to, from, next) {
    next(vm => {
      if (from.name === 'stock-inspection-detail') {
        // if (this.hacchu_no) {
        //     this.searchByHacchuNo();
        // } else {
        //     this.search();
        // }
      } else {
        vm.setDefault()
      }
    })
  },
  mounted () {
    $(this.$refs.table).floatThead({
      top: $('nav.navbar').height() + 12,
      zIndex: 999
    })
  },
  methods: {
    setDefault () {
      this.updateDateFrom(moment(new Date()).format('YYYY/MM/DD'))
      this.updateDateTo(moment(new Date()).format('YYYY/MM/DD'))
      this.updateVendorCd('')
      this.updateHacchuNo('')
      this.setRows([])
    },
    load (params) {
      fetch('/nyuka/kenpin-list-index', {
        data: params
      })
        .then(
          res => {
            this.setRows(res.results)
            this.$nextTick(() => {
              $(this.$refs.table).trigger('reflow')
            })
          },
          err => {
            this.$showError(err.message)
          }
        )
    },
    search () {
      this.load({
        center_id: this.user.center_id,
        location_cd: this.user.location_cd,
        nyuka_yotei_date_from: this.date_from,
        nyuka_yotei_date_to: this.date_to,
        vendor_cd: this.vendor_cd
      })
    },
    searchByHacchuNo () {
      setTimeout(() => {
        if (this.hacchu_no.length >= 14) {
          const hacchuNo = this.hacchu_no.slice(0, 14)
          this.updateHacchuNo(hacchuNo)
          this.load({
            center_id: this.user.center_id,
            location_cd: this.user.location_cd,
            hacchu_no: hacchuNo
          })
        }
      }, 300)
    },
    ...mapMutations('stockInspection', [
      'setRows',
      'updateDateFrom',
      'updateDateTo',
      'updateVendorCd',
      'updateHacchuNo'
    ])
  },
  filters: {
    hacchu_no_format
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
    ...mapGetters('stockInspection', [
      'date_from',
      'date_to',
      'vendor_cd',
      'hacchu_no',
      'rows'
    ]),
    ...mapGetters(['myLocation']),
    ...mState
  }
}
</script>
