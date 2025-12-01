<template>
  <div class="mobile">
    <div class="content-header mb-2">
      <div class="row">
        <div class="col col-sm-12">
          <h4 style="display:inline-block">入荷検品（{{myLocation.name}}）</h4>
          <div style="display:inline-block;width:10em">
            <input-date id="nyuka-date"
                        v-model="nyuka_date"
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
          <th>拾買</th>
          <th>商品名</th>
          <th>ベンダー</th>
          <th>産地</th>
          <th class="text-center">入数</th>
          <th class="text-center">予定数</th>
          <th class="text-center" style="width:9em">産地</th>
          <th class="text-right" style="width:2em">入数</th>
          <th class="text-right" style="width:2em">数量</th>
          <th class="text-center" style="width:5em">検品</th>
        </tr>
        </thead>
        <tbody>
        <template v-for="nyuka_yotei_row in nyuka_yotei_rows">
          <nyuka-kenpin-hiroigai-row v-if="nyuka_yotei_row.is_hiroigai"
                                     :nyuka-yotei-row="nyuka_yotei_row"
                                     :origins="origins"
                                     :key="nyuka_yotei_row.key"
                                     @clickRemoveHiroigaiRow="onRemoveHiroigaiRow(nyuka_yotei_row)"
                                     @clickSaveHiroigaiRow="onSaveHiroigaiRow(nyuka_yotei_row, $event)"/>
          <nyuka-kenpin-table-row v-else
                                  :key="nyuka_yotei_row.id"
                                  :nyuka-yotei-row="nyuka_yotei_row"
                                  :origins="origins"
                                  @update="onUpdateRow(nyuka_yotei_row.nyuka_rows[0], $event)"
                                  @clickHiroigai="onAppendHiroigaiRow(nyuka_yotei_row)"/>
        </template>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script>
import NyukaKenpinTableRow from '../components/NyukaKenpinTableRow'
import NyukaKenpinHiroigaiRow from '../components/NyukaKenpinHiroigaiRow'
import { uniqueStr } from '@/lib/utils'
import { mapState, mapGetters } from 'vuex'

export default {
  name: 'NyukaKenpin',
  components: {
    NyukaKenpinHiroigaiRow,
    NyukaKenpinTableRow
  },
  computed: {
    ...mapState([
      'center_id',
      'location_cd',
      'locations',
      'origins'
    ]),
    ...mapGetters([
      'myLocation'
    ])
  },
  data () {
    return {
      nyuka_date: '',
      nyuka_yotei_rows: []
    }
  },
  watch: {
    nyuka_date: function () {
      this.load()
    }
  },
  mounted () {
    // this.load()
    this.nyuka_date = moment((new Date()).toISOString()).format('YYYY/MM/DD')

    $(this.$refs.table).floatThead({
      top: $('nav.navbar').height() + 12,
      zIndex: 999
    })
  },
  methods: {
    async onUpdateRow (nyukaRow, input) {
      Object.assign(nyukaRow, input)
      try {
        await this._saveRow(nyukaRow)
      } catch (e) {
        this.$showError('保存に失敗しました')
      }
      this.load()
    },
    _saveRow (nyukaRow) {
      const params = {
        method: 'POST',
        data: [nyukaRow]
      }
      return fetch('nyuka/kenpin-save', params)
    },
    load () {
      const params = {
        data: {
          center_id: this.center_id,
          location_cd: this.location_cd,
          nyuka_yotei_date: this.nyuka_date
        }
      }

      fetch('nyuka/kenpin-detail-index', params)
        .then(
          res => {
            this.nyuka_yotei_rows = this._makeNyukaRows(res.rows)
            this.$nextTick(() => {
              $(this.$refs.table).trigger('reflow')
            })
          },
          err => { this.$showError(err.message) }
        )
    },
    _makeNyukaRows (rows) {
      rows.forEach(r => {
        if (r.nyuka_rows.length !== 1 || !r.nyuka_rows[0].id) {
          r.nyuka_rows = [{
            hacchu_no: r.hacchu_no,
            nyuka_date: this.nyuka_date,
            vendor_cd: r.vendor_cd,
            hacchu_date: r.hacchu_date,
            seq_no: r.seq_no,
            row_no: r.row_no,
            center_id: r.center_id,
            product_cd: r.product_cd,
            origin_id: r.origin_id,
            org_origin_id: r.origin_id,
            irisuu: r.irisuu,
            org_irisuu: r.irisuu,
            genryo_flg: r.genryo_flg,
            binshitei_flg: r.binshitei_flg,
            quantity: r.quantity,
            note: '',
            tanzaku_num: 0,
            nyuka_yotei_row_id: r.id,
            checked_flg: 0,
            location_cd: r.location_cd
          }]
        }
      })
      return rows
    },
    // 拾い買い行を挿入
    onAppendHiroigaiRow (nyukaYoteiRow) {
      const index = this.nyuka_yotei_rows.findIndex(row => row === nyukaYoteiRow)
      this.nyuka_yotei_rows.splice(index + 1, 0, this._createHiroigaiRowObject(nyukaYoteiRow))
    },
    // 拾い買い行オブジェクト生成
    _createHiroigaiRowObject (nyukaYoteiRow) {
      const params = {
        product_cd: '',
        product: null,
        origin_id: '',
        origin: null,
        irisuu: '',
        is_hiroigai: true,
        nyuka_rows: [],
        key: uniqueStr()
      }
      return Object.assign({}, nyukaYoteiRow, params)
    },
    // 拾い買い行を削除
    onRemoveHiroigaiRow (nyukaYoteiRow) {
      const index = this.nyuka_yotei_rows.findIndex(r => r === nyukaYoteiRow)
      this.nyuka_yotei_rows.splice(index, 1)
    },
    async onSaveHiroigaiRow (nyukaYoteiRow, input) {
      const nyukaYoteiRowObj = this._createNyukaYoteiRowObject(nyukaYoteiRow, input)
      try {
        const res = await this._saveHiroigaiRow(nyukaYoteiRowObj)
        if (res.result) {
          this.load()
        } else {
          this.$showError(res.message)
        }
      } catch (e) {
        console.log(e)
        this.$showError(e.message)
      }
    },
    _createNyukaYoteiRowObject (nyukaYoteiRow, input) {
      return {
        hacchu_no: nyukaYoteiRow.hacchu_no,
        vendor_cd: nyukaYoteiRow.vendor_cd,
        hacchu_date: this.syukka_date,
        nyuka_yotei_date: nyukaYoteiRow.nyuka_yotei_date,
        center_id: nyukaYoteiRow.center_id,
        location_cd: nyukaYoteiRow.location_cd,
        product_cd: input.product_cd,
        origin_id: input.origin_id,
        irisuu: input.irisuu,
        quantity: input.quantity
      }
    },
    // 拾い買い保存
    _saveHiroigaiRow (nyukaYoteiRow) {
      return fetch('ichiba-kenpin/save-hiroigai', {
        method: 'POST',
        data: nyukaYoteiRow
      })
    }
  }
}
</script>

<style>
.table td,
.table th {
  vertical-align: bottom;
}
</style>
