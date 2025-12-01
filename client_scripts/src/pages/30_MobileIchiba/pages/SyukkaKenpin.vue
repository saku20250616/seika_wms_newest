<template>
  <div class="mobile">
    <div class="content-header mb-2">
      <div class="row">
        <div class="col col-sm-12">
          <h4 style="display:inline-block">{{myLocation.name}}検品（持ち帰り)</h4>
          <div style="display:inline-block;width:10em">
            <input-date id="syukka-date"
                        v-model="syukka_date"
                        myClass="form-control form-control-lg mr-sm-2"
                        :allow-empty="false"/>
          </div>
        </div>
      </div>

    </div>
    <div class="content body">
      <table id="table1" ref="table" class="table table-sm table-condensed">
        <thead>
        <tr class="table-info">
          <th style="width:5em">在庫場所</th>
          <th>ベンダー</th>
          <th>商品名</th>
          <th>産地</th>
          <th class="text-center" style="width:4em">入数</th>
          <th class="text-center" style="width:4em">持帰数</th>
          <th class="text-center">便</th>
          <th class="text-center" style="width:5em">実績数</th>
          <th class="text-center" style="width:5em">検品</th>
        </tr>
        </thead>
        <tbody>
        <template v-for="syukka_shizi_row in syukka_shizi_rows">
          <syukka-kenpin-table-row
              :syukka-shizi-row="syukka_shizi_row"
              :key="syukka_shizi_row.id"
              @input="saveRow(syukka_shizi_row.ichiba_kenpin_row, $event)"
          />
        </template>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script>
import { mapState, mapGetters } from 'vuex'
import SyukkaKenpinTableRow from '../components/SyukkaKenpinTableRow'
// import fetch from '@/lib/fetch'
// import moment from 'moment'

export default {
  name: 'SyukkaKenpin',
  components: { SyukkaKenpinTableRow },
  props: [
    'center_id',
    'location_cd',
    'honbu_location_cd',
    'locations',
    'origins'
  ],
  data () {
    return {
      syukka_shizi_rows: [],
      syukka_date: ''
    }
  },
  watch: {
    syukka_date: function () {
      this.load()
    }
  },
  computed: {
    ...mapState([
      'center_id',
      'location_cd',
      'honbu_location_cd',
      'locations',
      'origins'
    ]),
    ...mapGetters(['myLocation'])
  },
  mounted () {
    this.syukka_date = moment((new Date()).toISOString()).format('YYYY/MM/DD')

    $(this.$refs.table).floatThead({
      top: $('nav.navbar').height() + 12,
      zIndex: 999
    })
  },
  methods: {
    async load () {
      const params = {
        data: {
          center_id: this.center_id,
          location_cd: this.location_cd,
          syukka_date: this.syukka_date
        }
      }
      const result = await fetch('ichiba-kenpin/index2', params)
      this.syukka_shizi_rows = result.rows.map(r => {
        if (!r.ichiba_kenpin_row) {
          r.ichiba_kenpin_row = this.createIchibaKenpinRow(r)
        }
        return r
      })
    },
    createIchibaKenpinRow (syukkaShiziRow) {
      return {
        center_id: syukkaShiziRow.center_id,
        location_cd: syukkaShiziRow.from_location_cd,
        dest_location_cd: this.honbu_location_cd,
        syukka_date: syukkaShiziRow.syukka_date,
        vendor_cd: syukkaShiziRow.vendor_cd,
        product_cd: syukkaShiziRow.product_cd,
        origin_id: syukkaShiziRow.origin_id,
        irisuu: syukkaShiziRow.irisuu,
        nyuka_date: syukkaShiziRow.nyuka_date,
        nyuka_yotei_flg: syukkaShiziRow.nyuka_yotei_row_id ? 1 : 0,
        delivery_id: syukkaShiziRow.delivery_id,
        total: syukkaShiziRow.total,
        quantity: syukkaShiziRow.total,
        checked_quantity: 0,
        checked_flg: false,
        syukka_shizi_row_id: syukkaShiziRow.id
      }
    },
    async saveRow (row, payload) {
      const ichibaKenpinRow = Object.assign({}, row, payload)
      try {
        const res = await this.save(ichibaKenpinRow)
        if (res.result) {
          this.load()
        } else {
          this.$showError(res.message)
        }
      } catch (error) {
        this.$showError(error)
      }
    },
    save (ichibaKenpinRow) {
      const params = {
        method: 'POST',
        data: ichibaKenpinRow
      }
      return fetch('ichiba-kenpin/save', params)
    }
  }
}
</script>

<style scoped>

</style>
