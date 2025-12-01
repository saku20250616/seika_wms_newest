<template>
  <div>
    <content-header>
      <h1>出荷管理画面 {{ vendor.name }}</h1>
    </content-header>

    <content-body style="position: relative">
      <content-box>
        <div slot="header">
          <form class="form form-inline" @submit.prevent>
            <div class="pull-right">
              <button class="btn btn-info" @click="download">ダウンロード</button>
            </div>
            <div class="form-group">
              <label for="date-type-hacchubi">
                <input id="date-type-hacchubi" name="date-type" type="radio" value="hacchubi"
                       v-model="dateType"> 発注日指定
              </label>
              <label for="date-type-nyukayoteibi">
                <input id="date-type-nyukayoteibi" name="date-type" type="radio" value="nyukayoteibi"
                       v-model="dateType"> 入荷予定日指定
              </label>
            </div>
            <div class="form-group" style="margin-right:1em;">
              <input-date v-model="date_from" :icon="true" :allow-empty="false"
                          my-style="width:165px"></input-date>
              ～
              <input-date v-model="date_to" :icon="true" :allow-empty="false"
                          my-style="width:165px"></input-date>
            </div>

<!--            <div class="form-group">-->
<!--              <select v-model="center_id" class="form-control">-->
<!--                <option v-for="center in centers" :value="center.id" v-text="center.name" :key="center.id"></option>-->
<!--              </select>-->
<!--            </div>-->

            <div class="form-group">
              <select v-model="location_cd" class="form-control">
                <option v-for="location in filteredLocations" :value="location.cd"
                        :key="location.cd" v-text="location.name"></option>
              </select>
            </div>

            <div class="form-group">
              <select v-model="filter_params.staff_id" class="form-control">
                <option value="">担当者</option>
                <option v-for="staff in staffLists" :value="staff.id" v-text="staff.name" :key="staff.id"></option>
              </select>
            </div>

            <div class="form-group">
              <input type="text" v-model="hacchu_no" class="form-control" placeholder="発注書NO."
                     style="max-width:180px">
            </div>
            <div class="form-group">
              <button class="btn btn-default" @click="setFilter">絞込</button>
            </div>
          </form>
        </div>

        <form ref="form" id="myForm" style="height:100%" @submit.prevent>
          <scrollable-table-wrapper>
            <table class="table table-condensed"
                   style="table-layout:fixed;margin-bottom:150px;min-width:1200px">
              <colgroup>
                <col style="width:130px">
                <col style="width:100px">
                <col style="width:auto">
                <col style="width:110px">
                <col style="width:55px">
                <col style="width:60px">
                <col style="width:110px">
                <col style="width:55px">
                <col style="width:60px">
                <col style="width:110px">
                <col style="width:46px">
                <col style="width:46px">
                <col style="width:80px">
                <col style="width:50px">
              </colgroup>
              <thead>
              <tr class="info">
                <th rowspan="2" class="text-center">発注書NO.</th>
                <th rowspan="2" class="text-center">入荷予定日</th>
                <th rowspan="2" class="text-center">商品名</th>
                <th colspan="3" class="text-center">予 定</th>
                <th colspan="3" class="text-center">実 績</th>
                <!--<th class="text-center">産地予定</th>-->
                <!--<th class="text-center">入数予定</th>-->
                <!--<th class="text-center">入荷数予定</th>-->
                <!--<th class="text-center">産地</th>-->
                <!--<th class="text-center">入数</th>-->
                <!--<th class="text-center">入荷数</th>-->
                <th rowspan="2" class="text-center">備考コメント</th>
                <th rowspan="2" class="text-center">挿入</th>
                <th rowspan="2" class="text-center">内訳</th>
                <th rowspan="2" class="text-center">担当者</th>
                <th rowspan="2" class="text-center">削除</th>
              </tr>
              <tr class="info">
                <th class="text-center">産地</th>
                <th class="text-center">入数</th>
                <th class="text-center">入荷数</th>
                <th class="text-center">産地</th>
                <th class="text-center">入数</th>
                <th class="text-center">入荷数</th>
              </tr>
              </thead>
              <tbody>
              <tr is="table-row" v-for="(row, index) in filteredRows" ref="tableRow"
                  :row="row"
                  :key="row._key"
                  :is-new="filteredRows.length == index+1"
                  :vendors="vendors"
                  :origins="origins"
                  :staffs="staffs"
                  :maxdate="max_date"
                  :mindate="date_from"
                  @add-row="addRow"
                  @remove-row="removeRowConfirm"
                  @focus-next="focusNext($event)"
                  @edit-uchiwake="editUchiwake($event)">
              </tr>
              </tbody>
            </table>
          </scrollable-table-wrapper>
        </form>
      </content-box>
    </content-body>

    <content-footer>
      <div class="row">
        <div class="form-group col-sm-2 col-sm-offset-5">
          <button class="btn btn-block btn-primary" @click="save"><i class="fa fa-floppy-o"></i>保&emsp;存</button>
        </div>
      </div>
    </content-footer>

    <v-dialog></v-dialog>

    <modal name="edit-uchiwake" width="540" height="auto" :scrollable="true"
           @before-open="beforeOpenEditUchiwake"
           @before-close="beforeCloseEditUchiwake">
      <div class="table-wrapper1" style="position:relative;padding:10px">

        <div class="table-header">
          <a href="javascript:void(0)" style="display:block;position:absolute;right:5px"
             @click="$modal.hide('edit-uchiwake')"><i class="fa fa-times fa-2x text-blue"></i></a>
          <h2 style="margin:5px 0">内訳入力</h2>
          <div class="box-border">
            <p v-if="currentRow" style="font-size:120%">
              <span>発注数：</span> <span v-text="currentRow.quantity"></span>
              <span>小計：</span> <span v-text="uchiwakeTotal"></span>
              <span>残り：</span> <span :class="{ 'text-red': currentRow.quantity !== uchiwakeTotal }"
                                     v-text="currentRow.quantity - uchiwakeTotal"></span>
            </p>
          </div>
          <div style="overflow-y:scroll">
            <table class="table table-bordered table-condensed"
                   style="table-layout:fixed;margin-bottom:0;width:100%">
              <thead>
              <tr class="info">
                <th>等級</th>
                <th>サイズ</th>
                <th>数量</th>
                <th>単価</th>
                <th style="width:50px">挿入</th>
              </tr>
              </thead>
            </table>
          </div>
        </div>

        <div class="table-body" style="height:375px;overflow-y:scroll">
          <form style="margin:0;padding:0">
            <table class="table table-bordered table-condensed" style="table-layout:fixed"
                   v-if="!!currentRow">
              <tbody>
              <tr class="my-row" :key="index"
                  v-for="(uchiwake_row, index) in filteredUchiwakeRows(currentRow.nyuka_yotei_uchiwake_rows)">
                <td>
                  <div class="form-group">
                    <input v-model="uchiwake_row.grade" class="form-control text-center"
                           @keydown.enter="focusNext($event)">
                  </div>
                </td>
                <td>
                  <div class="form-group">
                    <input v-model="uchiwake_row.size" class="form-control text-center"
                           @keydown.enter="focusNext($event)">
                  </div>
                </td>
                <td>
                  <div class="form-group">
                    <input v-model.number="uchiwake_row.quantity" class="form-control text-center"
                           @keydown.enter="focusNext($event)">
                  </div>
                </td>
                <td>
                  <div class="form-group">
                    <input v-model.number="uchiwake_row.unit_price" class="form-control text-center"
                           @keydown.enter="focusNext($event)">
                  </div>
                </td>
                <td style="width:50px;text-align:center">
                  <div class="form-group">
                    <a v-if="index===filteredUchiwakeRows(currentRow.nyuka_yotei_uchiwake_rows).length-1"
                       href="javascript:void(0)" @click="addNewUchiwakeRow" style="margin-right:5px">
                      <i class="fa fa-plus"></i>
                    </a>
                    <a v-if="filteredUchiwakeRows(currentRow.nyuka_yotei_uchiwake_rows).length > 1"
                       href="javascript:void(0)" @click="removeUchiwakeRow(uchiwake_row)">
                      <i class="fa fa-minus text-red"></i>
                    </a>
                  </div>
                </td>
              </tr>
              </tbody>
            </table>
          </form>
        </div>
      </div>
    </modal>
  </div>
</template>

<script>
// import moment from 'moment'
// import fetch from '@/lib/fetch'
import NyukaYoteiRow from '@/models/NyukaYoteiRow'
import TableRow from './TableRow2'
// import ContentBody from '@/components/layouts/ContentBody'
// import ContentHeader from '@/components/layouts/ContentHeader'
// import ContentBox from '@/components/layouts/ContentBox'
// import ContentFooter from '@/components/layouts/ContentFooter'
// import ScrollableTableWrapper from '@/components/table/ScrollableTableWrapper'
import { uniqWith } from 'lodash'

// import $ from 'jquery'

export default {
  name: 'RefaxNyuryoku',
  components: {
    // ScrollableTableWrapper,
    // ContentBody,
    // ContentHeader,
    // ContentFooter,
    // ContentBox,
    TableRow
  },
  props: [
    'vendors',
    'centers',
    'locations',
    'origins',
    'staffs',
    'vendor',
    'center',
    'login_user'
  ],
  data () {
    return {
      dateType: 'hacchubi',
      date_from: moment(new Date()).add(-1, 'day').format('YYYY/MM/DD'),
      date_to: moment(new Date()).format('YYYY/MM/DD'),
      rows: [],
      max_date: moment(new Date()).add(3, 'months').format('YYYY-MM-DD'),
      center_id: '',
      location_cd: '',
      vendor_cd: '',
      hacchu_no: '',
      group_cd: '',
      // staff_id: '',
      filter_params: {
        vendor_cd: '',
        hacchu_no: '',
        staff_id: ''
      },
      currentRow: null
    }
  },

  mounted () {
    this.vendor_cd = this.vendor.cd
    // this.center_id = this.login_user.profile.center_id
    this.center_id = this.defaultCenterId
  },
  watch: {
    dateType: function () {
      this.load()
    },
    date_from: function () {
      this.load()
    },
    date_to: function () {
      this.load()
    },
    center_id: function () {
      if (this.filteredLocations.length) {
        this.location_cd = this.filteredLocations[0].cd
      }
    },
    location_cd: function () {
      this.load()
    }
  },

  computed: {
    filteredGroups () {
      // 発注入力の商品の商品区分コードを重複除いた形で配列で取得
      const a = Array.from(new Set(this.rows.map(row => row.product.group_cd)))

      // 入力行に存在する分のみの商品区分リストを返す
      return this.groups.filter(group => a.indexOf(group.cd) !== -1)
    },
    filteredRows () {
      let rows = this.rows.filter(row => !row.isDeleted())

      if (this.filter_params.vendor_cd !== '') {
        rows = rows.filter(row => row.vendor_cd === this.filter_params.vendor_cd)
      }
      if (this.filter_params.hacchu_no !== '') {
        rows = rows.filter(row => row.hacchu_no === this.filter_params.hacchu_no)
      }
      if (this.filter_params.staff_id !== '') {
        rows = rows.filter(row => row.staff_id === this.filter_params.staff_id)
      }

      return rows
    },
    filteredLocations () {
      if (this.center_id) {
        return this.locations.filter(
          location => location.type === 1 && location.center_id === this.center_id
        )
      } else {
        return []
      }
    },
    uchiwakeTotal () {
      if (this.currentRow) {
        return this.currentRow.nyuka_yotei_uchiwake_rows.reduce((carry, uchiwakeRow) => carry + (uchiwakeRow.quantity || 0), 0)
      }
      return 0
    },
    params () {
      const params = {
        center_id: this.center_id,
        location_cd: this.location_cd,
        vendor_cd: this.vendor_cd
      }
      if (this.dateType === 'hacchubi') {
        params.hacchu_date_from = this.date_from
        params.hacchu_date_to = this.date_to
      } else {
        params.nyuka_yotei_date_from = this.date_from
        params.nyuka_yotei_date_to = this.date_to
      }

      return params
    },
    staffLists () {
      if (this.rows.length) {
        return uniqWith(this.rows.filter(row => row.staff && row.staff.id).map(row => row.staff), staff => staff.id)
      }
      return []
    }
  },

  methods: {
    createRow () {
      return new NyukaYoteiRow({
        id: null,
        // hacchu_date: moment(this.hacchu_date).format("YYYY-MM-DD")
        hacchu_date: moment(new Date()).format('YYYY-MM-DD')
      })
    },
    addRow (row) {
      const newRow = this.createRow()
      newRow.location_cd = this.location_cd

      const idx = this.rows.indexOf(row)

      if (idx !== -1) {
        // 末尾行の1つ上のレコードを取得
        const prevRow = this.rows[idx]
        // センターとベンダーを同じ値にする
        newRow.center_id = prevRow.center_id
        newRow.center = prevRow.center
        newRow.vendor_cd = prevRow.vendor_cd
        newRow.vendor = prevRow.vendor
        newRow.hacchu_date = prevRow.hacchu_date
        newRow.seq_no = prevRow.seq_no
        newRow.nyuka_yotei_date = prevRow.nyuka_yotei_date
        newRow.hacchu_no = prevRow.hacchu_no
        newRow.location_cd = prevRow.location_cd

        this.rows.splice(idx + 1, 0, newRow)
      } else {
        this.rows.push(newRow)
      }

      // this.$nextTick(() => {
      //     this.$refs.tableRow[idx + 1].$refs.nyuka_yotei_date.focus();
      // });
    },
    removeRowConfirm (row) {
      this.$showConfirm('削除', '削除してよろしいですか？')
        .then(() => {
          this.removeRow(row)
        })
    },
    removeRow (row) {
      // if (confirm(`行を削除します。よろしいですか？`)) {
      if (row.isNew()) {
        const idx = this.rows.indexOf(row)
        this.rows.splice(idx, 1)
      } else if (row.isDeleted()) {
        row.delete(false)
        // row.deleted = moment(new Date()).format("YYYY-MM-DD HH:mm:ss")
      } else {
        row.delete()
      }
      // }
    },
    addNewUchiwakeRow () {
      if (this.currentRow) {
        this.currentRow.nyuka_yotei_uchiwake_rows.push({
          grade: '',
          size: '',
          quantity: 0
        })
      }
    },
    removeUchiwakeRow (uchiwakeRow) {
      if (this.currentRow) {
        const index = this.currentRow.nyuka_yotei_uchiwake_rows.indexOf(uchiwakeRow)
        if (this.currentRow.nyuka_yotei_uchiwake_rows[index].id) {
          this.currentRow.nyuka_yotei_uchiwake_rows[index].deleted = moment(new Date()).format('YYYY-MM-DD HH:mm:ss')
        } else {
          this.currentRow.nyuka_yotei_uchiwake_rows.splice(index, 1)
        }
      }
    },
    beforeOpenEditUchiwake () {
      // 内訳編集ポップアップのオープン時
      // 内訳が一つもない場合追加
      if (this.currentRow) {
        if (!this.currentRow.nyuka_yotei_uchiwake_rows.length) {
          this.addNewUchiwakeRow()
        }
      }
    },
    beforeCloseEditUchiwake () {
      // 内訳編集ポップアップのクローズ時
      if (this.currentRow) {
        const tmpArray = []
        // // 空の内訳行を除外する
        // for(let i = 0; i < this.currentRow.nyuka_yotei_uchiwake_rows.length; i++) {
        //
        // }
        this.currentRow.nyuka_yotei_uchiwake_rows.forEach(function (uchiwakeRow) {
          if (uchiwakeRow.grade || uchiwakeRow.size || uchiwakeRow.quantity) {
            tmpArray.push(uchiwakeRow)
          }
        })

        this.currentRow.nyuka_yotei_uchiwake_rows = tmpArray
      }
    },
    focusNext (e) {
      let current = -1
      const form = $(e.target).closest('form').get(0)

      // let elements = document.forms['myForm'].elements;
      const elements = form.elements
      const a = []

      for (let i = 0; i < elements.length; i++) {
        if (!elements[i].disabled) {
          a.push(elements[i])
        }
      }

      for (let i = 0; i < a.length; i++) {
        if (current < 0 && a[i] === document.activeElement) {
          current = i
        }
        if (current > -1) {
          if (e.shiftKey) {
            if (i > 0) {
              a[i - 1].focus()
            }
          } else {
            if (i < a.length - 1) {
              a[i + 1].focus()
            }
          }
          break
        }
      }
    },
    clear () {
      this.rows = []
    },
    load () {
      return fetch('nyuka-yotei/index2', { data: this.params })
        .then(
          (res) => {
            const _rows = []
            res.rows.forEach((row) => { _rows.push(new NyukaYoteiRow(row)) })
            this.rows = _rows
          },
          (err) => {
            alert(err.message)
          }
        )
    },
    save () {
      // HTML5 Form Validationをチェック
      const form = document.getElementById('myForm')
      if (form && !form.checkValidity()) {
        return false
      }

      // 未入力の行などを除外した配列取得
      const rows = this.rows.filter(row => row.isValid()/* || row.isDirty */)
      // 行番号をセット

      let prevNo = null
      let rowNo = 1
      rows.forEach(r => {
        const currentNo = r.hacchuNo()

        if (prevNo !== currentNo) {
          rowNo = 1
          prevNo = currentNo
        }

        r.row_no = rowNo++
      })

      fetch('nyuka-yotei/save',
        {
          method: 'post',
          data: rows
        })
        .then(
          (res) => {
            if (res.result) {
              this.load()
              // this.toast('更新しました');
              this.$showToast('更新しました')
            } else {
              this.$showToast('保存が失敗しました', 'error')
              // this.toast('保存が失敗しました', 'error');
            }
          },
          (err) => {
            this.$showError(err.message)
          }
        )
    },
    setFilter () {
      // this.filter_params.vendor_cd = this.vendor_cd
      this.filter_params.hacchu_no = this.hacchu_no.replace(/-/g, '')
    },
    clearFilter () {
      this.filter_params.vendor_cd = ''
      this.filter_params.hacchu_no = ''
      this.filter_params.staff_id = ''
    },
    editUchiwake (row) {
      this.currentRow = row
      this.$modal.show('edit-uchiwake', { uchiwake_rows: row.uchiwake_rows })
    },
    filteredUchiwakeRows (rows) {
      return rows.filter(row => !row.deleted)
    },
    download () {
      fetch('nyuka-yotei/download-excel', {
        data: this.params,
        method: 'get',
        blob: true
      })
        .then(
          data => {
            const downloadData = new Blob([data], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' })
            const filename = '出荷データ_' + moment(new Date()).format('YYYYMMDDHHmmss') + '.xlsx'

            if (window.navigator.msSaveBlob) {
              window.navigator.msSaveBlob(downloadData, filename) // IE用
            } else {
              const downloadUrl = (window.URL || window.webkitURL).createObjectURL(downloadData)
              const link = document.createElement('a')
              link.href = downloadUrl
              link.download = filename
              link.click();
              (window.URL || window.webkitURL).revokeObjectURL(downloadUrl)
            }
          }
        )
    }
  }
}
</script>

<style scoped>
thead > tr:nth-child(2) > th {
  top: 29px !important;
}
</style>
